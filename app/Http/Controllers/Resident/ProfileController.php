<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\ResidentProfile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->load(['barangay', 'residentProfile', 'healthProfile']);

        return view('resident.profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $userData = $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'nullable|email|max:255',
            'phone_number' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
        ]);

        $profileData = $request->validate([
            'address' => 'nullable|string|max:255',
            'house_number' => 'nullable|string|max:50',
            'civil_status' => 'nullable|string|max:30',
        ]);

        $user->update($userData);

        ResidentProfile::updateOrCreate(
            ['user_id' => $user->user_id],
            [
                ...$profileData,
                'barangay_id' => $user->barangay_id,
            ]
        );

        return back()->with('success', 'Profile updated.');
    }
}
