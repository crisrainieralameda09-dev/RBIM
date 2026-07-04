@extends('layouts.app')
@section('title', 'Transfers')
@section('page-title', 'Record Transfers')
@section('page-subtitle', 'Barangay residency transfer requests')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr>
            <th class="px-6 py-3 text-left">Resident</th><th class="px-6 py-3 text-left">From</th>
            <th class="px-6 py-3 text-left">To</th><th class="px-6 py-3 text-left">Status</th><th class="px-6 py-3 text-left">Date</th><th></th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($transfers as $t)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-3 font-medium">{{ $t->user?->name }}</td>
                <td class="px-6 py-3">{{ $t->fromBarangay?->name }}</td>
                <td class="px-6 py-3">{{ $t->toBarangay?->name }}</td>
                <td class="px-6 py-3"><span class="text-xs px-2 py-1 bg-slate-100 rounded-full">{{ ucfirst($t->status) }}</span></td>
                <td class="px-6 py-3 text-slate-500">{{ $t->created_at->format('M d, Y') }}</td>
                <td class="px-6 py-3 text-right"><a href="{{ route('admin.transfers.show', $t) }}" class="text-brand-600">Review</a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-12 text-center text-slate-400">No transfer requests.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">{{ $transfers->links() }}</div>
</div>
@endsection
