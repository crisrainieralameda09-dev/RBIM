<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'appointment_id';

    protected $fillable = [
        'barangay_id', 'user_id', 'slot_id', 'healthworker_id', 'appointment_type',
        'scheduled_date', 'scheduled_time', 'status', 'reference_number',
        'contact_number', 'email', 'notes',
    ];

    protected function casts(): array
    {
        return ['scheduled_date' => 'date'];
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'user_id', 'user_id');
    }

    public function slot(): BelongsTo
    {
        return $this->belongsTo(AppointmentSlot::class, 'slot_id', 'slot_id');
    }

    public function healthworker(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'healthworker_id', 'user_id');
    }
}
