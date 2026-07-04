<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LocPurok extends Model
{
    protected $table = 'loc_puroks';

    protected $primaryKey = 'purok_id';

    protected $fillable = [
        'barangay_id', 'code', 'name', 'description',
        'purok_leader', 'pickup_point_name', 'is_active',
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
