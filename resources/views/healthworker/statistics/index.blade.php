@extends('layouts.app')

@section('title', 'Statistics')
@section('page-title', 'Statistics')
@section('page-subtitle', 'Charts and activity trends')

@section('sidebar')
    @include('partials.sidebar-healthworker')
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    @foreach($summary as $label => $value)
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <p class="text-sm text-slate-500">{{ ucwords(str_replace('_', ' ', $label)) }}</p>
        <p class="text-3xl font-bold text-slate-800 mt-1">{{ $value }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    @foreach($appointmentStats as $status => $count)
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm text-center">
        <p class="text-xs text-slate-500 uppercase">{{ str_replace('_', ' ', $status) }}</p>
        <p class="text-2xl font-bold text-brand-600">{{ $count }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h3 class="font-semibold text-slate-800 mb-4">Monthly Appointments</h3>
        <div class="space-y-2">
            @php $maxAppt = max(1, collect($monthlyAppointments)->max('count')); @endphp
            @foreach($monthlyAppointments as $row)
            <div class="flex items-center gap-3 text-sm">
                <span class="w-16 text-slate-500 shrink-0">{{ $row['label'] }}</span>
                <div class="flex-1 bg-slate-100 rounded-full h-3 overflow-hidden">
                    <div class="bg-brand-600 h-full rounded-full" style="width: {{ ($row['count'] / $maxAppt) * 100 }}%"></div>
                </div>
                <span class="w-8 text-right font-medium text-slate-700">{{ $row['count'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h3 class="font-semibold text-slate-800 mb-4">Monthly Aid Distribution</h3>
        <div class="space-y-2">
            @php $maxAid = max(1, collect($monthlyAid)->max('count')); @endphp
            @foreach($monthlyAid as $row)
            <div class="flex items-center gap-3 text-sm">
                <span class="w-16 text-slate-500 shrink-0">{{ $row['label'] }}</span>
                <div class="flex-1 bg-slate-100 rounded-full h-3 overflow-hidden">
                    <div class="bg-emerald-600 h-full rounded-full" style="width: {{ ($row['count'] / $maxAid) * 100 }}%"></div>
                </div>
                <span class="w-8 text-right font-medium text-slate-700">{{ $row['count'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
