@extends('layouts.app')
@section('title','Reports')@section('page-title','Generate Reports')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<x-module-card><x-slot:header><h3 class="font-semibold">Export Reports (CSV)</h3></x-slot:header>
<form method="POST" action="{{ route('admin.reports.generate') }}" class="max-w-md space-y-4">@csrf
<label class="block text-sm font-medium text-slate-700">Report Type</label>
<select name="type" class="form-input"><option value="citizens">Citizens</option><option value="documents">Documents</option><option value="summons">Summons</option><option value="aid">Aid Distribution</option><option value="census">Census</option></select>
<button class="btn-primary">Download CSV</button></form></x-module-card>@endsection
