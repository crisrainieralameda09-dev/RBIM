<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Announcement extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'announcement_id';

    protected $fillable = [
        'barangay_id', 'posted_by', 'title', 'content', 'image_path',
        'category', 'target_audience', 'posted_at', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'posted_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'posted_by', 'user_id');
    }
}
