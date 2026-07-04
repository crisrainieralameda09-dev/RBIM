@extends('layouts.app')
@section('title','Census')@section('page-title','Census Data')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<x-module-card><x-slot:header><h3 class="font-semibold">Census Records</h3></x-slot:header>
<form method="POST" action="{{ route('admin.census.store') }}" class="grid md:grid-cols-4 gap-3 mb-6 p-4 bg-slate-50 rounded-lg">@csrf
<input name="house_number" placeholder="House #" class="form-input"><input name="occupation" placeholder="Occupation" class="form-input">
<input name="education_level" placeholder="Education" class="form-input"><input name="monthly_income" type="number" step="0.01" placeholder="Income" class="form-input">
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_4ps" value="1"> 4PS</label>
<button class="btn-primary md:col-span-4">Add Record</button></form>
<table class="data-table"><thead><tr><th>House</th><th>Occupation</th><th>Education</th><th>Income</th></tr></thead><tbody>
@forelse($records as $rec)<tr><td>{{ $rec->house_number }}</td><td>{{ $rec->occupation }}</td><td>{{ $rec->education_level }}</td><td>{{ $rec->monthly_income }}</td></tr>@empty<tr><td colspan="4" class="text-center py-8 text-slate-400">No census data.</td></tr>@endforelse
</tbody></table>{{ $records->links() }}</x-module-card>@endsection
