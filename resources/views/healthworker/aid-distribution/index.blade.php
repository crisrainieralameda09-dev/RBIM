@extends('layouts.app')

@section('title', 'Aid Distribution')
@section('page-title', 'Aid Distribution')
@section('page-subtitle', 'Record aid given to residents')

@section('sidebar')
    @include('partials.sidebar-healthworker')
@endsection

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h3 class="font-semibold text-slate-800 mb-4">Record Aid Distribution</h3>
        <form method="POST" action="{{ route('healthworker.aid-distribution.store') }}" class="space-y-3 text-sm">
            @csrf
            <div>
                <label class="block text-slate-600 mb-1">Resident</label>
                <select name="user_id" required class="w-full rounded-lg border-slate-300">
                    <option value="">Select resident</option>
                    @foreach($residents as $r)
                    <option value="{{ $r->user_id }}">{{ $r->last_name }}, {{ $r->first_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Aid Type</label>
                <input type="text" name="aid_type" required class="w-full rounded-lg border-slate-300" placeholder="e.g. Rice, Medicine">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Quantity</label>
                <input type="text" name="quantity" class="w-full rounded-lg border-slate-300" placeholder="e.g. 5 kg">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Date Distributed</label>
                <input type="date" name="date_distributed" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Notes</label>
                <textarea name="notes" rows="2" class="w-full rounded-lg border-slate-300"></textarea>
            </div>
            <button type="submit" class="w-full bg-brand-600 text-white py-2 rounded-lg hover:bg-brand-700">Record Distribution</button>
        </form>
    </div>

    <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Resident</th>
                    <th class="text-left px-6 py-3 font-medium">Aid Type</th>
                    <th class="text-left px-6 py-3 font-medium">Quantity</th>
                    <th class="text-left px-6 py-3 font-medium">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($records as $record)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $record->resident?->name }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $record->aid_type }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $record->quantity ?? '—' }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $record->date_distributed?->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-slate-400">No aid records yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($records->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $records->links() }}</div>
        @endif
    </div>
</div>
@endsection
