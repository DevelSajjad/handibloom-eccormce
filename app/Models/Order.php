<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    /**
     * The fulfilment pipeline, in order. The key is what we store;
     * the label is what everyone reads.
     */
    public const STATUSES = [
        'placed' => 'Placed',
        'making' => 'Being made',
        'packed' => 'Packed',
        'shipped' => 'On its way',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ];

    /** Statuses that end the order — no further movement is expected. */
    public const CLOSED_STATUSES = ['delivered', 'cancelled'];

    protected $fillable = [
        'order_number', 'name', 'email', 'phone', 'address',
        'shipping_method', 'payment_method', 'subtotal', 'discount',
        'delivery', 'cod_fee', 'total', 'promo', 'status', 'placed_at',
        'tracking_number', 'admin_note', 'status_changed_at',
        'steadfast_consignment_id', 'steadfast_tracking_code',
        'steadfast_status', 'steadfast_sent_at', 'courier_id',
    ];

    protected $casts = [
        'placed_at' => 'datetime',
        'status_changed_at' => 'datetime',
        'steadfast_sent_at' => 'datetime',
        'steadfast_consignment_id' => 'integer',
    ];

    /** Whether this order has been handed to SteadFast. */
    public function hasConsignment(): bool
    {
        return (bool) $this->steadfast_consignment_id;
    }

    /** A human label for the SteadFast delivery status. */
    public function steadfastStatusLabel(): ?string
    {
        return match ($this->steadfast_status) {
            'in_review' => 'In review',
            'pending' => 'In transit',
            'hold' => 'On hold',
            'delivered' => 'Delivered',
            'partial_delivered' => 'Partially delivered',
            'cancelled' => 'Cancelled by courier',
            'delivered_approval_pending' => 'Delivered — approving',
            'partial_delivered_approval_pending' => 'Partial — approving',
            'cancelled_approval_pending' => 'Cancelled — approving',
            'unknown' => 'Unknown',
            null, '' => null,
            default => Str::headline($this->steadfast_status),
        };
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** The courier account this order was handed to. */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? Str::headline($this->status ?? 'Unknown');
    }

    /** Pill class matching the status (`admin.css` defines these). */
    public function statusClass(): string
    {
        return match ($this->status) {
            'placed' => 'pending',
            'making' => 'packed',
            'packed' => 'packed',
            'shipped' => 'shipped',
            'delivered' => 'delivered',
            'cancelled' => 'pending',
            default => 'pending',
        };
    }

    /** Index into the five-step tracker (delivered collapses onto 'Delivered'). */
    public function stage(): int
    {
        return match ($this->status) {
            'making' => 1,
            'packed' => 2,
            'shipped' => 3,
            'delivered' => 4,
            default => 0,
        };
    }

    /** Label as the customer reads it on the storefront. */
    public function customerStatusLabel(): string
    {
        return match ($this->status) {
            'placed' => 'Order placed',
            'making' => 'Being made',
            'packed' => 'Packed',
            'shipped' => 'On its way',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            default => $this->statusLabel(),
        };
    }

    /** Storefront status chip class (`pages.css`). */
    public function customerStatusClass(): string
    {
        return match ($this->status) {
            'placed' => 'status-placed',
            'making', 'packed' => 'status-packed',
            'shipped' => 'status-shipped',
            'delivered' => 'status-delivered',
            'cancelled' => 'status-cancelled',
            default => 'status-placed',
        };
    }

    public function isClosed(): bool
    {
        return in_array($this->status, self::CLOSED_STATUSES, true);
    }

    /** Total units in the order. */
    public function pieceCount(): int
    {
        return (int) $this->items->sum('qty');
    }

    public function moveTo(string $status): void
    {
        if ($status === $this->status) {
            return;
        }

        $this->status = $status;
        $this->status_changed_at = now();
        $this->save();
    }

    public static function generateNumber(): string
    {
        return 'HB'.str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
    }
}
