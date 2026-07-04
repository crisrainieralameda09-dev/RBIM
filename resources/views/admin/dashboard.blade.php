@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Barangay: ' . ($user->barangay?->name ?? 'Assigned') . ' — resident e-service requests')

@section('sidebar')
    @include('partials.sidebar-admin')
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['label' => 'Pending Documents', 'value' => $stats['documents_pending']],
        ['label' => 'Job Seekers Pending', 'value' => $stats['job_seekers_pending']],
        ['label' => 'Active Summons', 'value' => $stats['summons_new']],
        ['label' => 'Pending Transfers', 'value' => $stats['transfers_pending']],
    ] as $stat)
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <p class="text-sm text-slate-500">{{ $stat['label'] }}</p>
        <p class="text-3xl font-bold text-slate-800 mt-1">{{ $stat['value'] }}</p>
    </div>
    @endforeach
</div>

<div class="bg-white rounded-xl border border-slate-200 p-6 mb-8 shadow-sm">
    <h3 class="font-semibold text-slate-800 mb-2">Your Barangay</h3>
    <p class="text-sm text-slate-600">You manage e-service requests from residents of <strong>{{ $user->barangay?->name }}</strong> — documents, job seekers (ATS), summons, and transfers.</p>
    <p class="text-sm text-slate-500 mt-2">{{ $stats['residents'] }} residents &middot; {{ $stats['job_seekers_total'] }} job seeker applications &middot; {{ $stats['summons_total'] }} summons</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-semibold text-slate-800">Recent Document Requests</h3>
            <a href="{{ route('admin.documents.index') }}" class="text-sm text-brand-600 hover:underline">View all</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recent_documents as $doc)
            <a href="{{ route('admin.documents.show', $doc) }}" class="block px-6 py-3 hover:bg-slate-50">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm font-medium text-slate-800">{{ $doc->document_type }}</p>
                        <p class="text-xs text-slate-500">{{ $doc->user?->name }} &middot; {{ $doc->barangay?->name }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full bg-{{ $doc->statusColor() }}-100 text-{{ $doc->statusColor() }}-700">{{ ucfirst($doc->status) }}</span>
                </div>
            </a>
            @empty
            <p class="px-6 py-8 text-sm text-slate-400 text-center">No document requests yet.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-semibold text-slate-800">Recent Summons Reports</h3>
            <a href="{{ route('admin.summons.index') }}" class="text-sm text-brand-600 hover:underline">View all</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recent_summons as $report)
            <a href="{{ route('admin.summons.show', $report) }}" class="block px-6 py-3 hover:bg-slate-50">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm font-medium text-slate-800">{{ $report->report_type }}</p>
                        <p class="text-xs text-slate-500">{{ $report->reference_number }} &middot; {{ $report->barangay?->name }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full bg-slate-100 text-slate-600">{{ ucfirst(str_replace('_', ' ', $report->status)) }}</span>
                </div>
            </a>
            @empty
            <p class="px-6 py-8 text-sm text-slate-400 text-center">No summons reports yet.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-semibold text-slate-800">Job Seeker (ATS)</h3>
            <a href="{{ route('admin.job-seekers.index') }}" class="text-sm text-brand-600 hover:underline">View all</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recent_job_seekers as $app)
            <a href="{{ route('admin.job-seekers.show', $app) }}" class="block px-6 py-3 hover:bg-slate-50">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm font-medium text-slate-800">{{ $app->first_name }} {{ $app->last_name }}</p>
                        <p class="text-xs text-slate-500">{{ $app->education_level }}</p>
                    </div>
                    <span class="text-xs font-semibold text-brand-600">{{ $app->ats_score }}%</span>
                </div>
            </a>
            @empty
            <p class="px-6 py-8 text-sm text-slate-400 text-center">No job seeker applications yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
