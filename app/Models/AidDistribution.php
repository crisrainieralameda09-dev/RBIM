<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AidDistribution extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'aid_id';

    protected $fillable = [
        'barangay_id', 'user_id', 'distributed_by', 'aid_type',
        'quantity', 'date_distributed', 'notes',
    ];

    protected function casts(): array
    {
        return ['date_distributed' => 'date'];
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(LocBarangay::class, 'barangay_id', 'barangay_id');
    }

    public function resident(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'user_id', 'user_id');
    }

    public function distributor(): BelongsTo
    {
        return $this->belongsTo(AcUser::class, 'distributed_by', 'user_id');
    }
}
