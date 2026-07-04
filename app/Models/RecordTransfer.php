<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecordTransfer extends Model
{
    protected $table = 'record_transfers';

    protected $primaryKey = 'transfer_id';

    protected $fillable = [
        'user_id', 'from_barangay_id', 'to_barangay_id', 'reason', 'status',
        'requested_by', 'approved_by', 'admin_remarks', 'records_snapshot', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'records_snapshot' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'user_id', 'user_id');
    }

    public function fromBarangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'from_barangay_id', 'barangay_id');
    }

    public function toBarangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'to_barangay_id', 'barangay_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'requested_by', 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'approved_by', 'user_id');
    }
}
