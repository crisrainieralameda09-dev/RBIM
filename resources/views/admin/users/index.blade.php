@extends('layouts.app')
@section('title','Users')@section('page-title','Manage Users')@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')<x-module-card><x-slot:header><h3 class="font-semibold">Staff Accounts</h3></x-slot:header>
<form method="POST" action="{{ route('admin.users.store') }}" class="grid md:grid-cols-3 gap-3 mb-6 p-4 bg-slate-50 rounded-lg">@csrf
<input name="first_name" placeholder="First name" class="form-input" required><input name="last_name" placeholder="Last name" class="form-input" required>
<input name="email" type="email" placeholder="Email" class="form-input" required><input name="username" placeholder="Username" class="form-input" required>
<input name="password" type="password" placeholder="Password" class="form-input" required>
<select name="role" class="form-input"><option value="barangay_admin">Barangay Admin</option><option value="healthworker">Health Worker</option></select>
<button class="btn-primary md:col-span-3">Create User</button></form>
<table class="data-table"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role?->name }}</td><td>{{ $u->status }}</td>
<td>@if($u->user_id !== auth()->id())<form method="POST" action="{{ route('admin.users.destroy',$u) }}">@csrf @method('DELETE')<button class="text-red-600 text-sm">Suspend</button></form>@endif</td></tr>@empty<tr><td colspan="5" class="text-center py-8 text-slate-400">No staff.</td></tr>@endforelse
</tbody></table>{{ $users->links() }}</x-module-card>@endsection
