@extends('layouts.app')

@section('title', 'Settings')
@section('page-title', 'Settings')
@section('page-subtitle', 'Account security')

@section('sidebar')
    @include('partials.sidebar-resident')
@endsection

@section('content')
<div class="max-w-lg bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <h3 class="font-semibold text-slate-800 mb-4">Change Password</h3>
    <form method="POST" action="{{ route('resident.settings.update-password') }}" class="space-y-4 text-sm">
        @csrf
        @method('PATCH')
        <div>
            <label class="block text-slate-600 mb-1">Current Password</label>
            <input type="password" name="current_password" required class="w-full rounded-lg border-slate-300">
        </div>
        <div>
            <label class="block text-slate-600 mb-1">New Password</label>
            <input type="password" name="password" required class="w-full rounded-lg border-slate-300">
        </div>
        <div>
            <label class="block text-slate-600 mb-1">Confirm New Password</label>
            <input type="password" name="password_confirmation" required class="w-full rounded-lg border-slate-300">
        </div>
        <button type="submit" class="bg-brand-600 text-white px-6 py-2 rounded-lg hover:bg-brand-700">Update Password</button>
    </form>
</div>
@endsection
