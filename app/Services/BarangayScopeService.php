<?php

namespace App\Services;

use App\Models\AcUser;
use Illuminate\Database\Eloquent\Builder;

class BarangayScopeService
{
    public function scopeForUser(Builder $query, AcUser $user, string $column = 'barangay_id'): Builder
    {
        $barangayIds = $user->managedBarangayIds();

        if (empty($barangayIds)) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn($column, $barangayIds);
    }

    public function scopeTransfersForUser(Builder $query, AcUser $user): Builder
    {
        $barangayIds = $user->managedBarangayIds();

        if (empty($barangayIds)) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function ($q) use ($barangayIds) {
            $q->whereIn('from_barangay_id', $barangayIds)
                ->orWhereIn('to_barangay_id', $barangayIds);
        });
    }

    public function canAccessBarangay(AcUser $user, int $barangayId): bool
    {
        return in_array($barangayId, $user->managedBarangayIds(), true);
    }
}
