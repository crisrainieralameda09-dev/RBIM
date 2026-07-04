@extends('layouts.app')
@section('title','Appointments')@section('page-title','Appointments')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<div class="grid lg:grid-cols-2 gap-6"><x-module-card><x-slot:header><h3 class="font-semibold">Bookings</h3></x-slot:header>
<table class="data-table"><thead><tr><th>Resident</th><th>Date</th><th>Status</th><th>Action</th></tr></thead><tbody>
@forelse($appointments as $a)<tr><td>{{ $a->user?->name }}</td><td>{{ $a->scheduled_date?->format('M d, Y') }}</td><td>{{ $a->status }}</td>
<td><form method="POST" action="{{ route('admin.appointments.update',$a) }}">@csrf @method('PATCH')<select name="status" class="form-input w-auto inline"><option value="confirmed">Confirmed</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select><button class="btn-primary ml-1">Update</button></form></td></tr>@empty<tr><td colspan="4" class="text-center py-8 text-slate-400">None.</td></tr>@endforelse
</tbody></table>{{ $appointments->links() }}</x-module-card>
<x-module-card><x-slot:header><h3 class="font-semibold">Create Slot</h3></x-slot:header>
<form method="POST" action="{{ route('admin.appointments.slots.store') }}" class="space-y-3">@csrf
<input name="healthworker_id" placeholder="Health Worker User ID" class="form-input" required>
<input name="slot_date" type="date" class="form-input" required><input name="start_time" type="time" class="form-input" required>
<input name="end_time" type="time" class="form-input" required><button class="btn-primary">Add Slot</button></form>
<h4 class="font-medium mt-6 mb-2">Upcoming Slots</h4><ul class="text-sm space-y-1">@forelse($slots as $s)<li>{{ $s->slot_date?->format('M d') }} {{ $s->start_time }} - {{ $s->healthworker?->name }}</li>@empty<li class="text-slate-400">No slots.</li>@endforelse</ul></x-module-card></div>@endsection
