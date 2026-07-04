@extends('layouts.app')
@section('title','Officials')@section('page-title','Barangay Officials')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<x-module-card><x-slot:header><h3 class="font-semibold">Officials</h3></x-slot:header>
<form method="POST" action="{{ route('admin.officials.store') }}" class="grid md:grid-cols-3 gap-3 mb-6 p-4 bg-slate-50 rounded-lg">@csrf
<input name="name" placeholder="Name" class="form-input" required><input name="position" placeholder="Position" class="form-input" required>
<input name="committee" placeholder="Committee" class="form-input"><button class="btn-primary md:col-span-3">Add Official</button></form>
<table class="data-table"><thead><tr><th>Name</th><th>Position</th><th>Committee</th><th></th></tr></thead><tbody>
@forelse($officials as $o)<tr><td>{{ $o->name }}</td><td>{{ $o->position }}</td><td>{{ $o->committee }}</td>
<td><form method="POST" action="{{ route('admin.officials.destroy',$o) }}">@csrf @method('DELETE')<button class="text-red-600 text-sm">Remove</button></form></td></tr>@empty<tr><td colspan="4" class="text-center py-8 text-slate-400">No officials.</td></tr>@endforelse
</tbody></table>{{ $officials->links() }}</x-module-card>@endsection
