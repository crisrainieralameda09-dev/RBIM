@extends('layouts.app')

@section('title', 'Health Worker Dashboard')
@section('page-title', 'Health Worker Dashboard')
@section('page-subtitle', 'Brgy. ' . ($user->barangay?->name ?? 'Assigned'))

@section('sidebar')
    @include('partials.sidebar-healthworker')
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4 mb-8">
    @foreach([
        ['Pending Appointments', $stats['appointments_pending']],
        ['Confirmed', $stats['appointments_confirmed']],
        ['Today', $stats['appointments_today']],
        ['Pregnancy Pending', $stats['pregnancy_pending']],
        ['Health Profiles', $stats['health_profiles']],
    ] as [$label, $value])
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <p class="text-sm text-slate-500">{{ $label }}</p>
        <p class="text-3xl font-bold text-slate-800 mt-1">{{ $value }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-semibold text-slate-800">Recent Appointments</h3>
            <a href="{{ route('healthworker.appointments.index') }}" class="text-sm text-brand-600 hover:underline">View all</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentAppointments as $appt)
            <div class="px-6 py-3 flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-slate-800">{{ $appt->user?->name }}</p>
                    <p class="text-xs text-slate-500">{{ $appt->scheduled_date?->format('M d, Y') }} &middot; {{ ucfirst($appt->appointment_type) }}</p>
                </div>
                <span class="text-xs px-2 py-1 rounded-full bg-slate-100 text-slate-600">{{ ucfirst($appt->status) }}</span>
            </div>
            @empty
            <p class="px-6 py-8 text-sm text-slate-400 text-center">No appointments yet.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-semibold text-slate-800">Pending Pregnancy Validations</h3>
            <a href="{{ route('healthworker.pregnancy-validations.index') }}" class="text-sm text-brand-600 hover:underline">Review</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($pendingPregnancy as $pv)
            <div class="px-6 py-3">
                <p class="text-sm font-medium text-slate-800">{{ $pv->user?->name }}</p>
                <p class="text-xs text-slate-500">{{ ucfirst($pv->request_type ?? 'validation') }} &middot; Due {{ $pv->expected_due_date?->format('M d, Y') ?? '—' }}</p>
            </div>
            @empty
            <p class="px-6 py-8 text-sm text-slate-400 text-center">No pending validations.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
