@extends('layouts.app')

@section('title', 'Pregnancy Validations')
@section('page-title', 'Pregnancy Validation Requests')
@section('page-subtitle', 'Approve or reject pregnancy status requests')

@section('sidebar')
    @include('partials.sidebar-healthworker')
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <p class="text-sm text-slate-500">{{ $label }}</p>
        <p class="text-2xl font-bold text-slate-800">{{ $stats[$key] }}</p>
    </div>
    @endforeach
</div>

<form method="GET" class="mb-4 flex gap-2 items-center text-sm">
    <label class="text-slate-600">Status</label>
    <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-300">
        <option value="">All</option>
        @foreach(['pending','approved','rejected'] as $s)
        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
</form>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-6 py-3 font-medium">Resident</th>
                <th class="text-left px-6 py-3 font-medium">LMP</th>
                <th class="text-left px-6 py-3 font-medium">Expected Due</th>
                <th class="text-left px-6 py-3 font-medium">Status</th>
                <th class="px-6 py-3 font-medium">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($validations as $pv)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-3 font-medium text-slate-800">{{ $pv->user?->name }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $pv->last_menstrual_period?->format('M d, Y') ?? '—' }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $pv->expected_due_date?->format('M d, Y') ?? '—' }}</td>
                <td class="px-6 py-3"><span class="px-2 py-1 rounded-full text-xs bg-slate-100">{{ ucfirst($pv->status) }}</span></td>
                <td class="px-6 py-3">
                    @if($pv->status === 'pending')
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('healthworker.pregnancy-validations.update', $pv) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="text-xs bg-emerald-600 text-white px-2 py-1 rounded">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('healthworker.pregnancy-validations.update', $pv) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="text-xs bg-red-600 text-white px-2 py-1 rounded">Reject</button>
                        </form>
                    </div>
                    @else
                    <span class="text-xs text-slate-400">—</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">No validation requests found.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($validations->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $validations->links() }}</div>
    @endif
</div>
@endsection
