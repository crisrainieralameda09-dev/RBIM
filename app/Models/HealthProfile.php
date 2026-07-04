<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class HealthProfile extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'health_profile_id';

    protected $fillable = [
        'barangay_id', 'user_id', 'blood_type', 'height', 'weight',
        'blood_pressure', 'allergies', 'medications', 'medical_history',
        'chronic_diseases', 'disability_details', 'notes',
    ];

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'user_id', 'user_id');
    }
}
