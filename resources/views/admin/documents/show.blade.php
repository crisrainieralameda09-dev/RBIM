@extends('layouts.app')

@section('title', 'Document #' . $document->request_id)
@section('page-title', \App\Support\DocumentTypeRegistry::cardLabel($document->document_type))
@section('page-subtitle', 'Request #'.$document->request_id.' — '.$document->barangay?->name)

@section('header-actions')
    <a href="{{ route('admin.documents.index', ['tab' => \App\Support\DocumentTypeRegistry::slug($document->document_type)]) }}" class="text-sm text-slate-600 hover:text-brand-600">&larr; Back to list</a>
@endsection

@section('sidebar')
    @include('partials.sidebar-admin')
@endsection

@section('content')
@php
    $form = $document->form_data ?? [];
    $statusRemarks = config('documents.status_remarks', []);
@endphp
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                <div>
                    <h3 class="font-semibold text-slate-800">Submitted Application</h3>
                    <p class="text-sm text-slate-500 mt-1">Resident: <span class="font-medium text-slate-700">{{ $document->user?->name }}</span></p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700">{{ ucfirst($document->status) }}</span>
            </div>

            <dl class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm mb-6 p-4 bg-slate-50 rounded-xl">
                <div><dt class="text-slate-500">Request ID</dt><dd class="font-medium text-slate-800">#{{ $document->request_id }}</dd></div>
                <div><dt class="text-slate-500">Request Date</dt><dd class="font-medium">{{ $document->request_date?->format('M d, Y h:i A') }}</dd></div>
                <div><dt class="text-slate-500">Barangay</dt><dd class="font-medium">{{ $document->barangay?->name }}</dd></div>
                <div><dt class="text-slate-500">Resident Account</dt><dd><a href="{{ route('admin.residents.show', $document->user_id) }}" class="text-brand-600 hover:underline font-medium">{{ $document->user?->username ?? 'View profile' }}</a></dd></div>
            </dl>

            @include('partials.document-request-details', ['document' => $document])
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h3 class="font-semibold text-slate-800 mb-4">Quick Summary</h3>
            <dl class="space-y-3 text-sm">
                <div><dt class="text-slate-500">Applicant</dt><dd class="font-medium text-slate-800">{{ trim(($form['first_name'] ?? '').' '.($form['middle_name'] ?? '').' '.($form['last_name'] ?? '')) ?: $document->user?->name }}</dd></div>
                <div><dt class="text-slate-500">Age / Gender</dt><dd class="font-medium">{{ ($form['age'] ?? '—').' / '.($form['gender'] ?? '—') }}</dd></div>
                <div><dt class="text-slate-500">Civil Status</dt><dd class="font-medium">{{ $form['civil_status'] ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">Purpose</dt><dd class="font-medium">{{ $form['purpose_type'] ?? $document->purpose ?? '—' }}@if(!empty($form['purpose_other']))<span class="block text-slate-600 mt-1">{{ $form['purpose_other'] }}</span>@endif</dd></div>
                <div><dt class="text-slate-500">Address</dt><dd class="font-medium">@if(($form['address_type'] ?? '') === 'purok'){{ $form['purok'] ?? '—' }}@else{{ $form['full_address'] ?? '—' }}@endif</dd></div>
            </dl>
        </div>

        @if($isPrintable ?? false)
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h3 class="font-semibold text-slate-800 mb-2">Certificate Printing</h3>
            @if($document->printed_at)
            <p class="text-sm text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-lg px-3 py-2">
                Printed on {{ $document->printed_at->format('M d, Y h:i A') }}. Status is <strong>Completed</strong>.
            </p>
            @elseif($document->status === 'approved')
            <p class="text-sm text-slate-600 mb-4">Approve is done. Print the certificate to automatically set the status to <strong>Completed</strong>.</p>
            <div class="flex flex-col gap-2">
                <a href="{{ route('admin.documents.print', $document) }}" target="_blank" class="w-full text-center bg-brand-600 text-white py-2.5 rounded-lg text-sm font-medium hover:bg-brand-700">Print Certificate</a>
                <a href="{{ route('admin.documents.certificate', $document) }}" class="w-full text-center bg-white border border-brand-200 text-brand-700 py-2.5 rounded-lg text-sm font-medium hover:bg-brand-50">Download Word (.doc)</a>
            </div>
            @else
            <p class="text-sm text-amber-700 bg-amber-50 border border-amber-100 rounded-lg px-3 py-2">
                Set status to <strong>Approved</strong> before printing the certificate.
            </p>
            @endif
        </div>
        @endif

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h3 class="font-semibold text-slate-800 mb-4">Process Request</h3>
            <p class="text-xs text-slate-500 mb-4">Remarks are automatically generated when you change the status.</p>
            <form method="POST" action="{{ route('admin.documents.update', $document) }}" class="space-y-4" id="status-form">
                @csrf @method('PATCH')
                <div>
                    <label class="block text-sm text-slate-600 mb-1">Status</label>
                    <select name="status" id="status-select" class="w-full rounded-lg border-slate-300 text-sm">
                        @foreach($allowedStatuses as $s)
                        <option value="{{ $s }}" @selected($document->status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    @error('status')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    @if(!in_array('completed', $allowedStatuses))
                    <p class="text-xs text-slate-500 mt-1">Complete will appear only after the certificate is printed.</p>
                    @endif
                </div>
                <div>
                    <label class="block text-sm text-slate-600 mb-1">Remarks (auto-generated on status change)</label>
                    <textarea name="remarks" id="remarks-field" rows="4" class="w-full rounded-lg border-slate-300 text-sm bg-slate-50" readonly>{{ $document->remarks }}</textarea>
                </div>
                <button type="submit" class="w-full bg-brand-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-brand-700">Update Status</button>
            </form>
        </div>
    </div>
</div>

@php
    $remarkTemplates = collect($statusRemarks)->mapWithKeys(function ($text, $key) use ($document) {
        return [$key => str_replace(
            ['{document_type}', '{card_label}', '{request_id}'],
            [$document->document_type, \App\Support\DocumentTypeRegistry::cardLabel($document->document_type), (string) $document->request_id],
            $text
        )];
    });
@endphp

<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusSelect = document.getElementById('status-select');
    const remarksField = document.getElementById('remarks-field');
    const templates = @json($remarkTemplates);
    const currentStatus = @json($document->status);

    function previewRemark() {
        const selected = statusSelect.value;
        if (selected !== currentStatus && templates[selected]) {
            remarksField.value = templates[selected];
        }
    }

    statusSelect?.addEventListener('change', previewRemark);
});
</script>
@endsection
