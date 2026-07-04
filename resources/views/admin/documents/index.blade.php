@extends('layouts.app')

@section('title', 'Documents')
@section('page-title', 'Document Requests')
@section('page-subtitle', 'Manage barangay document applications by type')

@section('sidebar')
    @include('partials.sidebar-admin')
@endsection

@section('content')
@include('partials.document-tabs', ['prefix' => 'admin', 'activeSlug' => $activeSlug, 'counts' => $counts])

<div class="bg-brand-50 border border-brand-100 rounded-xl p-5 mb-6 text-sm">
    <h3 class="font-semibold text-slate-800">{{ \App\Support\DocumentTypeRegistry::cardLabel($activeType) }}</h3>
    <p class="text-slate-600 mt-1">{{ $typeMeta['description'] ?? '' }}</p>
    @if(!empty($typeMeta['purposes']))
    <p class="text-slate-500 mt-2"><span class="font-medium text-slate-700">Common purposes:</span> {{ implode(', ', $typeMeta['purposes']) }}</p>
    @endif
</div>

<div class="flex flex-wrap gap-3 mb-4">
    <form method="GET" class="flex flex-wrap gap-2 items-center text-sm">
        <input type="hidden" name="tab" value="{{ $activeSlug }}">
        <label class="text-slate-600">Status</label>
        <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-300">
            <option value="">All</option>
            @foreach(['pending','approved','rejected','completed'] as $s)
            <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-6 py-3 font-medium">ID</th>
                <th class="text-left px-6 py-3 font-medium">Applicant</th>
                @if($typeMeta['structured_form'] ?? false)
                <th class="text-left px-6 py-3 font-medium">Age</th>
                <th class="text-left px-6 py-3 font-medium">Gender</th>
                <th class="text-left px-6 py-3 font-medium">Civil Status</th>
                <th class="text-left px-6 py-3 font-medium">Purpose</th>
                <th class="text-left px-6 py-3 font-medium">Address</th>
                @else
                <th class="text-left px-6 py-3 font-medium">Purpose</th>
                @endif
                <th class="text-left px-6 py-3 font-medium">Status</th>
                <th class="text-left px-6 py-3 font-medium">Date</th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($documents as $doc)
            @php
                $form = $doc->form_data ?? [];
                $purposeLabel = $form['purpose_type'] ?? ($doc->purpose ?? '—');
                if (($form['purpose_type'] ?? '') === 'Other' && !empty($form['purpose_other'])) {
                    $purposeLabel = $form['purpose_other'];
                }
                $addressLabel = '—';
                if (($form['address_type'] ?? '') === 'purok' && !empty($form['purok'])) {
                    $addressLabel = $form['purok'];
                } elseif (!empty($form['full_address'])) {
                    $addressLabel = \Illuminate\Support\Str::limit($form['full_address'], 35);
                }
                $applicantName = trim(($form['first_name'] ?? $doc->user?->first_name ?? '').' '.($form['last_name'] ?? $doc->user?->last_name ?? ''));
            @endphp
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-3 text-slate-500">#{{ $doc->request_id }}</td>
                <td class="px-6 py-3">
                    <a href="{{ route('admin.residents.show', $doc->user_id) }}" class="text-brand-600 hover:underline font-medium">{{ $applicantName ?: $doc->user?->name }}</a>
                </td>
                @if($typeMeta['structured_form'] ?? false)
                <td class="px-6 py-3 text-slate-600">{{ $form['age'] ?? '—' }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $form['gender'] ?? '—' }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $form['civil_status'] ?? '—' }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $purposeLabel }}</td>
                <td class="px-6 py-3 text-slate-600 max-w-[180px] truncate" title="{{ $addressLabel }}">{{ $addressLabel }}</td>
                @else
                <td class="px-6 py-3 text-slate-600">{{ $purposeLabel }}</td>
                @endif
                <td class="px-6 py-3"><span class="px-2 py-1 rounded-full text-xs bg-slate-100">{{ ucfirst($doc->status) }}</span></td>
                <td class="px-6 py-3 text-slate-500">{{ $doc->request_date?->format('M d, Y') }}</td>
                <td class="px-6 py-3 text-right"><a href="{{ route('admin.documents.show', $doc) }}" class="text-brand-600 hover:underline">Review</a></td>
            </tr>
            @empty
            <tr><td colspan="{{ ($typeMeta['structured_form'] ?? false) ? 10 : 7 }}" class="px-6 py-12 text-center text-slate-400">No {{ \App\Support\DocumentTypeRegistry::cardLabel($activeType) }} requests found.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($documents->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $documents->links() }}</div>
    @endif
</div>
@endsection
