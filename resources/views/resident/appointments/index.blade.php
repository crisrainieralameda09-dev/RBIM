@extends('layouts.app')

@section('title', 'Appointments')
@section('page-title', 'My Appointments')
@section('page-subtitle', 'Book and track health appointments')

@section('sidebar')
    @include('partials.sidebar-resident')
@endsection

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h3 class="font-semibold text-slate-800 mb-4">Book Appointment</h3>
        @if($slots->isEmpty())
        <p class="text-sm text-slate-500">No available slots at the moment. Please check back later.</p>
        @else
        <form method="POST" action="{{ route('resident.appointments.store') }}" class="space-y-3 text-sm">
            @csrf
            <div>
                <label class="block text-slate-600 mb-1">Available Slot</label>
                <select name="slot_id" required class="w-full rounded-lg border-slate-300">
                    <option value="">Select a slot</option>
                    @foreach($slots as $slot)
                    <option value="{{ $slot->slot_id }}">
                        {{ $slot->slot_date->format('D, M d Y') }} {{ substr($slot->start_time, 0, 5) }}–{{ substr($slot->end_time, 0, 5) }}
                        | {{ $slot->healthworker?->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Appointment Type</label>
                <select name="appointment_type" required class="w-full rounded-lg border-slate-300">
                    <option value="check-up">Check-up</option>
                    <option value="vaccination">Vaccination</option>
                    <option value="follow-up">Follow-up</option>
                    <option value="consultation">Consultation</option>
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Contact Number</label>
                <input type="text" name="contact_number" value="{{ auth()->user()->phone_number }}" class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Email</label>
                <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Notes</label>
                <textarea name="notes" rows="2" class="w-full rounded-lg border-slate-300"></textarea>
            </div>
            <button type="submit" class="w-full bg-brand-600 text-white py-2 rounded-lg hover:bg-brand-700">Book Appointment</button>
        </form>
        @endif
    </div>

    <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 font-semibold text-slate-800">My Appointments</div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Reference</th>
                    <th class="text-left px-6 py-3 font-medium">Date</th>
                    <th class="text-left px-6 py-3 font-medium">Health Worker</th>
                    <th class="text-left px-6 py-3 font-medium">Type</th>
                    <th class="text-left px-6 py-3 font-medium">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($appointments as $appt)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 text-slate-500">{{ $appt->reference_number ?? '#'.$appt->appointment_id }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $appt->scheduled_date?->format('M d, Y') }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $appt->healthworker?->name }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ ucfirst($appt->appointment_type) }}</td>
                    <td class="px-6 py-3"><span class="px-2 py-1 rounded-full text-xs bg-slate-100">{{ ucfirst($appt->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">No appointments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($appointments->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $appointments->links() }}</div>
        @endif
    </div>
</div>
@endsection
