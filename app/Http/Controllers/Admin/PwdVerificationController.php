<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\PwdVerificationRequest;
use Illuminate\Http\Request;

class PwdVerificationController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = PwdVerificationRequest::with(['user', 'barangay']);
        $this->scopedQuery($query, $request->user());
        $requests = $query->latest()->paginate(20);

        return view('admin.pwd-verification.index', compact('requests'));
    }

    public function update(Request $request, PwdVerificationRequest $pwd)
    {
        $data = $request->validate([
            'status' => 'required|in:approved,rejected,expired',
            'admin_notes' => 'nullable|string',
        ]);

        $pwd->update([
            ...$data,
            'processed_by' => $request->user()->user_id,
        ]);

        if ($data['status'] === 'approved' && $pwd->user) {
            $pwd->user->residentProfile()?->update(['is_pwd' => true, 'disability_type' => $pwd->disability_type]);
        }

        return back()->with('success', 'PWD verification updated.');
    }
}
