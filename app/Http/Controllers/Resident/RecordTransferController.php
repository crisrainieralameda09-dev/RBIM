<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Models\LocBarangay;
use App\Models\RecordTransfer;
use App\Models\SummonsReport;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class RecordTransferController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('resident.transfers.index', [
            'transfers' => RecordTransfer::where('user_id', $user->user_id)
                ->with(['fromBarangay', 'toBarangay'])
                ->latest()
                ->paginate(10),
            'all_documents' => DocumentRequest::where('user_id', $user->user_id)->with('barangay')->get(),
            'all_summons' => SummonsReport::where('user_id', $user->user_id)->with('barangay')->get(),
        ]);
    }

    public function create()
    {
        return view('resident.transfers.create', [
            'barangays' => LocBarangay::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'to_barangay_id' => ['required', 'exists:loc_barangays,barangay_id', 'different:from_barangay'],
            'reason' => ['required', 'string', 'max:2000'],
            'from_barangay' => ['required'],
        ], [
            'to_barangay_id.different' => 'You must select a different barangay.',
        ]);

        if ((int) $validated['to_barangay_id'] === (int) $user->barangay_id) {
            return back()->withErrors(['to_barangay_id' => 'You are already registered in this barangay.']);
        }

        $pending = RecordTransfer::where('user_id', $user->user_id)->where('status', 'pending')->exists();

        if ($pending) {
            return back()->withErrors(['reason' => 'You already have a pending transfer request.']);
        }

        $transfer = RecordTransfer::create([
            'user_id' => $user->user_id,
            'from_barangay_id' => $user->barangay_id,
            'to_barangay_id' => $validated['to_barangay_id'],
            'reason' => $validated['reason'],
            'requested_by' => $user->user_id,
            'status' => 'pending',
            'records_snapshot' => [
                'documents' => DocumentRequest::where('user_id', $user->user_id)->count(),
                'summons' => SummonsReport::where('user_id', $user->user_id)->count(),
                'requested_at' => now()->toIso8601String(),
            ],
        ]);

        AuditLogService::log('transfer_requested', 'transfers', $user->barangay_id, [
            'transfer_id' => $transfer->transfer_id,
            'to_barangay_id' => $transfer->to_barangay_id,
        ]);

        return redirect()->route('resident.transfers.index')
            ->with('success', 'Transfer request submitted. Your records will remain visible after approval.');
    }
}
