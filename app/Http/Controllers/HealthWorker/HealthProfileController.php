<?php

namespace App\Http\Controllers\HealthWorker;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AcUser;
use App\Models\HealthProfile;
use Illuminate\Http\Request;

class HealthProfileController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = HealthProfile::with(['user', 'barangay']);
        $this->scopedQuery($query, $request->user());

        if ($search = $request->input('q')) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $profiles = $query->latest()->paginate(20);

        $residentsQuery = AcUser::whereHas('role', fn ($q) => $q->where('slug', 'resident'));
        $this->scopedQuery($residentsQuery, $request->user());
        $residents = $residentsQuery->orderBy('last_name')->get(['user_id', 'first_name', 'last_name']);

        return view('healthworker.health-profiles.index', compact('profiles', 'residents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:ac_users,user_id',
            'blood_type' => 'nullable|string|max:10',
            'height' => 'nullable|string|max:20',
            'weight' => 'nullable|string|max:20',
            'blood_pressure' => 'nullable|string|max:20',
            'allergies' => 'nullable|string',
            'medications' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'chronic_diseases' => 'nullable|string',
            'disability_details' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $user = $request->user();

        HealthProfile::updateOrCreate(
            ['user_id' => $data['user_id']],
            [
                ...$data,
                'barangay_id' => $this->barangayId($user),
            ]
        );

        return back()->with('success', 'Health profile saved.');
    }

    public function update(Request $request, HealthProfile $healthProfile)
    {
        $data = $request->validate([
            'blood_type' => 'nullable|string|max:10',
            'height' => 'nullable|string|max:20',
            'weight' => 'nullable|string|max:20',
            'blood_pressure' => 'nullable|string|max:20',
            'allergies' => 'nullable|string',
            'medications' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'chronic_diseases' => 'nullable|string',
            'disability_details' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $healthProfile->update($data);

        return back()->with('success', 'Health profile updated.');
    }
}
