<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LocProvince extends Model
{
    protected $table = 'loc_provinces';

    protected $primaryKey = 'province_id';

    protected $fillable = ['region_id', 'code', 'name'];

    public function region(): BelongsTo
    {
        return $this->belongsTo(LocRegion::class, 'region_id', 'region_id');
    }

    public function cities(): HasMany
    {
        return $this->hasMany(LocCity::class, 'province_id', 'province_id');
    }
}
