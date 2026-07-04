<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\HouseholdMember;
use App\Models\PwdVerificationRequest;
use Illuminate\Http\Request;

class PwdRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $requests = PwdVerificationRequest::where('user_id', $user->user_id)
            ->latest()
            ->paginate(15);

        $members = $user->householdMembers()->where('is_active', true)->get();

        return view('resident.pwd-requests.index', compact('requests', 'members'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'household_member_id' => 'nullable|exists:household_members,member_id',
            'pwd_id_number' => 'nullable|string|max:50',
            'disability_type' => 'required|string|max:100',
        ]);

        if (! empty($data['household_member_id'])) {
            $member = HouseholdMember::findOrFail($data['household_member_id']);
            abort_unless($member->head_user_id === $user->user_id, 403);
        }

        PwdVerificationRequest::create([
            'barangay_id' => $user->barangay_id,
            'user_id' => $user->user_id,
            'household_member_id' => $data['household_member_id'] ?? null,
            'pwd_id_number' => $data['pwd_id_number'] ?? null,
            'disability_type' => $data['disability_type'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'PWD verification request submitted.');
    }
}
