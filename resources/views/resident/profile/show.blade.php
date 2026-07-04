@extends('layouts.app')

@section('title', 'My Profile')
@section('page-title', 'My Profile')
@section('page-subtitle', 'Update your personal and resident information')

@section('sidebar')
    @include('partials.sidebar-resident')
@endsection

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <form method="POST" action="{{ route('resident.profile.update') }}" class="space-y-4 text-sm">
        @csrf
        @method('PATCH')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div><label class="block text-slate-600 mb-1">First Name</label><input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required class="w-full rounded-lg border-slate-300"></div>
            <div><label class="block text-slate-600 mb-1">Middle Name</label><input type="text" name="middle_name" value="{{ old('middle_name', $user->middle_name) }}" class="w-full rounded-lg border-slate-300"></div>
            <div><label class="block text-slate-600 mb-1">Last Name</label><input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" required class="w-full rounded-lg border-slate-300"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div><label class="block text-slate-600 mb-1">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-lg border-slate-300"></div>
            <div><label class="block text-slate-600 mb-1">Phone</label><input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" class="w-full rounded-lg border-slate-300"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div><label class="block text-slate-600 mb-1">Date of Birth</label><input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}" class="w-full rounded-lg border-slate-300"></div>
            <div><label class="block text-slate-600 mb-1">Gender</label>
                <select name="gender" class="w-full rounded-lg border-slate-300">
                    <option value="">—</option>
                    @foreach(['Male','Female','Other'] as $g)
                    <option value="{{ $g }}" @selected(old('gender', $user->gender) === $g)>{{ $g }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <hr class="border-slate-100">
        <p class="font-medium text-slate-800">Resident Profile</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div><label class="block text-slate-600 mb-1">House Number</label><input type="text" name="house_number" value="{{ old('house_number', $user->residentProfile?->house_number) }}" class="w-full rounded-lg border-slate-300"></div>
            <div><label class="block text-slate-600 mb-1">Civil Status</label><input type="text" name="civil_status" value="{{ old('civil_status', $user->residentProfile?->civil_status) }}" class="w-full rounded-lg border-slate-300"></div>
        </div>
        <div><label class="block text-slate-600 mb-1">Address</label><textarea name="address" rows="2" class="w-full rounded-lg border-slate-300">{{ old('address', $user->residentProfile?->address) }}</textarea></div>
        <div class="pt-2">
            <p class="text-xs text-slate-500 mb-4">Barangay: {{ $user->barangay?->name }} &middot; Code: {{ $user->resident_code ?? '—' }}</p>
            <button type="submit" class="bg-brand-600 text-white px-6 py-2 rounded-lg hover:bg-brand-700">Save Profile</button>
        </div>
    </form>
</div>
@endsection
