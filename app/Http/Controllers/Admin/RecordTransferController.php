<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcUser;
use App\Models\DocumentRequest;
use App\Models\RecordTransfer;
use App\Models\SummonsReport;
use App\Services\AuditLogService;
use App\Services\BarangayScopeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecordTransferController extends Controller
{
    public function __construct(private BarangayScopeService $scope) {}

    public function index(Request $request)
    {
        $query = RecordTransfer::with(['user', 'fromBarangay', 'toBarangay', 'requester']);
        $this->scope->scopeTransfersForUser($query, $request->user());

        return view('admin.transfers.index', [
            'transfers' => $query->latest()->paginate(15),
        ]);
    }

    public function show(Request $request, RecordTransfer $transfer)
    {
        $this->authorizeTransfer($request, $transfer);

        return view('admin.transfers.show', [
            'transfer' => $transfer->load(['user.barangay', 'fromBarangay', 'toBarangay', 'requester', 'approver']),
        ]);
    }

    public function update(Request $request, RecordTransfer $transfer)
    {
        $this->authorizeTransfer($request, $transfer);

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected,completed'],
            'admin_remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($transfer, $validated, $request) {
            $transfer->update([
                'status' => $validated['status'],
                'admin_remarks' => $validated['admin_remarks'] ?? $transfer->admin_remarks,
                'approved_by' => $request->user()->user_id,
            ]);

            if ($validated['status'] === 'completed' || $validated['status'] === 'approved') {
                $user = $transfer->user;
                $snapshot = [
                    'documents' => DocumentRequest::where('user_id', $user->user_id)->get()->toArray(),
                    'summons' => SummonsReport::where('user_id', $user->user_id)->get()->toArray(),
                    'previous_barangay_id' => $user->barangay_id,
                    'transferred_at' => now()->toIso8601String(),
                ];

                $user->update(['barangay_id' => $transfer->to_barangay_id]);

                $transfer->update([
                    'status' => 'completed',
                    'records_snapshot' => $snapshot,
                    'completed_at' => now(),
                ]);
            }
        });

        AuditLogService::log('transfer_processed', 'transfers', $transfer->to_barangay_id, [
            'transfer_id' => $transfer->transfer_id,
            'status' => $transfer->status,
        ]);

        return back()->with('success', 'Transfer request processed.');
    }

    public function residentHistory(Request $request, AcUser $resident)
    {
        if ($resident->barangay_id && ! $this->scope->canAccessBarangay($request->user(), $resident->barangay_id)) {
            abort(403);
        }

        return view('admin.residents.show', [
            'resident' => $resident->load('barangay'),
            'documents' => DocumentRequest::where('user_id', $resident->user_id)->with('barangay')->latest()->get(),
            'summons' => SummonsReport::where('user_id', $resident->user_id)->with('barangay')->latest()->get(),
            'transfers' => RecordTransfer::where('user_id', $resident->user_id)->with(['fromBarangay', 'toBarangay'])->latest()->get(),
        ]);
    }

    private function authorizeTransfer(Request $request, RecordTransfer $transfer): void
    {
        $user = $request->user();
        $ids = $user->managedBarangayIds();

        if (! in_array($transfer->to_barangay_id, $ids, true) && ! in_array($transfer->from_barangay_id, $ids, true)) {
            abort(403);
        }
    }
}
