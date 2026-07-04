@extends('layouts.app')
@section('title', 'Summons')
@section('page-title', 'My Summons & Reports')
@section('sidebar')@include('partials.sidebar-resident')@endsection
@section('header-actions')<a href="{{ route('resident.summons.create') }}" class="bg-brand-600 text-white text-sm px-4 py-2 rounded-lg">File Report</a>@endsection
@section('content')
<div class="bg-white rounded-xl border shadow-sm overflow-hidden text-sm">
    <table class="w-full"><thead class="bg-slate-50"><tr>
        <th class="px-6 py-3 text-left">Ref</th><th class="px-6 py-3 text-left">Type</th><th class="px-6 py-3 text-left">Status</th><th class="px-6 py-3 text-left">Date</th><th></th>
    </tr></thead><tbody class="divide-y">@forelse($reports as $r)
    <tr><td class="px-6 py-3">{{ $r->reference_number }}</td><td class="px-6 py-3">{{ $r->report_type }}</td>
    <td class="px-6 py-3">{{ ucfirst(str_replace('_',' ',$r->status)) }}</td><td class="px-6 py-3 text-slate-500">{{ $r->created_at->format('M d, Y') }}</td>
    <td class="px-6 py-3"><a href="{{ route('resident.summons.show', $r) }}" class="text-brand-600">View</a></td></tr>
    @empty<tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">No reports.</td></tr>@endforelse</tbody></table>
    <div class="px-6 py-4">{{ $reports->links() }}</div>
</div>
@endsection
