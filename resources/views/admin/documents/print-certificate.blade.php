<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Print — {{ $title }} #{{ $document->request_id }}</title>
    <style>
        @page { size: letter; margin: 0.75in; }
        body { font-family: 'Times New Roman', Times, serif; color: #111; margin: 0; padding: 24px; background: #f8fafc; }
        .certificate-page { position: relative; max-width: 7.5in; margin: 0 auto; background: #fff; padding: 36px 42px 48px; min-height: 10in; box-shadow: 0 2px 16px rgba(0,0,0,.08); }
        .watermark { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; pointer-events: none; z-index: 0; }
        .watermark img { width: 62%; max-width: 420px; opacity: 0.08; }
        .header-table, .title, .body-text, .signature { position: relative; z-index: 1; }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .logo-cell { width: 95px; vertical-align: middle; text-align: center; }
        .logo { width: 88px; height: 88px; object-fit: contain; }
        .header-text { text-align: center; font-size: 13px; line-height: 1.35; }
        .header-text .city { font-weight: 700; margin-top: 2px; }
        .header-text .barangay { font-weight: 700; margin-top: 4px; }
        .header-text .office { font-weight: 700; margin-top: 2px; }
        .title { text-align: center; font-size: 24px; font-weight: 700; letter-spacing: 1px; margin: 18px 0 24px; }
        .body-text { font-size: 14px; line-height: 1.7; margin: 0 0 12px; }
        .indent { text-indent: 48px; text-align: justify; }
        .field { font-weight: 600; text-decoration: underline; }
        .signature { margin-top: 70px; text-align: right; padding-right: 40px; }
        .sign-name { font-weight: 700; text-decoration: underline; font-size: 14px; }
        .sign-title { font-size: 13px; margin-top: 4px; }
        .no-print { margin: 0 auto 20px; max-width: 7.5in; padding: 16px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; font-family: system-ui, sans-serif; font-size: 14px; }
        .no-print button, .no-print a { display: inline-block; margin-right: 8px; margin-top: 8px; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; cursor: pointer; border: none; }
        .btn-print { background: #16a34a; color: #fff; }
        .btn-word { background: #fff; color: #166534; border: 1px solid #86efac !important; }
        .btn-back { background: #fff; color: #334155; border: 1px solid #cbd5e1 !important; }
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .certificate-page { box-shadow: none; padding: 0; min-height: auto; }
        }
    </style>
</head>
<body>

@if(!$document->printed_at)
<div class="no-print">
    <strong>Print Certificate</strong>
    <p>After you print, the request status will automatically be set to <strong>Completed</strong>.</p>
    <button type="button" class="btn-print" onclick="printCertificate()">Print Certificate</button>
    <a class="btn-word" href="{{ route('admin.documents.certificate', $document) }}">Download Word (.doc)</a>
    <a class="btn-back" href="{{ route('admin.documents.show', $document) }}">Back to Request</a>
</div>
@else
<div class="no-print">
    <p>Printed on {{ $document->printed_at->format('M d, Y h:i A') }}.</p>
    <a class="btn-back" href="{{ route('admin.documents.show', $document) }}">Back to Request</a>
</div>
@endif

@include('certificates.partials.layout', ['forExport' => false])

@if(!$document->printed_at)
<script>
let printMarked = false;
function printCertificate() { window.print(); }
window.addEventListener('afterprint', function () {
    if (printMarked) return;
    printMarked = true;
    fetch(@json(route('admin.documents.mark-printed', $document)), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({}),
    })
    .then(r => r.json())
    .then(data => {
        alert(data.message || 'Certificate marked as printed.');
        window.location.href = @json(route('admin.documents.show', $document));
    })
    .catch(() => {
        alert('Print completed. Please refresh the request page to verify status.');
        window.location.href = @json(route('admin.documents.show', $document));
    });
});
</script>
@endif
</body>
</html>
