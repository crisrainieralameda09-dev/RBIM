@extends('layouts.app')
@section('title', 'Document Details')
@section('page-title', $document->document_type)
@section('page-subtitle', 'Request #'.$document->request_id)
@section('sidebar')@include('partials.sidebar-resident')@endsection
@section('header-actions')
    <a href="{{ route('resident.documents.my-requests', ['tab' => \App\Support\DocumentTypeRegistry::slug($document->document_type)]) }}" class="text-sm text-slate-600 hover:text-brand-600">&larr; Back to My Requests</a>
@endsection
@section('content')
<div class="max-w-2xl bg-white rounded-xl border p-6 shadow-sm text-sm space-y-4">
    <dl class="grid grid-cols-2 gap-4 mb-4">
        <div><dt class="text-slate-500">Status</dt><dd class="font-semibold text-lg">{{ ucfirst($document->status) }}</dd></div>
        <div><dt class="text-slate-500">Barangay</dt><dd>{{ $document->barangay?->name }}</dd></div>
    </dl>
    @include('partials.document-request-details', ['document' => $document])
    @if($document->remarks)
    <div class="border-t pt-4">
        <dt class="text-slate-500">Official Remarks</dt>
        <dd class="text-emerald-700 mt-1">{{ $document->remarks }}</dd>
    </div>
    @endif
</div>
@endsection
