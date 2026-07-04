<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use Illuminate\Http\Request;

class JobPostingController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = JobPosting::with(['author', 'barangay']);
        $this->scopedQuery($query, $request->user());
        $jobs = $query->latest()->paginate(15);

        return view('admin.job-postings.index', compact('jobs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'job_type' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'salary_range' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'deadline' => 'nullable|date',
            'slots' => 'nullable|integer|min:1',
        ]);

        $user = $request->user();
        JobPosting::create([
            ...$data,
            'barangay_id' => $this->barangayId($user),
            'posted_by' => $user->user_id,
            'status' => 'active',
            'slots' => $data['slots'] ?? 1,
        ]);

        return back()->with('success', 'Job posting created.');
    }

    public function destroy(JobPosting $job)
    {
        $job->delete();

        return back()->with('success', 'Job posting removed.');
    }
}
