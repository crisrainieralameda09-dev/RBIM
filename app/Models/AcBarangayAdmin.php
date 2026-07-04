<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcBarangayAdmin extends Model
{
    protected $table = 'ac_barangay_admins';

    protected $fillable = ['user_id', 'barangay_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'user_id', 'user_id');
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }
}
