@extends('layouts.app')

@section('title', 'Family Members')
@section('page-title', 'Family Members')
@section('page-subtitle', 'Manage your household members')

@section('sidebar')
    @include('partials.sidebar-resident')
@endsection

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h3 class="font-semibold text-slate-800 mb-4">Add Family Member</h3>
        <form method="POST" action="{{ route('resident.household.store') }}" class="space-y-3 text-sm">
            @csrf
            <div class="grid grid-cols-2 gap-2">
                <div><label class="block text-slate-600 mb-1">First Name</label><input type="text" name="first_name" required class="w-full rounded-lg border-slate-300"></div>
                <div><label class="block text-slate-600 mb-1">Last Name</label><input type="text" name="last_name" required class="w-full rounded-lg border-slate-300"></div>
            </div>
            <div><label class="block text-slate-600 mb-1">Relationship</label><input type="text" name="relationship" required placeholder="e.g. Spouse, Child" class="w-full rounded-lg border-slate-300"></div>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="block text-slate-600 mb-1">Birthdate</label><input type="date" name="birthdate" class="w-full rounded-lg border-slate-300"></div>
                <div><label class="block text-slate-600 mb-1">Gender</label>
                    <select name="gender" class="w-full rounded-lg border-slate-300"><option value="">—</option><option>Male</option><option>Female</option></select>
                </div>
            </div>
            <div><label class="block text-slate-600 mb-1">Contact</label><input type="text" name="contact_number" class="w-full rounded-lg border-slate-300"></div>
            <div class="flex flex-wrap gap-3 text-xs">
                <label class="flex items-center gap-1"><input type="checkbox" name="is_senior" value="1"> Senior</label>
                <label class="flex items-center gap-1"><input type="checkbox" name="is_pwd" value="1"> PWD</label>
                <label class="flex items-center gap-1"><input type="checkbox" name="is_pregnant" value="1"> Pregnant</label>
            </div>
            <button type="submit" class="w-full bg-brand-600 text-white py-2 rounded-lg hover:bg-brand-700">Add Member</button>
        </form>
    </div>

    <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Name</th>
                    <th class="text-left px-6 py-3 font-medium">Relationship</th>
                    <th class="text-left px-6 py-3 font-medium">Birthdate</th>
                    <th class="text-left px-6 py-3 font-medium">Tags</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($members as $member)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium text-slate-800">{{ $member->name }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $member->relationship }}</td>
                    <td class="px-6 py-3 text-slate-600">{{ $member->birthdate?->format('M d, Y') ?? '—' }}</td>
                    <td class="px-6 py-3">
                        <div class="flex flex-wrap gap-1">
                            @if($member->is_senior)<span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Senior</span>@endif
                            @if($member->is_pwd)<span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 text-blue-800">PWD</span>@endif
                            @if($member->is_pregnant)<span class="text-xs px-2 py-0.5 rounded-full bg-pink-100 text-pink-800">Pregnant</span>@endif
                        </div>
                    </td>
                    <td class="px-6 py-3 text-right">
                        <form method="POST" action="{{ route('resident.household.destroy', $member) }}" onsubmit="return confirm('Remove this family member?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Remove</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">No family members added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
