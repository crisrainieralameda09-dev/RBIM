<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LocBarangay extends Model
{
    protected $table = 'loc_barangays';

    protected $primaryKey = 'barangay_id';

    protected $fillable = [
        'city_id', 'code', 'name', 'description', 'contact_email', 'contact_phone',
        'barangay_captain', 'captain_signature_path', 'logo_path', 'total_population',
        'latitude', 'longitude', 'evacuation_needed', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'evacuation_needed' => 'boolean',
            'is_active' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(LocCity::class, 'city_id', 'city_id');
    }

    public function puroks(): HasMany
    {
        return $this->hasMany(LocPurok::class, 'barangay_id', 'barangay_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(AcUser::class, 'barangay_id', 'barangay_id');
    }

    public function admins(): HasMany
    {
        return $this->hasMany(AcBarangayAdmin::class, 'barangay_id', 'barangay_id');
    }
}
