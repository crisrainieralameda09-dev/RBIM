<?php

namespace App\Http\Controllers\Concerns;

use App\Models\AcUser;
use App\Services\BarangayScopeService;
use Illuminate\Database\Eloquent\Builder;

trait ScopesToBarangay
{
    protected function scopedQuery(Builder $query, AcUser $user, string $column = 'barangay_id'): Builder
    {
        return app(BarangayScopeService::class)->scopeForUser($query, $user, $column);
    }

    protected function barangayId(AcUser $user): int
    {
        return $user->barangay_id ?? $user->managedBarangayIds()[0] ?? 0;
    }
}
