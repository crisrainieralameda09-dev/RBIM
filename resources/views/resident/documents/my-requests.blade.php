@extends('layouts.app')

@section('title', 'My Requests')
@section('page-title', 'My Requests')
@section('page-subtitle', 'Track your submitted document applications')

@section('sidebar')
    @include('partials.sidebar-resident')
@endsection

@section('header-actions')
    <a href="{{ route('resident.documents.index') }}" class="bg-brand-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-brand-700">
        Request Document
    </a>
@endsection

@section('content')
@include('partials.document-tabs', ['prefix' => 'resident', 'activeSlug' => $activeSlug, 'counts' => $counts, 'listMode' => true])

<div class="bg-white rounded-xl border shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100">
        <h3 class="font-semibold text-slate-800">{{ \App\Support\DocumentTypeRegistry::cardLabel($activeType) }}</h3>
        <p class="text-sm text-slate-500 mt-1">{{ $typeMeta['description'] ?? '' }}</p>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="px-6 py-3 text-left font-medium">Purpose</th>
                <th class="px-6 py-3 text-left font-medium">Barangay</th>
                <th class="px-6 py-3 text-left font-medium">Status</th>
                <th class="px-6 py-3 text-left font-medium">Date</th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($documents as $d)
            <tr class="hover:bg-slate-50">
                @php
                    $form = $d->form_data ?? [];
                    $purposeLabel = $form['purpose_type'] ?? '—';
                    if (($form['purpose_type'] ?? '') === 'Other' && !empty($form['purpose_other'])) {
                        $purposeLabel = $form['purpose_other'];
                    }
                @endphp
                <td class="px-6 py-3 font-medium text-slate-800">{{ $purposeLabel }}</td>
                <td class="px-6 py-3 text-slate-600">{{ $d->barangay?->name }}</td>
                <td class="px-6 py-3"><span class="px-2 py-1 rounded-full text-xs bg-slate-100">{{ ucfirst($d->status) }}</span></td>
                <td class="px-6 py-3 text-slate-500">{{ $d->request_date?->format('M d, Y') }}</td>
                <td class="px-6 py-3 text-right"><a href="{{ route('resident.documents.show', $d) }}" class="text-brand-600 hover:underline">View</a></td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                    No requests yet for this document type.
                    <a href="{{ route('resident.documents.create', ['type' => $activeSlug]) }}" class="text-brand-600 hover:underline block mt-2">Submit a request</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($documents->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $documents->links() }}</div>
    @endif
</div>
@endsection
