<?php

namespace App\Http\Controllers\HealthWorker;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AcUser;
use Illuminate\Http\Request;

class VulnerableSectorController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = AcUser::with(['barangay', 'residentProfile', 'healthProfile'])
            ->whereHas('role', fn ($q) => $q->where('slug', 'resident'))
            ->whereHas('residentProfile', function ($q) {
                $q->where('is_senior', true)->orWhere('is_pwd', true)->orWhere('is_pregnant', true);
            });

        $this->scopedQuery($query, $request->user());

        if ($sector = $request->input('sector')) {
            $query->whereHas('residentProfile', match ($sector) {
                'senior' => fn ($q) => $q->where('is_senior', true),
                'pwd' => fn ($q) => $q->where('is_pwd', true),
                'pregnant' => fn ($q) => $q->where('is_pregnant', true),
                default => fn ($q) => $q,
            });
        }

        $residents = $query->orderBy('last_name')->paginate(20);

        return view('healthworker.vulnerable-sectors.index', compact('residents'));
    }
}
