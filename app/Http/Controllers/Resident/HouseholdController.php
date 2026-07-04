<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\HouseholdMember;
use Illuminate\Http\Request;

class HouseholdController extends Controller
{
    public function index(Request $request)
    {
        $members = $request->user()
            ->householdMembers()
            ->latest()
            ->get();

        return view('resident.household.index', compact('members'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'birthdate' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
            'civil_status' => 'nullable|string|max:30',
            'relationship' => 'required|string|max:50',
            'contact_number' => 'nullable|string|max:20',
            'personal_email' => 'nullable|email|max:255',
            'house_number' => 'nullable|string|max:50',
            'is_senior' => 'nullable|boolean',
            'is_pwd' => 'nullable|boolean',
            'is_pregnant' => 'nullable|boolean',
        ]);

        HouseholdMember::create([
            ...$data,
            'head_user_id' => $user->user_id,
            'barangay_id' => $user->barangay_id,
            'is_senior' => $request->boolean('is_senior'),
            'is_pwd' => $request->boolean('is_pwd'),
            'is_pregnant' => $request->boolean('is_pregnant'),
            'is_active' => true,
        ]);

        return back()->with('success', 'Family member added.');
    }

    public function destroy(Request $request, HouseholdMember $member)
    {
        abort_unless($member->head_user_id === $request->user()->user_id, 403);

        $member->delete();

        return back()->with('success', 'Family member removed.');
    }
}
