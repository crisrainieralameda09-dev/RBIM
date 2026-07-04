@extends('layouts.app')
@section('title', 'Request Transfer')
@section('page-title', 'Request Barangay Transfer')
@section('sidebar')@include('partials.sidebar-resident')@endsection
@section('content')
<form method="POST" action="{{ route('resident.transfers.store') }}" class="max-w-lg bg-white rounded-xl border p-6 shadow-sm space-y-4 text-sm">
    @csrf
    <input type="hidden" name="from_barangay" value="{{ auth()->user()->barangay_id }}">
    <div class="bg-slate-50 rounded-lg p-4">
        <p class="text-slate-500">Current Barangay</p>
        <p class="font-semibold">{{ auth()->user()->barangay?->name }}</p>
    </div>
    <div>
        <label class="font-medium">Transfer To</label>
        <select name="to_barangay_id" required class="w-full mt-1 rounded-lg border-slate-300">
            <option value="">Select barangay...</option>
            @foreach($barangays as $b)
            @if($b->barangay_id !== auth()->user()->barangay_id)
            <option value="{{ $b->barangay_id }}">{{ $b->name }}</option>
            @endif
            @endforeach
        </select>
    </div>
    <div><label class="font-medium">Reason</label><textarea name="reason" rows="4" required class="w-full mt-1 rounded-lg border-slate-300"></textarea></div>
    <button class="bg-brand-600 text-white px-6 py-2.5 rounded-lg font-medium">Submit Transfer Request</button>
</form>
@endsection
