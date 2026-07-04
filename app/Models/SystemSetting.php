<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemSetting extends Model
{
    protected $primaryKey = 'setting_id';

    protected $fillable = ['barangay_id', 'key', 'value'];

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }

    public static function getValue(string $key, ?int $barangayId = null, ?string $default = null): ?string
    {
        $setting = static::query()
            ->where('key', $key)
            ->where('barangay_id', $barangayId)
            ->first();

        return $setting?->value ?? $default;
    }

    public static function setValue(string $key, ?string $value, ?int $barangayId = null): void
    {
        static::updateOrCreate(
            ['barangay_id' => $barangayId, 'key' => $key],
            ['value' => $value]
        );
    }
}
