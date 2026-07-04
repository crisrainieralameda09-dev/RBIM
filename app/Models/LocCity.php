<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LocCity extends Model
{
    protected $table = 'loc_cities';

    protected $primaryKey = 'city_id';

    protected $fillable = ['province_id', 'code', 'name', 'zip_code'];

    public function province(): BelongsTo
    {
        return $this->belongsTo(LocProvince::class, 'province_id', 'province_id');
    }

    public function barangays(): HasMany
    {
        return $this->hasMany(LocBarangay::class, 'city_id', 'city_id');
    }
}
