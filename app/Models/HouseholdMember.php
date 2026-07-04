<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class HouseholdMember extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'member_id';

    protected $fillable = [
        'head_user_id', 'barangay_id', 'house_number', 'first_name', 'middle_name',
        'last_name', 'birthdate', 'gender', 'civil_status', 'relationship',
        'password', 'personal_email', 'email_verified', 'contact_number',
        'is_senior', 'is_pwd', 'is_pregnant', 'profile_picture', 'id_image', 'is_active',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'birthdate' => 'date',
            'email_verified' => 'boolean',
            'is_senior' => 'boolean',
            'is_pwd' => 'boolean',
            'is_pregnant' => 'boolean',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function getNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    public function head(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'head_user_id', 'user_id');
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }
}
