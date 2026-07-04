@extends('layouts.app')
@section('title','Job Postings')@section('page-title','Job Postings (FTJS)')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<x-module-card><x-slot:header><h3 class="font-semibold">Job Opportunities</h3></x-slot:header>
<form method="POST" action="{{ route('admin.job-postings.store') }}" class="grid md:grid-cols-2 gap-3 mb-6 p-4 bg-slate-50 rounded-lg">@csrf
<input name="title" placeholder="Job title" class="form-input" required><input name="company" placeholder="Company" class="form-input">
<input name="location" placeholder="Location" class="form-input"><input name="salary_range" placeholder="Salary range" class="form-input">
<textarea name="description" placeholder="Description" class="form-input md:col-span-2" rows="2"></textarea>
<button class="btn-primary md:col-span-2">Post Job</button></form>
<table class="data-table"><thead><tr><th>Title</th><th>Company</th><th>Location</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($jobs as $j)<tr><td>{{ $j->title }}</td><td>{{ $j->company }}</td><td>{{ $j->location }}</td><td>{{ $j->status }}</td>
<td><form method="POST" action="{{ route('admin.job-postings.destroy',$j) }}">@csrf @method('DELETE')<button class="text-red-600 text-sm">Remove</button></form></td></tr>@empty<tr><td colspan="5" class="text-center py-8 text-slate-400">No jobs.</td></tr>@endforelse
</tbody></table>{{ $jobs->links() }}</x-module-card>@endsection
