<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AcUser;
use Illuminate\Http\Request;

class VulnerableSectorController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = AcUser::with(['barangay', 'residentProfile'])
            ->whereHas('role', fn ($q) => $q->where('slug', 'resident'))
            ->whereHas('residentProfile', function ($q) {
                $q->where('is_senior', true)->orWhere('is_pwd', true)->orWhere('is_pregnant', true);
            });

        $this->scopedQuery($query, $request->user());
        $residents = $query->orderBy('last_name')->paginate(20);

        return view('admin.vulnerable-sectors.index', compact('residents'));
    }
}
