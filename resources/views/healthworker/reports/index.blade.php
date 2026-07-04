@extends('layouts.app')

@section('title', 'My Reports')
@section('page-title', 'My Reports')
@section('page-subtitle', 'Summary of your health worker activity')

@section('sidebar')
    @include('partials.sidebar-healthworker')
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4 mb-8">
    @foreach([
        ['Total Appointments', $stats['appointments_total']],
        ['Completed', $stats['appointments_completed']],
        ['Aid Distributed', $stats['aid_distributed']],
        ['Health Profiles', $stats['health_profiles']],
        ['Pregnancy Validated', $stats['pregnancy_validated']],
    ] as [$label, $value])
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <p class="text-sm text-slate-500">{{ $label }}</p>
        <p class="text-3xl font-bold text-slate-800 mt-1">{{ $value }}</p>
    </div>
    @endforeach
</div>

<div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <h3 class="font-semibold text-slate-800 mb-2">Activity Summary</h3>
    <p class="text-sm text-slate-600">This page summarizes your appointments, aid distributions, and health records managed in your barangay. Use the Statistics page for monthly trends.</p>
    <a href="{{ route('healthworker.statistics.index') }}" class="inline-block mt-4 text-sm text-brand-600 hover:underline">View Statistics &rarr;</a>
</div>
@endsection
