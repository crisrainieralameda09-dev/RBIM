<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use Illuminate\Http\Request;

class JobPostingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $jobs = JobPosting::where('barangay_id', $user->barangay_id)
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('deadline')->orWhere('deadline', '>=', now()->toDateString());
            })
            ->latest()
            ->paginate(15);

        return view('resident.job-postings.index', compact('jobs'));
    }
}
