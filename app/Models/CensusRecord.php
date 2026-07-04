<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CensusRecord extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'census_id';

    protected $fillable = [
        'barangay_id', 'user_id', 'household_member_id', 'house_number', 'source',
        'is_senior', 'is_pwd', 'is_pregnant', 'is_4ps', 'occupation',
        'education_level', 'monthly_income', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'is_senior' => 'boolean',
            'is_pwd' => 'boolean',
            'is_pregnant' => 'boolean',
            'is_4ps' => 'boolean',
            'monthly_income' => 'decimal:2',
            'metadata' => 'array',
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
