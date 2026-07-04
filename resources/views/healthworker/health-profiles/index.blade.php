@extends('layouts.app')

@section('title', 'Health Profiles')
@section('page-title', 'Health Profiles')
@section('page-subtitle', 'Manage resident health records')

@section('sidebar')
    @include('partials.sidebar-healthworker')
@endsection

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
    <div class="xl:col-span-1 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h3 class="font-semibold text-slate-800 mb-4">Add / Update Health Profile</h3>
        <form method="POST" action="{{ route('healthworker.health-profiles.store') }}" class="space-y-3 text-sm">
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
            <div class="grid grid-cols-2 gap-2">
                <div><label class="block text-slate-600 mb-1">Blood Type</label><input type="text" name="blood_type" class="w-full rounded-lg border-slate-300"></div>
                <div><label class="block text-slate-600 mb-1">BP</label><input type="text" name="blood_pressure" class="w-full rounded-lg border-slate-300"></div>
                <div><label class="block text-slate-600 mb-1">Height</label><input type="text" name="height" class="w-full rounded-lg border-slate-300"></div>
                <div><label class="block text-slate-600 mb-1">Weight</label><input type="text" name="weight" class="w-full rounded-lg border-slate-300"></div>
            </div>
            <div><label class="block text-slate-600 mb-1">Allergies</label><textarea name="allergies" rows="2" class="w-full rounded-lg border-slate-300"></textarea></div>
            <div><label class="block text-slate-600 mb-1">Medications</label><textarea name="medications" rows="2" class="w-full rounded-lg border-slate-300"></textarea></div>
            <div><label class="block text-slate-600 mb-1">Chronic Diseases</label><textarea name="chronic_diseases" rows="2" class="w-full rounded-lg border-slate-300"></textarea></div>
            <div><label class="block text-slate-600 mb-1">Notes</label><textarea name="notes" rows="2" class="w-full rounded-lg border-slate-300"></textarea></div>
            <button type="submit" class="w-full bg-brand-600 text-white py-2 rounded-lg hover:bg-brand-700">Save Profile</button>
        </form>
    </div>

    <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Resident</th>
                    <th class="text-left px-6 py-3 font-medium">Blood Type</th>
                    <th class="text-left px-6 py-3 font-medium">Allergies</th>
                    <th class="text-left px-6 py-3 font-medium">Chronic Diseases</th>
                    <th class="px-6 py-3 font-medium">Edit</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($profiles as $profile)
                <tr class="hover:bg-slate-50 align-top">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $profile->user?->name }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $profile->blood_type ?? '—' }}</td>
                    <td class="px-6 py-3 text-slate-600 max-w-[140px] truncate">{{ $profile->allergies ?? '—' }}</td>
                    <td class="px-6 py-3 text-slate-600 max-w-[140px] truncate">{{ $profile->chronic_diseases ?? '—' }}</td>
                    <td class="px-6 py-3">
                        <details class="text-xs">
                            <summary class="text-brand-600 cursor-pointer">Edit</summary>
                            <form method="POST" action="{{ route('healthworker.health-profiles.update', $profile) }}" class="mt-2 space-y-2 p-3 bg-slate-50 rounded-lg">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="blood_type" value="{{ $profile->blood_type }}" placeholder="Blood type" class="w-full rounded border-slate-300">
                                <input type="text" name="blood_pressure" value="{{ $profile->blood_pressure }}" placeholder="BP" class="w-full rounded border-slate-300">
                                <textarea name="allergies" rows="2" class="w-full rounded border-slate-300">{{ $profile->allergies }}</textarea>
                                <textarea name="chronic_diseases" rows="2" class="w-full rounded border-slate-300">{{ $profile->chronic_diseases }}</textarea>
                                <button type="submit" class="bg-brand-600 text-white px-3 py-1 rounded">Update</button>
                            </form>
                        </details>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">No health profiles yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($profiles->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $profiles->links() }}</div>
        @endif
    </div>
</div>
@endsection
