@extends('layouts.app')
@section('title', 'Report Details')
@section('page-title', $report->report_type)
@section('page-subtitle', $report->reference_number)
@section('sidebar')@include('partials.sidebar-resident')@endsection
@section('content')
<div class="max-w-2xl bg-white rounded-xl border p-6 shadow-sm text-sm space-y-3">
    <p><span class="text-slate-500">Status:</span> <strong>{{ ucfirst(str_replace('_',' ',$report->status)) }}</strong></p>
    <p><span class="text-slate-500">Barangay:</span> {{ $report->barangay?->name }}</p>
    <p><span class="text-slate-500">Description:</span> {{ $report->description }}</p>
    @if($report->case_notes)<p><span class="text-slate-500">Case Notes:</span> {{ $report->case_notes }}</p>@endif
</div>
@endsection
