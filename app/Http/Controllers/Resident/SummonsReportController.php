<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\SummonsReport;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SummonsReportController extends Controller
{
    public function index(Request $request)
    {
        return view('resident.summons.index', [
            'reports' => SummonsReport::where('user_id', $request->user()->user_id)
                ->with('barangay')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create()
    {
        return view('resident.summons.create');
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'report_type' => ['required', 'string'],
            'description' => ['required', 'string', 'max:5000'],
            'incident_date' => ['required', 'date'],
            'respondent_name' => ['nullable', 'string', 'max:255'],
            'respondent_address' => ['nullable', 'string'],
            'respondent_contact' => ['nullable', 'string', 'max:100'],
            'complaint_description' => ['nullable', 'string'],
            'requested_relief' => ['nullable', 'string'],
            'urgency' => ['required', 'in:low,medium,high,critical'],
        ]);

        $report = SummonsReport::create([
            ...$validated,
            'user_id' => $user->user_id,
            'barangay_id' => $user->barangay_id,
            'reference_number' => 'SR-'.strtoupper(Str::random(8)),
            'complainant_name' => $user->name,
            'complainant_address' => $user->barangay?->name.', Bago City',
            'complainant_contact' => $user->phone_number,
            'date_filed' => now()->toDateString(),
            'status' => 'new',
        ]);

        AuditLogService::log('summons_submitted', 'summons', $user->barangay_id, [
            'report_id' => $report->report_id,
        ]);

        return redirect()->route('resident.summons.show', $report)
            ->with('success', 'Report filed successfully.');
    }

    public function show(Request $request, SummonsReport $summon)
    {
        if ($summon->user_id !== $request->user()->user_id) {
            abort(403);
        }

        return view('resident.summons.show', [
            'report' => $summon->load('barangay'),
        ]);
    }
}
