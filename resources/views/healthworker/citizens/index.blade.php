@extends('layouts.app')

@section('title', 'Citizens')
@section('page-title', 'Citizen Records')
@section('page-subtitle', 'Residents in your barangay')

@section('sidebar')
    @include('partials.sidebar-healthworker')
@endsection

@section('content')
<form method="GET" class="mb-4">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search by name, email, or resident code..." class="w-full max-w-md rounded-lg border-slate-300 text-sm">
</form>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-6 py-3 font-medium">Name</th>
                <th class="text-left px-6 py-3 font-medium">Contact</th>
                <th class="text-left px-6 py-3 font-medium">Barangay</th>
                <th class="text-left px-6 py-3 font-medium">Health Profile</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($citizens as $citizen)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-3">
                    <p class="font-medium text-slate-800">{{ $citizen->name }}</p>
                    <p class="text-xs text-slate-500">{{ $citizen->resident_code ?? '—' }}</p>
                </td>
                <td class="px-6 py-3 text-slate-600">{{ $citizen->phone_number ?? $citizen->email ?? '—' }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $citizen->barangay?->name }}</td>
                <td class="px-6 py-3">
                    @if($citizen->healthProfile)
                    <span class="text-xs text-emerald-600">On file</span>
                    @else
                    <span class="text-xs text-slate-400">None</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-6 py-12 text-center text-slate-400">No citizens found.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($citizens->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $citizens->links() }}</div>
    @endif
</div>
@endsection
