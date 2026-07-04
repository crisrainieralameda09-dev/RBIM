@extends('layouts.app')
@section('title', 'Summons')
@section('page-title', 'Summons & Reports')
@section('page-subtitle', 'Barangay justice and complaint management')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr>
            <th class="text-left px-6 py-3">Ref #</th><th class="text-left px-6 py-3">Type</th>
            <th class="text-left px-6 py-3">Complainant</th><th class="text-left px-6 py-3">Barangay</th>
            <th class="text-left px-6 py-3">Urgency</th><th class="text-left px-6 py-3">Status</th><th></th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($reports as $r)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-3 text-slate-500">{{ $r->reference_number }}</td>
                <td class="px-6 py-3 font-medium">{{ $r->report_type }}</td>
                <td class="px-6 py-3">{{ $r->complainant_name }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $r->barangay?->name }}</td>
                <td class="px-6 py-3"><span class="text-xs px-2 py-1 rounded-full bg-slate-100">{{ ucfirst($r->urgency) }}</span></td>
                <td class="px-6 py-3 text-xs">{{ ucfirst(str_replace('_',' ',$r->status)) }}</td>
                <td class="px-6 py-3 text-right"><a href="{{ route('admin.summons.show', $r) }}" class="text-brand-600">Manage</a></td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-6 py-12 text-center text-slate-400">No reports found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">{{ $reports->links() }}</div>
</div>
@endsection
