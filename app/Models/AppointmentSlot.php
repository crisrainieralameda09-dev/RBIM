<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AppointmentSlot extends Model
{
    protected $primaryKey = 'slot_id';

    protected $fillable = [
        'barangay_id', 'healthworker_id', 'slot_date', 'start_time', 'end_time',
        'max_bookings', 'appointment_type', 'notes', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'slot_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }

    public function healthworker(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'healthworker_id', 'user_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'slot_id', 'slot_id');
    }
}
