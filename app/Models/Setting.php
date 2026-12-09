<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $table = 'settings';

    protected $fillable = [
        'key',
        'value',
        'label',
        'description',
    ];

    /**
     * Get a setting value by key with fallback default.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting_{$key}", 3600, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Set/update a setting value by key.
     */
    public static function set(string $key, mixed $value, ?string $label = null, ?string $description = null): static
    {
        $payload = ['value' => $value];
        if ($label !== null) {
            $payload['label'] = $label;
        }
        if ($description !== null) {
            $payload['description'] = $description;
        }

        $setting = static::updateOrCreate(
            ['key' => $key],
            $payload
        );

        Cache::forget("setting_{$key}");

        return $setting;
    }

    /**
     * Apakah fitur Form Audit RMAR (16 checkpoint + gatekeeper tiket) sedang diaktifkan di Pengaturan Sistem.
     * Default: aktif (true) agar kompatibel penuh dengan tata kelola RMAR bila belum diubah.
     */
    public static function isRmarAuditEnabled(): bool
    {
        $raw = static::get('rmar_audit_enabled', '1');

        if (is_bool($raw)) {
            return $raw;
        }

        return in_array(strtolower(trim((string) $raw)), ['1', 'true', 'yes', 'on'], true);
    }
}
