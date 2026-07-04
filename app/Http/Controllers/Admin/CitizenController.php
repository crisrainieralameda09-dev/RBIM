<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AcUser;
use App\Models\ResidentProfile;
use Illuminate\Http\Request;

class CitizenController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = AcUser::with(['barangay', 'residentProfile'])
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

        return view('admin.citizens.index', compact('citizens'));
    }

    public function show(AcUser $citizen)
    {
        abort_unless($citizen->isResident(), 404);
        $citizen->load(['barangay', 'residentProfile', 'healthProfile', 'householdMembers', 'documentRequests']);

        return view('admin.citizens.show', compact('citizen'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'nullable|email',
            'phone_number' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
            'address' => 'nullable|string',
            'house_number' => 'nullable|string|max:50',
            'civil_status' => 'nullable|string|max:30',
        ]);

        $user = $request->user();
        $barangayId = $this->barangayId($user);

        $citizen = AcUser::create([
            'role_id' => \App\Models\AcRole::where('slug', 'resident')->value('role_id'),
            'barangay_id' => $barangayId,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'] ?? null,
            'phone_number' => $data['phone_number'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'gender' => $data['gender'] ?? null,
            'user_type' => 'resident',
            'status' => 'active',
            'password' => bcrypt('password'),
        ]);

        ResidentProfile::create([
            'user_id' => $citizen->user_id,
            'barangay_id' => $barangayId,
            'address' => $data['address'] ?? null,
            'house_number' => $data['house_number'] ?? null,
            'civil_status' => $data['civil_status'] ?? null,
        ]);

        return redirect()->route('admin.citizens.index')->with('success', 'Citizen record created.');
    }
}
