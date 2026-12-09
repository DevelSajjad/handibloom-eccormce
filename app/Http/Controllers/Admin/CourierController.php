<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Order;
use App\Support\Steadfast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CourierController extends Controller
{
    public function index()
    {
        $couriers = Courier::query()->ordered()->get();
        $default = Courier::preferred();

        return view('admin.settings.courier', [
            'couriers' => $couriers,
            'providers' => Courier::PROVIDERS,
            'defaultBase' => Courier::DEFAULT_BASE,
            'default' => $default,
            'balance' => $default && $default->ready() ? Steadfast::from($default)->balance() : null,
            'sent' => Order::whereNotNull('steadfast_consignment_id')->count(),
            'pending' => Order::whereNull('steadfast_consignment_id')
                ->whereNotIn('status', Order::CLOSED_STATUSES)
                ->count(),
        ]);
    }

    public function edit(Courier $courier)
    {
        return response()->json([
            'id' => $courier->id,
            'name' => $courier->name,
            'provider' => $courier->provider,
            'base_url' => $courier->base_url,
            'api_key' => $courier->api_key,
            'phone' => $courier->phone,
            'note' => $courier->note,
            'is_enabled' => $courier->is_enabled,
            'is_default' => $courier->is_default,
            'secret_masked' => $courier->secretMasked(),
            'has_secret' => filled($courier->secret_key),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $courier = Courier::create($data + [
            'is_default' => false,
            'position' => (int) Courier::max('position') + 1,
        ]);

        // the first courier added becomes the default automatically
        if (Courier::count() === 1) {
            $courier->update(['is_default' => true]);
        }

        return response()->json(['message' => $courier->name.' added.']);
    }

    public function update(Request $request, Courier $courier)
    {
        $data = $this->validated($request, $courier);

        $courier->fill($data);

        if ($request->boolean('clear_secret')) {
            $courier->secret_key = null;
        }

        $courier->save();

        return response()->json(['message' => $courier->name.' updated.']);
    }

    public function destroy(Courier $courier)
    {
        $assigned = $courier->orders()->count();

        if ($assigned > 0) {
            return response()->json([
                'message' => $courier->name.' has '.$assigned.' order(s) linked. Disable it instead of deleting.',
            ], 422);
        }

        $wasDefault = $courier->is_default;
        $courier->delete();

        // promote another courier so there is always a default
        if ($wasDefault) {
            Courier::query()->enabled()->ordered()->first()?->update(['is_default' => true]);
        }

        return response()->json(['message' => $courier->name.' deleted.']);
    }

    /** Make this courier the one new orders are sent through. */
    public function makeDefault(Courier $courier)
    {
        if (! $courier->is_enabled) {
            return response()->json(['message' => 'Enable '.$courier->name.' before making it the default.'], 422);
        }

        Courier::query()->update(['is_default' => false]);
        $courier->update(['is_default' => true]);

        return response()->json(['message' => $courier->name.' is now the default courier.']);
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $deleted = 0;
        $skipped = 0;

        foreach (Courier::whereIn('id', $data['ids'])->get() as $courier) {
            if ($courier->orders()->exists()) {
                $skipped++;
                continue;
            }
            $courier->delete();
            $deleted++;
        }

        if (Courier::where('is_default', true)->doesntExist()) {
            Courier::query()->enabled()->ordered()->first()?->update(['is_default' => true]);
        }

        $message = $deleted.' '.($deleted === 1 ? 'courier' : 'couriers').' deleted.';
        if ($skipped > 0) {
            $message .= ' '.$skipped.' skipped — orders are linked.';
        }

        return response()->json(['message' => $message]);
    }

    /** Ping a courier with its stored credentials and report the balance. */
    public function test(Courier $courier)
    {
        if (! $courier->baseValid()) {
            return response()->json([
                'ok' => false,
                'message' => 'That base URL is not valid. Use the https endpoint for '.$courier->providerLabel().'.',
            ], 422);
        }

        if (! filled($courier->api_key) || ! filled($courier->secret_key)) {
            return response()->json([
                'ok' => false,
                'message' => 'Add both the API key and the secret key first.',
            ], 422);
        }

        $balance = Steadfast::from($courier)->balance();

        if ($balance === null) {
            return response()->json([
                'ok' => false,
                'message' => 'No response from '.$courier->baseUrl().'. Check the base URL and credentials.',
            ], 422);
        }

        // a successful call proves the connection; enable it as a convenience
        if (! $courier->is_enabled) {
            $courier->update(['is_enabled' => true]);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Connected to '.$courier->baseUrl().'. Balance: ৳'.number_format($balance),
            'balance' => $balance,
        ]);
    }

    /**
     * Send selected orders through a courier, one at a time.
     */
    public function send(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'courier_id' => ['nullable', 'integer', 'exists:couriers,id'],
        ]);

        $courier = isset($data['courier_id'])
            ? Courier::find($data['courier_id'])
            : Courier::preferred();

        if (! $courier) {
            return response()->json(['ok' => false, 'message' => 'No courier is set up yet. Open Settings → Courier.'], 422);
        }

        $client = Steadfast::from($courier);

        if (! $client->ready()) {
            return response()->json([
                'ok' => false,
                'message' => $courier->name.' is not ready. Check its base URL, API key and secret key, and make sure it is enabled.',
            ], 422);
        }

        $orders = Order::with('items')->whereIn('id', $data['ids'])->get();

        $sent = 0;
        $failed = 0;
        $results = [];

        foreach ($orders as $order) {
            $result = $client->createOrder($order);

            if ($result['ok']) {
                $order->update([
                    'courier_id' => $courier->id,
                    'steadfast_consignment_id' => $result['consignment_id'],
                    'steadfast_tracking_code' => $result['tracking_code'] ?? null,
                    'steadfast_status' => $result['status'] ?? 'in_review',
                    'steadfast_sent_at' => now(),
                    'tracking_number' => $result['tracking_code'] ?? $order->tracking_number,
                ]);

                if (! $order->isClosed()) {
                    $order->moveTo('shipped');
                }

                $sent++;
            } else {
                $failed++;
                Log::info('Courier send failed', [
                    'courier' => $courier->name,
                    'order' => $order->order_number,
                    'message' => $result['message'],
                ]);
            }

            $results[] = [
                'order' => $order->order_number,
                'ok' => $result['ok'],
                'message' => $result['message'],
                'consignment_id' => $result['consignment_id'] ?? null,
            ];
        }

        $message = $sent.' '.($sent === 1 ? 'order' : 'orders').' sent via '.$courier->name.'.';
        if ($failed > 0) {
            $message .= ' '.$failed.' failed.';
        }

        return response()->json([
            'ok' => $failed === 0,
            'message' => $message,
            'sent' => $sent,
            'failed' => $failed,
            'results' => $results,
        ]);
    }

    /** Refresh the courier status for a single order. */
    public function refresh(Order $order)
    {
        if (! $order->hasConsignment()) {
            return response()->json(['ok' => false, 'message' => 'This order has not been sent to a courier.'], 422);
        }

        $courier = $order->courier ?? Courier::preferred();

        if (! $courier) {
            return response()->json(['ok' => false, 'message' => 'No courier is configured.'], 422);
        }

        $status = Steadfast::from($courier)->status($order);

        if ($status === null) {
            return response()->json(['ok' => false, 'message' => 'Could not fetch the courier status.'], 422);
        }

        $order->update(['steadfast_status' => $status]);

        return response()->json([
            'ok' => true,
            'message' => 'Courier status: '.($order->fresh()->steadfastStatusLabel() ?? $status),
            'status' => $status,
            'label' => $order->fresh()->steadfastStatusLabel(),
        ]);
    }

    protected function validated(Request $request, ?Courier $courier = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'provider' => ['required', 'string', \Illuminate\Validation\Rule::in(array_keys(Courier::PROVIDERS))],
            'base_url' => ['required', 'string', 'max:255'],
            'api_key' => ['nullable', 'string', 'max:255'],
            'secret_key' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'note' => ['nullable', 'string', 'max:500'],
            'is_enabled' => ['nullable', 'boolean'],
        ], [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number.',
        ]);

        $payload = [
            'name' => $data['name'],
            'provider' => $data['provider'],
            'base_url' => rtrim(trim($data['base_url']), '/'),
            'api_key' => $data['api_key'] ?? null,
            'phone' => $data['phone'] ?? null,
            'note' => $data['note'] ?? null,
            'is_enabled' => $request->boolean('is_enabled'),
        ];

        // blank secret keeps the stored one
        if (! empty($data['secret_key'])) {
            $payload['secret_key'] = $data['secret_key'];
        }

        // validate the base URL against the provider's allowed hosts
        $probe = new Courier($payload + ['secret_key' => $courier?->secret_key]);

        if (! $probe->baseValid()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'base_url' => 'Use an https '.$probe->providerLabel().' endpoint, for example '
                    .(Courier::DEFAULT_BASE[$data['provider']] ?? 'https://…').'.',
            ]);
        }

        return $payload;
    }
}
