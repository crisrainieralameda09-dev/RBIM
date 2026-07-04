<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PregnancyValidation extends Model
{
    protected $primaryKey = 'validation_id';

    protected $fillable = [
        'barangay_id', 'user_id', 'household_member_id', 'request_type',
        'last_menstrual_period', 'expected_due_date', 'status', 'validated_by', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'last_menstrual_period' => 'date',
            'expected_due_date' => 'date',
        ];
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
