<?php

namespace App\Support;

use App\Models\Courier;
use App\Models\Order;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Thin client for the SteadFast Courier (Packzy) REST API v1.
 *
 * The connection details — including the base URL — live on a Courier row,
 * so the same client can talk to the live host, a sandbox, or a proxy.
 *
 * Docs: https://github.com/TeamRSBDigital/SteadFast-API-Documetation
 */
class Steadfast
{
    public function __construct(private Courier $courier)
    {
    }

    public static function from(Courier $courier): self
    {
        return new self($courier);
    }

    /** The courier a new order would be sent through, if any. */
    public static function preferred(): ?self
    {
        $courier = Courier::preferred();

        return $courier ? new self($courier) : null;
    }

    public function courier(): Courier
    {
        return $this->courier;
    }

    public function ready(): bool
    {
        return $this->courier->ready();
    }

    /**
     * Push an order to SteadFast and return the consignment payload.
     *
     * @return array{ok:bool, message:string, consignment_id?:int, tracking_code?:string, raw?:array}
     */
    public function createOrder(Order $order): array
    {
        if (! $this->ready()) {
            return [
                'ok' => false,
                'message' => $this->courier->baseValid()
                    ? 'This courier is not ready. Add the API key and secret key in Settings → Courier.'
                    : 'The courier base URL is not valid. Check it in Settings → Courier.',
            ];
        }

        if ($order->steadfast_consignment_id) {
            return [
                'ok' => false,
                'message' => 'This order already has consignment #'.$order->steadfast_consignment_id.'.',
            ];
        }

        $payload = $this->orderPayload($order);

        try {
            $response = $this->http()->post($this->url('create_order'), $payload);
        } catch (ConnectionException $e) {
            Log::warning('SteadFast create_order connection failed', [
                'order' => $order->order_number,
                'base' => $this->courier->baseUrl(),
                'error' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'message' => 'Could not reach SteadFast at '.$this->courier->baseUrl().'. Check the base URL and the connection.',
            ];
        }

        if ($response->status() === 401) {
            return ['ok' => false, 'message' => 'SteadFast rejected the credentials. Check the API key and secret key for this courier.'];
        }

        $body = $response->json() ?? [];

        // a duplicate invoice is the most common 422
        if ($response->status() === 422) {
            return [
                'ok' => false,
                'message' => $body['message'] ?? 'SteadFast rejected the order (validation). Check the phone number and address.',
                'raw' => $body,
            ];
        }

        if (! $response->successful()) {
            return [
                'ok' => false,
                'message' => $body['message'] ?? 'SteadFast returned an error ('.$response->status().').',
                'raw' => $body,
            ];
        }

        // the success shape nests the parcel under "consignment"
        $consignment = $body['consignment'] ?? $body;

        if (empty($consignment['consignment_id'])) {
            return [
                'ok' => false,
                'message' => $body['message'] ?? 'SteadFast did not return a consignment id.',
                'raw' => $body,
            ];
        }

        return [
            'ok' => true,
            'message' => $body['message'] ?? 'Consignment created.',
            'consignment_id' => (int) $consignment['consignment_id'],
            'tracking_code' => $consignment['tracking_code'] ?? null,
            'status' => $consignment['status'] ?? 'in_review',
            'raw' => $body,
        ];
    }

    /**
     * Ask SteadFast for the current delivery status of a consignment.
     */
    public function status(Order $order): ?string
    {
        if (! $this->ready() || ! $order->steadfast_consignment_id) {
            return null;
        }

        try {
            $response = $this->http()->get($this->url('status_by_cid/'.$order->steadfast_consignment_id));
        } catch (ConnectionException) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        return $response->json('delivery_status');
    }

    public function balance(): ?int
    {
        if (! $this->ready()) {
            return null;
        }

        try {
            $response = $this->http()->get($this->url('get_balance'));
        } catch (ConnectionException) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $balance = $response->json('current_balance');

        return $balance === null ? null : (int) $balance;
    }

    /**
     * The request body SteadFast expects. Kept separate so it is easy to test.
     */
    public function orderPayload(Order $order): array
    {
        $order->loadMissing('items');

        $note = trim(implode(' · ', array_filter([
            $order->admin_note,
            $order->items->isNotEmpty()
                ? $order->items->map(fn ($i) => $i->name.' ×'.$i->qty)->implode(', ')
                : null,
        ])));

        return array_filter([
            // invoice must be unique and alphanumeric-ish; the order number fits
            'invoice' => $order->order_number,
            'recipient_name' => Str::limit(trim($order->name), 100, ''),
            'recipient_phone' => $this->normalisePhone($order->phone),
            'recipient_address' => Str::limit(trim($order->address), 250, ''),
            'cod_amount' => max(0, (int) $order->total),
            'recipient_email' => $order->email ?: null,
            'note' => Str::limit((string) $note, 250, '') ?: null,
            'item_description' => Str::limit(
                $order->items->map(fn ($i) => $i->name.' ×'.$i->qty)->implode(', '),
                250,
                ''
            ) ?: null,
            'total_lot' => 1,
            'delivery_type' => 0,
        ], fn ($v) => $v !== null && $v !== '');
    }

    /** SteadFast wants a plain 11-digit BD number. */
    protected function normalisePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone) ?: '';

        if (str_starts_with($digits, '88') && strlen($digits) === 13) {
            $digits = substr($digits, 2);
        }

        return $digits;
    }

    /** Build a full endpoint from the courier's own base URL. */
    protected function url(string $path): string
    {
        return $this->courier->baseUrl().'/'.ltrim($path, '/');
    }

    protected function http()
    {
        return Http::withHeaders([
            'api-key' => (string) $this->courier->api_key,
            'secret-key' => (string) $this->courier->secret_key,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->timeout(20);
    }
}
