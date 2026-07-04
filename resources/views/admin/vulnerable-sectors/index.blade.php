@extends('layouts.app')
@section('title','Vulnerable Sector')@section('page-title','Vulnerable Sector')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<x-module-card><x-slot:header><h3 class="font-semibold">Seniors, PWD & Pregnant Residents</h3></x-slot:header>
<table class="data-table"><thead><tr><th>Name</th><th>Barangay</th><th>Flags</th></tr></thead><tbody>
@forelse($residents as $r)<tr><td>{{ $r->name }}</td><td>{{ $r->barangay?->name }}</td><td>
@if($r->residentProfile?->is_senior)<span class="badge badge-pending">Senior</span>@endif
@if($r->residentProfile?->is_pwd)<span class="badge badge-approved">PWD</span>@endif
@if($r->residentProfile?->is_pregnant)<span class="badge badge-pending">Pregnant</span>@endif
</td></tr>@empty<tr><td colspan="3" class="text-center py-8 text-slate-400">No records.</td></tr>@endforelse
</tbody></table>{{ $residents->links() }}</x-module-card>@endsection
