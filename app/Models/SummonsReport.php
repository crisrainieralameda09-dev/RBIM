<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SummonsReport extends Model
{
    use SoftDeletes;

    protected $table = 'summons_reports';

    protected $primaryKey = 'report_id';

    protected $fillable = [
        'user_id', 'barangay_id', 'reference_number', 'barangay_case_number',
        'criminal_case_number', 'complainant_name', 'complainant_address',
        'complainant_contact', 'report_type', 'complaint_type', 'description',
        'complaint_description', 'requested_relief', 'respondent_name',
        'respondent_address', 'respondent_contact', 'incident_date',
        'date_made', 'date_filed', 'barangay_official', 'official_position',
        'lupon_members', 'hearing_date', 'hearing_location', 'settlement_amount',
        'settlement_terms', 'case_notes', 'processed_by', 'urgency', 'status',
        'nlp_confidence', 'nlp_reasoning', 'nlp_analysis_date',
    ];

    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
            'date_made' => 'date',
            'date_filed' => 'date',
            'hearing_date' => 'datetime',
            'settlement_amount' => 'decimal:2',
            'nlp_confidence' => 'decimal:2',
            'nlp_analysis_date' => 'datetime',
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

    public function processor(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'processed_by', 'user_id');
    }

    public function urgencyColor(): string
    {
        return match ($this->urgency) {
            'low' => 'slate',
            'medium' => 'amber',
            'high' => 'orange',
            'critical' => 'red',
            default => 'slate',
        };
    }
}
