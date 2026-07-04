<?php

namespace App\Http\Controllers\HealthWorker;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AcUser;
use Illuminate\Http\Request;

class CitizenController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = AcUser::with(['barangay', 'residentProfile', 'healthProfile'])
            ->whereHas('role', fn ($q) => $q->where('slug', 'resident'));

        $this->scopedQuery($query, $request->user());

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('resident_code', 'like', "%{$search}%");
            });
        }

        $citizens = $query->orderBy('last_name')->paginate(20);

        return view('healthworker.citizens.index', compact('citizens'));
    }
}
