<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobPosting extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'job_id';

    protected $fillable = [
        'barangay_id', 'posted_by', 'title', 'company', 'job_type', 'category',
        'description', 'requirements', 'salary_range', 'location', 'deadline', 'slots', 'status',
    ];

    protected function casts(): array
    {
        return ['deadline' => 'date'];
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
