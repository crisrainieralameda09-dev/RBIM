<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangayOfficial extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'official_id';

    protected $fillable = [
        'barangay_id', 'name', 'position', 'official_type',
        'committee', 'photo_path', 'display_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }
}
