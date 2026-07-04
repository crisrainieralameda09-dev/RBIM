<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentRequest extends Model
{
    use SoftDeletes;

    protected $table = 'document_requests';

    protected $primaryKey = 'request_id';

    protected $fillable = [
        'user_id', 'barangay_id', 'household_member_id', 'document_type',
        'purpose', 'status', 'remarks', 'additional_info', 'form_data',
        'ats_score', 'ats_breakdown', 'ats_recommendation',
        'request_date', 'processed_by', 'printed_at',
    ];

    protected function casts(): array
    {
        return [
            'form_data' => 'array',
            'ats_breakdown' => 'array',
            'ats_score' => 'decimal:2',
            'request_date' => 'datetime',
            'printed_at' => 'datetime',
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
