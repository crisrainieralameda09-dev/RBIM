<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangayChatMessage extends Model
{
    protected $primaryKey = 'message_id';

    protected $fillable = [
        'barangay_id', 'sender_id', 'recipient_id', 'sender_role', 'message', 'is_read',
    ];

    protected function casts(): array
    {
        return ['is_read' => 'boolean'];
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'sender_id', 'user_id');
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }
}
