@extends('layouts.app')
@section('title', 'Citizen Profile')
@section('page-title', $citizen->name)
@section('sidebar') @include('partials.sidebar-admin') @endsection
@section('content')
<div class="grid lg:grid-cols-2 gap-6">
    <x-module-card><x-slot:header><h3 class="font-semibold">Profile</h3></x-slot:header>
        <dl class="space-y-2 text-sm"><dt class="text-slate-500">Email</dt><dd>{{ $citizen->email ?? '—' }}</dd>
        <dt class="text-slate-500">Phone</dt><dd>{{ $citizen->phone_number ?? '—' }}</dd>
        <dt class="text-slate-500">Barangay</dt><dd>{{ $citizen->barangay?->name }}</dd>
        <dt class="text-slate-500">Address</dt><dd>{{ $citizen->residentProfile?->address ?? '—' }}</dd></dl>
    </x-module-card>
    <x-module-card><x-slot:header><h3 class="font-semibold">Document Requests</h3></x-slot:header>
        <ul class="text-sm space-y-2">@forelse($citizen->documentRequests as $d)<li>{{ $d->document_type }} — {{ ucfirst($d->status) }}</li>@empty<li class="text-slate-400">None</li>@endforelse</ul>
    </x-module-card>
</div>
@endsection
