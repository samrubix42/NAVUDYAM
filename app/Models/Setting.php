<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    public const CACHE_KEY = 'settings.all';

    /**
     * Flush the cached settings whenever a setting changes.
     */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Get a setting value by key with optional default.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $setting = static::where('key', $key)->first();

        return $setting && $setting->value !== null ? $setting->value : $default;
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, ?string $value): self
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Get all settings as key-value associative array.
     *
     * @return array<string, ?string>
     */
    public static function getAllKeyValues(): array
    {
        return static::query()->pluck('value', 'key')->toArray();
    }

    /**
     * Get all settings as a cached key-value array for use on public pages.
     *
     * @return array<string, ?string>
     */
    public static function cached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn (): array => static::getAllKeyValues());
    }

    /**
     * Get the public contact details (email, phone, address and social links) from settings.
     *
     * @return array{email: ?string, phone: ?string, phone_href: ?string, whatsapp: ?string, whatsapp_href: ?string, address: ?string, facebook: ?string, instagram: ?string, linkedin: ?string}
     */
    public static function contactDetails(): array
    {
        $settings = static::cached();

        $value = fn (string $key): ?string => filled($settings[$key] ?? null) ? trim($settings[$key]) : null;

        $phone = $value('phone');
        $whatsapp = $value('whatsapp');

        return [
            'email' => $value('email'),
            'phone' => $phone,
            'phone_href' => $phone ? 'tel:'.preg_replace('/[^\d+]/', '', $phone) : null,
            'whatsapp' => $whatsapp,
            'whatsapp_href' => $whatsapp ? 'https://wa.me/'.preg_replace('/\D/', '', $whatsapp) : null,
            'address' => $value('address'),
            'facebook' => $value('facebook'),
            'instagram' => $value('instagram'),
            'linkedin' => $value('linkedin'),
        ];
    }

    /**
     * Update or create multiple settings at once.
     *
     * @param  array<string, ?string>  $settings
     */
    public static function setMany(array $settings): void
    {
        foreach ($settings as $key => $value) {
            static::set($key, $value);
        }
    }
}
