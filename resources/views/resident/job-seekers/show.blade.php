@extends('layouts.app')
@section('title', 'Application Details')
@section('page-title', 'Job Seeker Application')
@section('page-subtitle', 'Application #'.$application->application_id)
@section('sidebar')@include('partials.sidebar-resident')@endsection
@section('content')
<div class="space-y-6 max-w-3xl">
    <div class="bg-white rounded-xl border p-6 shadow-sm">
        <dl class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div><dt class="text-slate-500">Status</dt><dd class="font-semibold text-lg">{{ ucfirst($application->status) }}</dd></div>
            <div><dt class="text-slate-500">Barangay</dt><dd>{{ $application->barangay?->name }}</dd></div>
        </dl>
        @include('partials.job-seeker-details', ['application' => $application])
        @if($application->remarks)
        <div class="mt-4 pt-4 border-t text-sm"><span class="text-slate-500">Official Remarks:</span> <span class="text-emerald-700">{{ $application->remarks }}</span></div>
        @endif
    </div>
    @include('partials.ats-breakdown', ['application' => $application])
</div>
@endsection
