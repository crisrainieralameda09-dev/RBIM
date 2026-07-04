@extends('layouts.app')

@section('title', 'PWD Verification')
@section('page-title', 'PWD Verification Request')
@section('page-subtitle', 'Submit PWD verification for yourself or a family member')

@section('sidebar')
    @include('partials.sidebar-resident')
@endsection

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h3 class="font-semibold text-slate-800 mb-4">New Request</h3>
        <form method="POST" action="{{ route('resident.pwd-requests.store') }}" class="space-y-3 text-sm">
            @csrf
            <div>
                <label class="block text-slate-600 mb-1">For (optional family member)</label>
                <select name="household_member_id" class="w-full rounded-lg border-slate-300">
                    <option value="">Myself</option>
                    @foreach($members as $m)
                    <option value="{{ $m->member_id }}">{{ $m->name }} ({{ $m->relationship }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1">PWD ID Number</label>
                <input type="text" name="pwd_id_number" class="w-full rounded-lg border-slate-300" placeholder="If available">
            </div>
            <div>
                <label class="block text-slate-600 mb-1">Disability Type</label>
                <input type="text" name="disability_type" required class="w-full rounded-lg border-slate-300" placeholder="e.g. Visual, Physical">
            </div>
            <button type="submit" class="w-full bg-brand-600 text-white py-2 rounded-lg hover:bg-brand-700">Submit Request</button>
        </form>
    </div>

    <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Disability Type</th>
                    <th class="text-left px-6 py-3 font-medium">PWD ID</th>
                    <th class="text-left px-6 py-3 font-medium">Status</th>
                    <th class="text-left px-6 py-3 font-medium">Submitted</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($requests as $req)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $req->disability_type }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $req->pwd_id_number ?? '—' }}</td>
                    <td class="px-6 py-3"><span class="px-2 py-1 rounded-full text-xs bg-slate-100">{{ ucfirst($req->status) }}</span></td>
                    <td class="px-6 py-3 text-slate-500">{{ $req->created_at?->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-slate-400">No PWD requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($requests->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $requests->links() }}</div>
        @endif
    </div>
</div>
@endsection
