<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobSeekerApplication extends Model
{
    use SoftDeletes;

    protected $table = 'job_seeker_applications';

    protected $primaryKey = 'application_id';

    protected $fillable = [
        'user_id', 'barangay_id', 'reference_number', 'resident_code',
        'first_name', 'middle_name', 'last_name', 'suffix',
        'age', 'birthdate', 'gender', 'civil_status', 'citizenship', 'place_of_birth', 'philsys_id',
        'purok_id', 'purok_name', 'street_address', 'city_municipality', 'province', 'zip_code', 'years_of_residency',
        'mobile_number', 'email',
        'education_level', 'school_name', 'course_or_strand', 'year_graduated',
        'skills', 'work_experience', 'certifications_trainings',
        'has_birth_certificate', 'has_valid_id', 'has_proof_of_residency', 'has_barangay_clearance', 'has_photo_2x2',
        'is_first_time_jobseeker', 'purpose_of_certification', 'target_employer_or_industry', 'never_employed_certified',
        'valid_id_type', 'valid_id_number', 'additional_details',
        'ats_score', 'ats_breakdown', 'ats_recommendation',
        'status', 'certification_number', 'issued_at', 'valid_until', 'remarks', 'processed_by', 'applied_at',
    ];

    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'ats_breakdown' => 'array',
            'ats_score' => 'decimal:2',
            'birthdate' => 'date',
            'issued_at' => 'date',
            'valid_until' => 'date',
            'applied_at' => 'datetime',
            'has_birth_certificate' => 'boolean',
            'has_valid_id' => 'boolean',
            'has_proof_of_residency' => 'boolean',
            'has_barangay_clearance' => 'boolean',
            'has_photo_2x2' => 'boolean',
            'is_first_time_jobseeker' => 'boolean',
            'never_employed_certified' => 'boolean',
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

    public function purok(): BelongsTo
    {
        return $this->belongsTo(LocPurok::class, 'purok_id', 'purok_id');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'processed_by', 'user_id');
    }

    public function fullName(): string
    {
        return trim(implode(' ', array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
            $this->suffix,
        ])));
    }

    public function fullAddress(): string
    {
        $parts = array_filter([
            $this->purok_name ? 'Purok '.$this->purok_name : null,
            $this->street_address,
            'Brgy. '.$this->barangay?->name,
            $this->city_municipality,
            $this->province,
            $this->zip_code,
        ]);

        return implode(', ', $parts);
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'pending' => 'amber',
            'approved' => 'blue',
            'completed' => 'emerald',
            'rejected' => 'red',
            default => 'slate',
        };
    }
}
