@extends('layouts.app')
@section('title','PWD Verification')@section('page-title','PWD Verification')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<x-module-card><x-slot:header><h3 class="font-semibold">PWD Requests</h3></x-slot:header>
<table class="data-table"><thead><tr><th>Resident</th><th>Disability</th><th>Status</th><th>Action</th></tr></thead><tbody>
@forelse($requests as $req)<tr><td>{{ $req->user?->name }}</td><td>{{ $req->disability_type }}</td><td><span class="badge badge-pending">{{ $req->status }}</span></td>
<td>@if($req->status==='pending')<form method="POST" action="{{ route('admin.pwd-verification.update',$req) }}" class="inline">@csrf @method('PATCH')
<select name="status" class="form-input w-auto inline"><option value="approved">Approve</option><option value="rejected">Reject</option></select>
<button class="btn-primary ml-1">Save</button></form>@endif</td></tr>@empty<tr><td colspan="4" class="text-center py-8 text-slate-400">No requests.</td></tr>@endforelse
</tbody></table>{{ $requests->links() }}</x-module-card>@endsection
