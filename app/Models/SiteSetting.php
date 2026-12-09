<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name', 'tagline', 'logo', 'favicon',
        'email', 'phone', 'whatsapp', 'address', 'hours',
        'facebook', 'instagram', 'youtube', 'tiktok', 'pinterest',
        'map_embed', 'meta_description',
    ];

    public const SOCIALS = [
        'facebook' => ['label' => 'Facebook', 'icon' => 'i-facebook'],
        'instagram' => ['label' => 'Instagram', 'icon' => 'i-instagram'],
        'youtube' => ['label' => 'YouTube', 'icon' => 'i-youtube'],
        'tiktok' => ['label' => 'TikTok', 'icon' => 'i-tiktok'],
        'whatsapp' => ['label' => 'WhatsApp', 'icon' => 'i-whatsapp'],
        'pinterest' => ['label' => 'Pinterest', 'icon' => 'i-pinterest'],
    ];

    /**
     * There is exactly one settings row; create it on first read so the
     * admin screen and the storefront agree on defaults.
     */
    public static function current(): self
    {
        return static::query()->first() ?? static::create([
            'site_name' => 'HandiBloom',
            'tagline' => 'Handmade with Love',
            'email' => 'hello@handibloom.test',
            'phone' => '01712345678',
            'address' => 'House 24, Road 11, Banani, Dhaka 1213',
            'hours' => 'Thu–Sat, 11am to 6pm',
        ]);
    }

    public function logoUrl(): ?string
    {
        return $this->logo ? '/storage/'.$this->logo : null;
    }

    public function faviconUrl(): ?string
    {
        return $this->favicon ? '/storage/'.$this->favicon : null;
    }

    /** Socials that actually have a URL set. */
    public function socialLinks(): array
    {
        $out = [];

        foreach (self::SOCIALS as $key => $meta) {
            $url = trim((string) $this->{$key});

            if ($url !== '') {
                $out[] = ['key' => $key, 'label' => $meta['label'], 'icon' => $meta['icon'], 'url' => $url];
            }
        }

        return $out;
    }

    /** Pretty phone: 01712345678 -> 01712 345678 */
    public function phoneDisplay(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone) ?: '';

        return strlen($digits) === 11 ? substr($digits, 0, 5).' '.substr($digits, 5) : (string) $this->phone;
    }

    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) ($this->whatsapp ?: $this->phone)) ?: '';

        return $digits !== '' ? 'https://wa.me/88'.$digits : null;
    }

    /**
     * The admin may paste a full <iframe> snippet or just the URL.
     * Pull out a usable map src, or null when nothing sensible is set.
     */
    public function mapEmbedUrl(): ?string
    {
        $raw = trim((string) $this->map_embed);

        if ($raw === '') {
            return null;
        }

        if (preg_match('/src=["\']([^"\']+)["\']/i', $raw, $m)) {
            $raw = trim($m[1]);
        }

        // only trust map providers over https
        if (! preg_match('#^https://(www\.)?(google\.[a-z.]+/maps|maps\.google\.com|maps\.app\.goo\.gl|openstreetmap\.org)#i', $raw)) {
            return null;
        }

        return $raw;
    }

    public function hasMap(): bool
    {
        return $this->mapEmbedUrl() !== null;
    }

    /**
     * Optionally seed the "pinterest" column lazily for older rows.
     */
    public function socialUrl(string $key): ?string
    {
        $url = trim((string) ($this->{$key} ?? ''));

        return $url !== '' ? $url : null;
    }
}
