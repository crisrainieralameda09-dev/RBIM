<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResidentProfile extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'profile_id';

    protected $fillable = [
        'user_id', 'barangay_id', 'address', 'house_number', 'civil_status',
        'is_senior', 'senior_id', 'is_pwd', 'pwd_id', 'disability_type',
        'is_pregnant', 'pregnancy_due_date', 'last_menstrual_period',
        'profile_picture', 'id_image',
    ];

    protected function casts(): array
    {
        return [
            'is_senior' => 'boolean',
            'is_pwd' => 'boolean',
            'is_pregnant' => 'boolean',
            'pregnancy_due_date' => 'date',
            'last_menstrual_period' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'user_id', 'user_id');
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }
}
