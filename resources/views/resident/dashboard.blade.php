@extends('layouts.app')
@section('title', 'My Dashboard')
@section('page-title', 'Welcome, {{ $user->first_name }}')
@section('page-subtitle', 'Brgy. {{ $user->barangay?->name ?? "Bago City" }}')
@section('sidebar')@include('partials.sidebar-resident')@endsection
@section('header-actions')
    <a href="{{ route('resident.documents.index') }}" class="bg-brand-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-brand-700">Request Document</a>
@endsection
@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    @foreach([['Documents',$stats['documents']],['Job Seeker',$stats['job_seekers']],['Summons',$stats['summons']],['Transfers',$stats['transfers']]] as [$l,$v])
    <div class="bg-white rounded-xl border p-5 shadow-sm"><p class="text-sm text-slate-500">{{ $l }}</p><p class="text-3xl font-bold text-slate-800">{{ $v }}</p></div>
    @endforeach
</div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border shadow-sm">
        <div class="px-6 py-4 border-b font-semibold">Recent Documents</div>
        @forelse($recent_documents as $d)
        <a href="{{ route('resident.documents.show', $d) }}" class="block px-6 py-3 border-b text-sm hover:bg-slate-50 flex justify-between">
            <span>{{ $d->document_type }}</span><span class="text-slate-500">{{ ucfirst($d->status) }}</span>
        </a>
        @empty<p class="p-6 text-slate-400 text-sm">No requests yet.</p>@endforelse
    </div>
    <div class="bg-white rounded-xl border shadow-sm">
        <div class="px-6 py-4 border-b font-semibold flex justify-between">
            <span>Job Seeker (ATS)</span>
            <a href="{{ route('resident.job-seekers.create') }}" class="text-xs text-brand-600">Apply</a>
        </div>
        @forelse($recent_job_seekers as $j)
        <a href="{{ route('resident.job-seekers.show', $j) }}" class="block px-6 py-3 border-b text-sm hover:bg-slate-50 flex justify-between">
            <span>{{ $j->education_level }}</span><span class="text-brand-600 font-medium">{{ $j->ats_score }}%</span>
        </a>
        @empty<p class="p-6 text-slate-400 text-sm">No applications yet.</p>@endforelse
    </div>
    <div class="bg-white rounded-xl border shadow-sm lg:col-span-2">
        <div class="px-6 py-4 border-b font-semibold">Transfer History</div>
        @forelse($transfer_history as $t)
        <div class="px-6 py-3 border-b text-sm">{{ $t->fromBarangay?->name }} &rarr; {{ $t->toBarangay?->name }} ({{ $t->status }})</div>
        @empty<p class="p-6 text-slate-400 text-sm">No transfers.</p>@endforelse
    </div>
</div>
@endsection
