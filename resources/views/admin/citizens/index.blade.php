@extends('layouts.app')
@section('title', 'Citizen Records')
@section('page-title', 'Citizen Records')
@section('sidebar') @include('partials.sidebar-admin') @endsection
@section('content')
<x-module-card>
    <x-slot:header>
        <h3 class="font-semibold text-slate-800">All Citizens</h3>
        <form method="GET" class="flex gap-2"><input type="search" name="q" value="{{ request('q') }}" placeholder="Search..." class="form-input w-48"><button class="btn-primary">Search</button></form>
    </x-slot:header>
    <form method="POST" action="{{ route('admin.citizens.store') }}" class="grid md:grid-cols-3 gap-3 mb-6 p-4 bg-slate-50 rounded-lg">@csrf
        <input name="first_name" placeholder="First name" class="form-input" required>
        <input name="last_name" placeholder="Last name" class="form-input" required>
        <input name="email" type="email" placeholder="Email" class="form-input">
        <input name="phone_number" placeholder="Phone" class="form-input">
        <input name="address" placeholder="Address" class="form-input">
        <button class="btn-primary md:col-span-3">Add Citizen</button>
    </form>
    <table class="data-table"><thead><tr><th>Name</th><th>Email</th><th>Barangay</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse($citizens as $c)
    <tr><td>{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->barangay?->name }}</td><td>{{ ucfirst($c->status) }}</td>
    <td><a href="{{ route('admin.citizens.show', $c) }}" class="text-brand-600 text-sm">View</a></td></tr>
    @empty<tr><td colspan="5" class="text-center text-slate-400 py-8">No citizens found.</td></tr>@endforelse
    </tbody></table>
    <div class="mt-4">{{ $citizens->links() }}</div>
</x-module-card>
@endsection
