@extends('layouts.app')
@section('title','Aid Distribution')@section('page-title','Aid Distribution')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<x-module-card><x-slot:header><h3 class="font-semibold">Aid Distribution</h3></x-slot:header>
<form method="POST" action="{{ route('admin.aid-distribution.store') }}" class="grid md:grid-cols-4 gap-3 mb-6 p-4 bg-slate-50 rounded-lg">@csrf
<input name="user_id" placeholder="Resident User ID" class="form-input" required><input name="aid_type" placeholder="Aid type" class="form-input" required>
<input name="quantity" placeholder="Quantity" class="form-input"><input name="date_distributed" type="date" class="form-input" required>
<button class="btn-primary md:col-span-4">Record Aid</button></form>
<table class="data-table"><thead><tr><th>Type</th><th>Resident</th><th>Date</th><th>Qty</th><th></th></tr></thead><tbody>
@forelse($records as $r)<tr><td>{{ $r->aid_type }}</td><td>{{ $r->resident?->name }}</td><td>{{ $r->date_distributed?->format('M d, Y') }}</td><td>{{ $r->quantity }}</td>
<td><form method="POST" action="{{ route('admin.aid-distribution.destroy',$r) }}">@csrf @method('DELETE')<button class="text-red-600 text-sm">Delete</button></form></td></tr>@empty<tr><td colspan="5" class="text-center py-8 text-slate-400">No records.</td></tr>@endforelse
</tbody></table>{{ $records->links() }}</x-module-card>@endsection
