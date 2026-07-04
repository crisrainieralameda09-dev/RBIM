<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PwdVerificationRequest extends Model
{
    protected $primaryKey = 'request_id';

    protected $fillable = [
        'barangay_id', 'user_id', 'household_member_id', 'pwd_id_number',
        'disability_type', 'status', 'admin_notes', 'processed_by', 'expires_at',
    ];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime'];
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'user_id', 'user_id');
    }
}
