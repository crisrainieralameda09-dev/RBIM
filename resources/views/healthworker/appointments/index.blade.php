@extends('layouts.app')

@section('title', 'Appointments')
@section('page-title', 'Appointments')
@section('page-subtitle', 'Manage your scheduled appointments')

@section('sidebar')
    @include('partials.sidebar-healthworker')
@endsection

@section('content')
<form method="GET" class="mb-4 flex gap-2 items-center text-sm">
    <label class="text-slate-600">Status</label>
    <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm">
        <option value="">All</option>
        @foreach(['pending','confirmed','completed','cancelled','no_show'] as $s)
        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
        @endforeach
    </select>
</form>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-6 py-3 font-medium">Reference</th>
                <th class="text-left px-6 py-3 font-medium">Resident</th>
                <th class="text-left px-6 py-3 font-medium">Date</th>
                <th class="text-left px-6 py-3 font-medium">Type</th>
                <th class="text-left px-6 py-3 font-medium">Status</th>
                <th class="px-6 py-3 font-medium">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($appointments as $appt)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-3 text-slate-500">{{ $appt->reference_number ?? '#'.$appt->appointment_id }}</td>
                <td class="px-6 py-3 font-medium text-slate-800">{{ $appt->user?->name }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $appt->scheduled_date?->format('M d, Y') }} {{ $appt->scheduled_time ? substr($appt->scheduled_time, 0, 5) : '' }}</td>
                <td class="px-6 py-3 text-slate-600">{{ ucfirst($appt->appointment_type) }}</td>
                <td class="px-6 py-3"><span class="px-2 py-1 rounded-full text-xs bg-slate-100">{{ ucfirst($appt->status) }}</span></td>
                <td class="px-6 py-3">
                    <form method="POST" action="{{ route('healthworker.appointments.update-status', $appt) }}" class="flex gap-2 items-center">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="rounded border-slate-300 text-xs">
                            @foreach(['pending','confirmed','completed','cancelled','no_show'] as $s)
                            <option value="{{ $s }}" @selected($appt->status === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="text-xs bg-brand-600 text-white px-2 py-1 rounded hover:bg-brand-700">Update</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-12 text-center text-slate-400">No appointments found.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($appointments->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $appointments->links() }}</div>
    @endif
</div>
@endsection
