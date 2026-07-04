<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcUser;
use App\Models\DocumentRequest;
use App\Models\LocBarangay;
use App\Models\JobSeekerApplication;
use App\Models\RecordTransfer;
use App\Models\SummonsReport;
use App\Services\BarangayScopeService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private BarangayScopeService $scope) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $barangayIds = $user->managedBarangayIds();

        $documentsQuery = DocumentRequest::query();
        $summonsQuery = SummonsReport::query();
        $residentsQuery = AcUser::whereHas('role', fn ($q) => $q->where('slug', 'resident'));
        $transfersQuery = RecordTransfer::query();

        $jobSeekersQuery = JobSeekerApplication::query();

        $this->scope->scopeForUser($documentsQuery, $user);
        $this->scope->scopeForUser($summonsQuery, $user);
        $this->scope->scopeForUser($residentsQuery, $user);
        $this->scope->scopeForUser($jobSeekersQuery, $user);
        $this->scope->scopeTransfersForUser($transfersQuery, $user);

        $barangays = LocBarangay::whereIn('barangay_id', $barangayIds)->orderBy('name')->get();

        return view('admin.dashboard', [
            'user' => $user,
            'barangays' => $barangays,
            'stats' => [
                'documents_pending' => (clone $documentsQuery)->where('status', 'pending')->count(),
                'documents_total' => (clone $documentsQuery)->count(),
                'summons_new' => (clone $summonsQuery)->whereIn('status', ['new', 'for_mediation'])->count(),
                'summons_total' => (clone $summonsQuery)->count(),
                'residents' => (clone $residentsQuery)->count(),
                'transfers_pending' => (clone $transfersQuery)->where('status', 'pending')->count(),
                'job_seekers_pending' => (clone $jobSeekersQuery)->where('status', 'pending')->count(),
                'job_seekers_total' => (clone $jobSeekersQuery)->count(),
            ],
            'recent_documents' => (clone $documentsQuery)->with(['user', 'barangay'])->latest()->take(5)->get(),
            'recent_summons' => (clone $summonsQuery)->with(['user', 'barangay'])->latest()->take(5)->get(),
            'recent_job_seekers' => (clone $jobSeekersQuery)->with(['user', 'barangay'])->latest('applied_at')->take(5)->get(),
        ]);
    }
}
