<?php

namespace App\Http\Controllers\HealthWorker;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AcUser;
use App\Models\AidDistribution;
use Illuminate\Http\Request;

class AidDistributionController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = AidDistribution::with(['resident', 'distributor'])
            ->where('distributed_by', $request->user()->user_id);

        $records = $query->latest('date_distributed')->paginate(20);

        $residentsQuery = AcUser::whereHas('role', fn ($q) => $q->where('slug', 'resident'));
        $this->scopedQuery($residentsQuery, $request->user());
        $residents = $residentsQuery->orderBy('last_name')->get(['user_id', 'first_name', 'last_name']);

        return view('healthworker.aid-distribution.index', compact('records', 'residents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:ac_users,user_id',
            'aid_type' => 'required|string|max:100',
            'quantity' => 'nullable|string|max:50',
            'date_distributed' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $user = $request->user();

        AidDistribution::create([
            ...$data,
            'barangay_id' => $this->barangayId($user),
            'distributed_by' => $user->user_id,
        ]);

        return back()->with('success', 'Aid distribution recorded.');
    }
}
