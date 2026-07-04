<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\BarangayOfficial;
use Illuminate\Http\Request;

class BarangayOfficialController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = BarangayOfficial::query();
        $this->scopedQuery($query, $request->user());
        $officials = $query->orderBy('display_order')->paginate(20);

        return view('admin.officials.index', compact('officials'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'official_type' => 'nullable|string|max:50',
            'committee' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer',
        ]);

        BarangayOfficial::create([
            ...$data,
            'barangay_id' => $this->barangayId($request->user()),
            'is_active' => true,
        ]);

        return back()->with('success', 'Official added.');
    }

    public function destroy(BarangayOfficial $official)
    {
        $official->delete();

        return back()->with('success', 'Official removed.');
    }
}
