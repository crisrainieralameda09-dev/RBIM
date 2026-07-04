@extends('layouts.app')
@section('title', 'Transfers')
@section('page-title', 'Barangay Transfer')
@section('page-subtitle', 'Your records remain visible after transfer')
@section('sidebar')@include('partials.sidebar-resident')@endsection
@section('header-actions')<a href="{{ route('resident.transfers.create') }}" class="bg-brand-600 text-white text-sm px-4 py-2 rounded-lg">Request Transfer</a>@endsection
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl border p-6 shadow-sm">
        <h3 class="font-semibold mb-3">Transfer Requests</h3>
        @forelse($transfers as $t)
        <div class="py-3 border-b text-sm">{{ $t->fromBarangay?->name }} &rarr; {{ $t->toBarangay?->name }} — <span class="text-slate-500">{{ ucfirst($t->status) }}</span></div>
        @empty<p class="text-slate-400">No transfer requests.</p>@endforelse
        {{ $transfers->links() }}
    </div>
    <div class="bg-blue-50 rounded-xl border border-blue-100 p-6 text-sm text-blue-900">
        <h3 class="font-semibold mb-2">Your Complete Records</h3>
        <p class="mb-3">All documents and reports filed in any barangay remain accessible here after transfer.</p>
        <p><strong>{{ $all_documents->count() }}</strong> documents &middot; <strong>{{ $all_summons->count() }}</strong> summons reports</p>
    </div>
</div>
<div class="bg-white rounded-xl border shadow-sm">
    <div class="px-6 py-4 border-b font-semibold">All Documents (Cross-Barangay)</div>
    @forelse($all_documents as $d)
    <div class="px-6 py-3 border-b text-sm flex justify-between"><span>{{ $d->document_type }}</span><span class="text-slate-500">Brgy. {{ $d->barangay?->name }} — {{ ucfirst($d->status) }}</span></div>
    @empty<p class="p-6 text-slate-400">None</p>@endforelse
</div>
@endsection
