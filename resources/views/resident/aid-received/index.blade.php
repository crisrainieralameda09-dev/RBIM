@extends('layouts.app')

@section('title', 'Aid Received')
@section('page-title', 'Aid Received')
@section('page-subtitle', 'Your barangay aid distribution history')

@section('sidebar')
    @include('partials.sidebar-resident')
@endsection

@section('content')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-6 py-3 font-medium">Aid Type</th>
                <th class="text-left px-6 py-3 font-medium">Quantity</th>
                <th class="text-left px-6 py-3 font-medium">Date</th>
                <th class="text-left px-6 py-3 font-medium">Distributed By</th>
                <th class="text-left px-6 py-3 font-medium">Notes</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($records as $record)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-3 font-medium text-slate-800">{{ $record->aid_type }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $record->quantity ?? '—' }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $record->date_distributed?->format('M d, Y') }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $record->distributor?->name ?? '—' }}</td>
                <td class="px-6 py-3 text-slate-500">{{ $record->notes ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">No aid records found.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($records->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $records->links() }}</div>
    @endif
</div>
@endsection
