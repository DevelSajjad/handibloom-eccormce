<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Courier extends Model
{
    /** Providers we know how to talk to. */
    public const PROVIDERS = [
        'steadfast' => 'SteadFast',
    ];

    /** Default endpoints per provider, used to prefill the form. */
    public const DEFAULT_BASE = [
        'steadfast' => 'https://portal.packzy.com/api/v1',
    ];

    /** Hostnames a provider's base URL is allowed to resolve to. */
    public const ALLOWED_HOSTS = [
        'steadfast' => '/(^|\.)(packzy\.com|steadfast\.com\.bd|steadfast\.com)$/',
    ];

    protected $fillable = [
        'name', 'provider', 'base_url', 'api_key', 'secret_key',
        'phone', 'note', 'is_enabled', 'is_default', 'position',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'is_default' => 'boolean',
        'position' => 'integer',
    ];

    protected $hidden = ['secret_key'];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where('is_enabled', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_default')->orderBy('position')->orderBy('name');
    }

    /** The account new orders are sent through. */
    public static function preferred(): ?self
    {
        return static::query()->enabled()
            ->orderByDesc('is_default')
            ->orderBy('position')
            ->first();
    }

    public function providerLabel(): string
    {
        return self::PROVIDERS[$this->provider] ?? ucfirst((string) $this->provider);
    }

    public function baseUrl(): string
    {
        $base = trim((string) $this->base_url);

        return $base !== ''
            ? rtrim($base, '/')
            : (self::DEFAULT_BASE[$this->provider] ?? '');
    }

    public function baseValid(): bool
    {
        $base = $this->baseUrl();

        if ($base === '' || ! filter_var($base, FILTER_VALIDATE_URL)) {
            return false;
        }

        if (strtolower((string) parse_url($base, PHP_URL_SCHEME)) !== 'https') {
            return false;
        }

        $host = strtolower((string) parse_url($base, PHP_URL_HOST));
        $pattern = self::ALLOWED_HOSTS[$this->provider] ?? null;

        return $host !== '' && ($pattern === null || preg_match($pattern, $host) === 1);
    }

    public function ready(): bool
    {
        return $this->is_enabled
            && filled($this->api_key)
            && filled($this->secret_key)
            && $this->baseValid();
    }

    /** Never render the raw secret. */
    public function secretMasked(): ?string
    {
        $secret = (string) $this->secret_key;

        if ($secret === '') {
            return null;
        }

        return str_repeat('•', max(0, strlen($secret) - 4)).substr($secret, -4);
    }

    /** A warning when the base is not the provider's official host. */
    public function usesCustomBase(): bool
    {
        $official = self::DEFAULT_BASE[$this->provider] ?? null;

        return $official !== null && $this->baseUrl() !== $official;
    }
}
