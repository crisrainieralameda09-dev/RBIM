<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Models\LocBarangay;
use App\Models\JobSeekerApplication;
use App\Models\RecordTransfer;
use App\Models\SummonsReport;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('resident.dashboard', [
            'user' => $user->load('barangay'),
            'stats' => [
                'documents' => DocumentRequest::where('user_id', $user->user_id)->count(),
                'documents_pending' => DocumentRequest::where('user_id', $user->user_id)->where('status', 'pending')->count(),
                'summons' => SummonsReport::where('user_id', $user->user_id)->count(),
                'transfers' => RecordTransfer::where('user_id', $user->user_id)->count(),
                'job_seekers' => JobSeekerApplication::where('user_id', $user->user_id)->count(),
            ],
            'recent_documents' => DocumentRequest::where('user_id', $user->user_id)->latest()->take(5)->get(),
            'recent_job_seekers' => JobSeekerApplication::where('user_id', $user->user_id)->latest('applied_at')->take(3)->get(),
            'recent_summons' => SummonsReport::where('user_id', $user->user_id)->latest()->take(5)->get(),
            'transfer_history' => RecordTransfer::where('user_id', $user->user_id)->with(['fromBarangay', 'toBarangay'])->latest()->get(),
        ]);
    }
}
