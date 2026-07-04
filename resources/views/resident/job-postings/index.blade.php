@extends('layouts.app')

@section('title', 'Job Opportunities')
@section('page-title', 'Job Opportunities')
@section('page-subtitle', 'Open positions in your barangay')

@section('sidebar')
    @include('partials.sidebar-resident')
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @forelse($jobs as $job)
    <article class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <div class="flex justify-between items-start gap-4 mb-2">
            <h3 class="font-semibold text-slate-800">{{ $job->title }}</h3>
            @if($job->deadline)
            <span class="text-xs text-slate-500 shrink-0">Deadline: {{ $job->deadline->format('M d, Y') }}</span>
            @endif
        </div>
        <p class="text-sm text-brand-600 mb-2">{{ $job->company ?? 'Barangay Posting' }} &middot; {{ ucfirst($job->job_type ?? 'full-time') }}</p>
        @if($job->salary_range)
        <p class="text-sm text-slate-600 mb-2">Salary: {{ $job->salary_range }}</p>
        @endif
        @if($job->location)
        <p class="text-xs text-slate-500 mb-3">{{ $job->location }}</p>
        @endif
        <div class="text-sm text-slate-600 whitespace-pre-line">{{ \Illuminate\Support\Str::limit($job->description, 300) }}</div>
        @if($job->requirements)
        <details class="mt-3 text-sm">
            <summary class="text-brand-600 cursor-pointer">Requirements</summary>
            <p class="mt-2 text-slate-600 whitespace-pre-line">{{ $job->requirements }}</p>
        </details>
        @endif
    </article>
    @empty
    <div class="md:col-span-2 bg-white rounded-xl border border-slate-200 p-12 text-center text-slate-400">No job postings available.</div>
    @endforelse
</div>
@if($jobs->hasPages())
<div class="mt-4">{{ $jobs->links() }}</div>
@endif
@endsection
