@extends('layouts.app')
@section('title','Settings')@section('page-title','System Settings')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<div class="grid lg:grid-cols-2 gap-6"><x-module-card><x-slot:header><h3 class="font-semibold">Barangay Settings</h3></x-slot:header>
<form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-3">@csrf @method('PATCH')
<input name="barangay_name" value="{{ $settings['barangay_name'] }}" class="form-input" placeholder="Barangay name">
<input name="contact_email" value="{{ $settings['contact_email'] }}" class="form-input" placeholder="Contact email">
<input name="contact_phone" value="{{ $settings['contact_phone'] }}" class="form-input" placeholder="Contact phone">
<input name="office_hours" value="{{ $settings['office_hours'] }}" class="form-input" placeholder="Office hours">
<button class="btn-primary">Save Settings</button></form></x-module-card>
<x-module-card><x-slot:header><h3 class="font-semibold">Change Password</h3></x-slot:header>
<form method="POST" action="{{ route('admin.settings.update-password') }}" class="space-y-3">@csrf @method('PATCH')
<input type="password" name="current_password" class="form-input" placeholder="Current password" required>
<input type="password" name="password" class="form-input" placeholder="New password" required>
<input type="password" name="password_confirmation" class="form-input" placeholder="Confirm password" required>
<button class="btn-primary">Update Password</button></form></x-module-card></div>@endsection
