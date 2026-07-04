<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AcRole;
use App\Models\AcUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = AcUser::with(['role', 'barangay'])
            ->whereHas('role', fn ($q) => $q->whereIn('slug', ['barangay_admin', 'healthworker']));

        $this->scopedQuery($query, $request->user());
        $users = $query->orderBy('last_name')->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:ac_users,email',
            'username' => 'required|string|unique:ac_users,username',
            'password' => 'required|string|min:8',
            'role' => 'required|in:barangay_admin,healthworker',
        ]);

        $roleId = AcRole::where('slug', $data['role'])->value('role_id');
        $user = $request->user();

        AcUser::create([
            'role_id' => $roleId,
            'barangay_id' => $this->barangayId($user),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'user_type' => 'staff',
            'status' => 'active',
        ]);

        return back()->with('success', 'User account created.');
    }

    public function destroy(AcUser $staff)
    {
        abort_if($staff->user_id === auth()->id(), 403);
        $staff->update(['status' => 'suspended']);

        return back()->with('success', 'User suspended.');
    }
}
