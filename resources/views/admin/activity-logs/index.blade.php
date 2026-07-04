@extends('layouts.app')
@section('title','Activity Logs')@section('page-title','Activity Logs')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<x-module-card><x-slot:header><h3 class="font-semibold">Audit Trail</h3></x-slot:header>
<table class="data-table"><thead><tr><th>Action</th><th>Module</th><th>Barangay</th><th>Date</th></tr></thead><tbody>
@forelse($logs as $log)<tr><td>{{ $log->action ?? $log->event ?? '—' }}</td><td>{{ $log->module ?? '—' }}</td><td>{{ $log->barangay_id }}</td><td>{{ $log->created_at?->format('M d, Y H:i') }}</td></tr>@empty<tr><td colspan="4" class="text-center py-8 text-slate-400">No logs.</td></tr>@endforelse
</tbody></table>{{ $logs->links() }}</x-module-card>@endsection
