@extends('layouts.app')
@section('title', 'Transfer Review')
@section('page-title', 'Transfer Request')
@section('page-subtitle', $transfer->user?->name)
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm text-sm">
            <dl class="grid grid-cols-2 gap-4">
                <div><dt class="text-slate-500">From</dt><dd class="font-medium">{{ $transfer->fromBarangay?->name }}</dd></div>
                <div><dt class="text-slate-500">To</dt><dd class="font-medium">{{ $transfer->toBarangay?->name }}</dd></div>
                <div class="col-span-2"><dt class="text-slate-500">Reason</dt><dd>{{ $transfer->reason }}</dd></div>
            </dl>
        </div>
        @if($transfer->records_snapshot)
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h3 class="font-semibold mb-3">Records Snapshot</h3>
            <pre class="text-xs bg-slate-50 p-4 rounded-lg overflow-auto">{{ json_encode($transfer->records_snapshot, JSON_PRETTY_PRINT) }}</pre>
        </div>
        @endif
        <a href="{{ route('admin.residents.show', $transfer->user_id) }}" class="inline-block text-brand-600 text-sm hover:underline">View full resident record history &rarr;</a>
    </div>
    @if($transfer->status === 'pending')
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.transfers.update', $transfer) }}" class="space-y-4 text-sm">
            @csrf @method('PATCH')
            <div><label class="text-slate-600">Decision</label>
                <select name="status" class="w-full rounded-lg border-slate-300 mt-1">
                    <option value="approved">Approve Transfer</option>
                    <option value="rejected">Reject</option>
                </select>
            </div>
            <div><label class="text-slate-600">Remarks</label><textarea name="admin_remarks" rows="3" class="w-full rounded-lg border-slate-300 mt-1"></textarea></div>
            <button class="w-full bg-brand-600 text-white py-2 rounded-lg font-medium">Submit Decision</button>
        </form>
    </div>
    @endif
</div>
@endsection
