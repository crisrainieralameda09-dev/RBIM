@extends('layouts.app')

@section('title', 'Vulnerable Sectors')
@section('page-title', 'Vulnerable Sectors')
@section('page-subtitle', 'Seniors, PWD, and pregnant residents')

@section('sidebar')
    @include('partials.sidebar-healthworker')
@endsection

@section('content')
<form method="GET" class="mb-4 flex gap-2 items-center text-sm">
    <label class="text-slate-600">Sector</label>
    <select name="sector" onchange="this.form.submit()" class="rounded-lg border-slate-300">
        <option value="">All vulnerable</option>
        <option value="senior" @selected(request('sector') === 'senior')>Senior Citizens</option>
        <option value="pwd" @selected(request('sector') === 'pwd')>PWD</option>
        <option value="pregnant" @selected(request('sector') === 'pregnant')>Pregnant</option>
    </select>
</form>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-6 py-3 font-medium">Name</th>
                <th class="text-left px-6 py-3 font-medium">Contact</th>
                <th class="text-left px-6 py-3 font-medium">Sector Tags</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($residents as $resident)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-3 font-medium text-slate-800">{{ $resident->name }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $resident->phone_number ?? '—' }}</td>
                <td class="px-6 py-3">
                    <div class="flex flex-wrap gap-1">
                        @if($resident->residentProfile?->is_senior)<span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Senior</span>@endif
                        @if($resident->residentProfile?->is_pwd)<span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 text-blue-800">PWD</span>@endif
                        @if($resident->residentProfile?->is_pregnant)<span class="text-xs px-2 py-0.5 rounded-full bg-pink-100 text-pink-800">Pregnant</span>@endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="px-6 py-12 text-center text-slate-400">No vulnerable residents found.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($residents->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $residents->links() }}</div>
    @endif
</div>
@endsection
