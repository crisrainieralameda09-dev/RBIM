<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\CensusRecord;
use Illuminate\Http\Request;

class CensusController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = CensusRecord::with(['user', 'barangay']);
        $this->scopedQuery($query, $request->user());
        $records = $query->latest()->paginate(20);

        return view('admin.census.index', compact('records'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'nullable|exists:ac_users,user_id',
            'house_number' => 'nullable|string|max:50',
            'occupation' => 'nullable|string',
            'education_level' => 'nullable|string',
            'monthly_income' => 'nullable|numeric',
            'is_senior' => 'boolean',
            'is_pwd' => 'boolean',
            'is_pregnant' => 'boolean',
            'is_4ps' => 'boolean',
        ]);

        $user = $request->user();
        CensusRecord::create([
            ...$data,
            'barangay_id' => $this->barangayId($user),
            'source' => 'admin',
        ]);

        return back()->with('success', 'Census record added.');
    }
}
