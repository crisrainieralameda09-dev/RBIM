<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SummonsReport;
use App\Services\AuditLogService;
use App\Services\BarangayScopeService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SummonsReportController extends Controller
{
    public function __construct(private BarangayScopeService $scope) {}

    public function index(Request $request)
    {
        $query = SummonsReport::with(['user', 'barangay', 'processor']);
        $this->scope->scopeForUser($query, $request->user());

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($urgency = $request->get('urgency')) {
            $query->where('urgency', $urgency);
        }

        return view('admin.summons.index', [
            'reports' => $query->latest()->paginate(15)->withQueryString(),
            'filters' => $request->only(['status', 'urgency']),
        ]);
    }

    public function show(Request $request, SummonsReport $summon)
    {
        $this->authorizeBarangay($request, $summon->barangay_id);

        return view('admin.summons.show', [
            'report' => $summon->load(['user', 'barangay', 'processor']),
        ]);
    }

    public function update(Request $request, SummonsReport $summon)
    {
        $this->authorizeBarangay($request, $summon->barangay_id);

        $validated = $request->validate([
            'status' => ['required', 'string'],
            'urgency' => ['required', 'in:low,medium,high,critical'],
            'hearing_date' => ['nullable', 'date'],
            'case_notes' => ['nullable', 'string'],
            'barangay_case_number' => ['nullable', 'string', 'max:50'],
        ]);

        $summon->update([
            ...$validated,
            'processed_by' => $request->user()->user_id,
        ]);

        AuditLogService::log('summons_updated', 'summons', $summon->barangay_id, [
            'report_id' => $summon->report_id,
            'status' => $summon->status,
        ]);

        return back()->with('success', 'Summons report updated successfully.');
    }

    private function authorizeBarangay(Request $request, int $barangayId): void
    {
        if (! $this->scope->canAccessBarangay($request->user(), $barangayId)) {
            abort(403);
        }
    }
}
