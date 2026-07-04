<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobSeekerApplication;
use App\Services\AuditLogService;
use App\Services\BarangayScopeService;
use Illuminate\Http\Request;

class JobSeekerController extends Controller
{
    public function __construct(private BarangayScopeService $scope) {}

    public function index(Request $request)
    {
        $query = JobSeekerApplication::with(['user', 'barangay']);
        $this->scope->scopeForUser($query, $request->user());

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        return view('admin.job-seekers.index', [
            'applications' => $query->latest('applied_at')->paginate(15)->withQueryString(),
            'filters' => $request->only(['status']),
        ]);
    }

    public function show(Request $request, JobSeekerApplication $jobSeeker)
    {
        if (! $this->scope->canAccessBarangay($request->user(), $jobSeeker->barangay_id)) {
            abort(403);
        }

        return view('admin.job-seekers.show', [
            'application' => $jobSeeker->load(['user', 'barangay', 'purok', 'processor']),
        ]);
    }

    public function update(Request $request, JobSeekerApplication $jobSeeker)
    {
        if (! $this->scope->canAccessBarangay($request->user(), $jobSeeker->barangay_id)) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,completed'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $updates = [
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? $jobSeeker->remarks,
            'processed_by' => $request->user()->user_id,
        ];

        if (in_array($validated['status'], ['approved', 'completed'], true) && ! $jobSeeker->certification_number) {
            $brgyCode = str_pad((string) $jobSeeker->barangay_id, 3, '0', STR_PAD_LEFT);
            $updates['certification_number'] = 'BC-FTJS-'.$brgyCode.'-'.now()->format('Y').'-'.str_pad((string) $jobSeeker->application_id, 5, '0', STR_PAD_LEFT);
            $updates['issued_at'] = now()->toDateString();
            $updates['valid_until'] = now()->addMonths(config('job_seeker.certification_validity_months', 6))->toDateString();
        }

        $jobSeeker->update($updates);

        AuditLogService::log('job_seeker_updated', 'job_seeker', $jobSeeker->barangay_id, [
            'application_id' => $jobSeeker->application_id,
            'status' => $jobSeeker->status,
        ]);

        return back()->with('success', 'Job seeker application updated.');
    }
}
