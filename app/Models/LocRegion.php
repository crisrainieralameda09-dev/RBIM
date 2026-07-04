<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LocRegion extends Model
{
    protected $table = 'loc_regions';

    protected $primaryKey = 'region_id';

    protected $fillable = ['code', 'name', 'abbreviation'];

    public function provinces(): HasMany
    {
        return $this->hasMany(LocProvince::class, 'region_id', 'region_id');
    }
}
