@extends('layouts.app')

@section('title', 'New ' . ($typeMeta['card_label'] ?? $documentType))
@section('page-title', $typeMeta['card_label'] ?? $documentType)
@section('page-subtitle', 'Fill out the form to submit your request')

@section('sidebar')
    @include('partials.sidebar-resident')
@endsection

@section('header-actions')
    <a href="{{ route('resident.documents.index') }}" class="text-sm text-slate-600 hover:text-brand-600">
        &larr; Back to documents
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('resident.documents.store') }}" class="w-full max-w-6xl mx-auto bg-white rounded-3xl border p-8 shadow-sm text-sm">
    @csrf
    @include('partials.document-type-form', [
        'documentType' => $documentType,
        'standardRequirements' => $standardRequirements,
        'importantReminders' => $importantReminders,
        'age' => $age,
        'birthdate' => $birthdate,
        'puroks' => $puroks ?? collect(),
    ])
    <div class="mt-6 pt-4 border-t border-slate-100">
        <button type="submit" class="bg-brand-600 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-brand-700">Submit Request</button>
    </div>
</form>
@endsection
