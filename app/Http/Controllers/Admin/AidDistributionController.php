<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AidDistribution;
use Illuminate\Http\Request;

class AidDistributionController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = AidDistribution::with(['resident', 'distributor', 'barangay']);
        $this->scopedQuery($query, $request->user());
        $records = $query->latest('date_distributed')->paginate(20);

        return view('admin.aid-distribution.index', compact('records'));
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

    public function destroy(AidDistribution $aid)
    {
        $aid->delete();

        return back()->with('success', 'Record deleted.');
    }
}
