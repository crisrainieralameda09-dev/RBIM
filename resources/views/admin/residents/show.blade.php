@extends('layouts.app')
@section('title', 'Resident Records')
@section('page-title', $resident->name)
@section('page-subtitle', 'Complete record history across barangays')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-xl border p-5 shadow-sm text-sm">
        <p class="text-slate-500">Current Barangay</p>
        <p class="font-semibold text-lg">{{ $resident->barangay?->name ?? 'Unassigned' }}</p>
    </div>
    <div class="bg-white rounded-xl border p-5 shadow-sm text-sm">
        <p class="text-slate-500">Resident Code</p>
        <p class="font-semibold">{{ $resident->resident_code ?? 'N/A' }}</p>
    </div>
    <div class="bg-white rounded-xl border p-5 shadow-sm text-sm">
        <p class="text-slate-500">Contact</p>
        <p class="font-semibold">{{ $resident->email }}</p>
    </div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border shadow-sm">
        <div class="px-6 py-4 border-b font-semibold">All Documents ({{ $documents->count() }})</div>
        <div class="divide-y text-sm">@forelse($documents as $d)
            @php
                $form = $d->form_data ?? [];
                $purpose = $form['purpose_type'] ?? $d->purpose ?? '—';
                if (($form['purpose_type'] ?? '') === 'Other' && !empty($form['purpose_other'])) {
                    $purpose = $form['purpose_other'];
                }
            @endphp
            <a href="{{ route('admin.documents.show', $d) }}" class="block px-6 py-3 hover:bg-slate-50">
                <div class="flex justify-between gap-4">
                    <span class="font-medium text-slate-800">{{ \App\Support\DocumentTypeRegistry::cardLabel($d->document_type) }}</span>
                    <span class="text-slate-500 shrink-0">{{ ucfirst($d->status) }}</span>
                </div>
                <p class="text-xs text-slate-500 mt-1">{{ $purpose }} · {{ $d->request_date?->format('M d, Y') }}</p>
            </a>
        @empty<p class="p-6 text-slate-400">None</p>@endforelse</div>
    </div>
    <div class="bg-white rounded-xl border shadow-sm">
        <div class="px-6 py-4 border-b font-semibold">Transfer History</div>
        <div class="divide-y text-sm">@forelse($transfers as $t)
            <div class="px-6 py-3">{{ $t->fromBarangay?->name }} &rarr; {{ $t->toBarangay?->name }} <span class="text-slate-400">({{ $t->status }})</span></div>
        @empty<p class="p-6 text-slate-400">No transfers</p>@endforelse</div>
    </div>
</div>
@endsection
