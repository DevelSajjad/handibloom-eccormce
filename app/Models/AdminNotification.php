<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

/**
 * One line in the admin bell. Rows are written when something happens on the
 * storefront (an order, a contact note, a new account) and are read/dismissed
 * by whoever is working the console.
 */
class AdminNotification extends Model
{
    public const TYPE_ORDER = 'order';
    public const TYPE_CONTACT = 'contact';
    public const TYPE_CUSTOMER = 'customer';

    public const TYPES = [
        self::TYPE_ORDER => ['label' => 'Order', 'icon' => 'box'],
        self::TYPE_CONTACT => ['label' => 'Message', 'icon' => 'mail'],
        self::TYPE_CUSTOMER => ['label' => 'Customer', 'icon' => 'user'],
    ];

    protected $fillable = [
        'type', 'title', 'body', 'url', 'subject_type', 'subject_id', 'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    public function markRead(): void
    {
        if ($this->read_at === null) {
            $this->forceFill(['read_at' => now()])->save();
        }
    }

    public function markUnread(): void
    {
        if ($this->read_at !== null) {
            $this->forceFill(['read_at' => null])->save();
        }
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type]['label'] ?? 'Notice';
    }

    public function icon(): string
    {
        return self::TYPES[$this->type]['icon'] ?? 'bell';
    }

    /**
     * Record a notification. `$url` is stored relative so the host is never
     * baked into the database.
     */
    public static function record(
        string $type,
        string $title,
        ?string $body,
        string $url,
        ?Model $subject = null
    ): self {
        return static::create([
            'type' => $type,
            'title' => Str::limit($title, 110, ''),
            'body' => $body !== null && $body !== '' ? Str::limit($body, 160, '…') : null,
            'url' => $url,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
        ]);
    }

    /** The shape the bell's JavaScript expects. */
    public function toPayload(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'type_label' => $this->typeLabel(),
            'icon' => $this->icon(),
            'title' => $this->title,
            'body' => $this->body,
            'url' => $this->url,
            'unread' => $this->isUnread(),
            'time' => $this->created_at?->diffForHumans(short: true),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }

    public static function unreadCount(): int
    {
        return static::query()->unread()->count();
    }
}
