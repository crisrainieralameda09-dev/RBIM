<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Services\AuditLogService;
use App\Services\BarangayScopeService;
use App\Services\Certificates\CertificateDataFactory;
use App\Services\Certificates\CertificateWordExporter;
use App\Services\DocumentStatusRemarkService;
use App\Support\DocumentTypeRegistry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentRequestController extends Controller
{
    public function __construct(
        private BarangayScopeService $scope,
        private DocumentStatusRemarkService $remarks,
        private CertificateWordExporter $exporter,
        private CertificateDataFactory $certificateData,
    ) {}

    public function index(Request $request)
    {
        $activeSlug = $request->get('tab', DocumentTypeRegistry::slug(DocumentTypeRegistry::names()[0]));
        $activeType = DocumentTypeRegistry::fromSlug($activeSlug) ?? DocumentTypeRegistry::names()[0];

        $baseQuery = DocumentRequest::with(['user', 'barangay', 'processor']);
        $this->scope->scopeForUser($baseQuery, $request->user());

        $counts = [];
        foreach (DocumentTypeRegistry::names() as $type) {
            $counts[$type] = (clone $baseQuery)->where('document_type', $type)->count();
        }

        $query = (clone $baseQuery)->where('document_type', $activeType);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($barangay = $request->get('barangay_id')) {
            if ($this->scope->canAccessBarangay($request->user(), (int) $barangay)) {
                $query->where('barangay_id', $barangay);
            }
        }

        return view('admin.documents.index', [
            'documents' => $query->latest('request_date')->paginate(15)->withQueryString(),
            'activeSlug' => DocumentTypeRegistry::slug($activeType),
            'activeType' => $activeType,
            'typeMeta' => DocumentTypeRegistry::meta($activeType),
            'counts' => $counts,
            'filters' => $request->only(['status', 'barangay_id']),
            'standardRequirements' => config('documents.standard_requirements'),
        ]);
    }

    public function show(Request $request, DocumentRequest $document)
    {
        $this->authorizeBarangay($request, $document->barangay_id);

        $typeMeta = DocumentTypeRegistry::meta($document->document_type);

        return view('admin.documents.show', [
            'document' => $document->load(['user', 'barangay', 'processor']),
            'typeMeta' => $typeMeta,
            'allowedStatuses' => $this->remarks->allowedStatuses($document),
            'canPrint' => ($typeMeta['printable'] ?? false) && $document->status === 'approved' && $document->printed_at === null,
            'isPrintable' => $typeMeta['printable'] ?? false,
        ]);
    }

    public function update(Request $request, DocumentRequest $document)
    {
        $this->authorizeBarangay($request, $document->barangay_id);

        $allowedStatuses = $this->remarks->allowedStatuses($document);

        $validated = $request->validate([
            'status' => ['required', Rule::in($allowedStatuses)],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($validated['status'] === 'completed' && ! $this->remarks->canSelectCompleted($document)) {
            return back()->withErrors([
                'status' => 'Complete status is only available after the certificate has been printed.',
            ]);
        }

        $newStatus = $validated['status'];
        $remarks = $document->status !== $newStatus
            ? $this->remarks->remarkFor($document, $newStatus)
            : ($validated['remarks'] ?? $document->remarks);

        $document->update([
            'status' => $newStatus,
            'remarks' => $remarks,
            'processed_by' => $request->user()->user_id,
        ]);

        AuditLogService::log('document_updated', 'documents', $document->barangay_id, [
            'request_id' => $document->request_id,
            'status' => $document->status,
        ]);

        return back()->with('success', 'Document request updated successfully.');
    }

    public function printPreview(Request $request, DocumentRequest $document)
    {
        $this->authorizeBarangay($request, $document->barangay_id);
        $this->authorizePrintable($document);

        if ($document->status !== 'approved') {
            return redirect()->route('admin.documents.show', $document)
                ->withErrors(['print' => 'Certificate can only be printed after the request is approved.']);
        }

        return view('admin.documents.print-certificate', array_merge(
            $this->certificateData->make($document),
            ['document' => $document->load(['user', 'barangay'])]
        ));
    }

    public function downloadCertificate(Request $request, DocumentRequest $document): BinaryFileResponse
    {
        $this->authorizeBarangay($request, $document->barangay_id);
        $this->authorizePrintable($document);

        if (! $this->exporter->canExport($document)) {
            abort(403, 'Certificate can only be downloaded for approved requests.');
        }

        $path = $this->exporter->build($document);
        $filename = $this->exporter->downloadFilename($document);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/msword',
        ])->deleteFileAfterSend(true);
    }

    public function markPrinted(Request $request, DocumentRequest $document)
    {
        $this->authorizeBarangay($request, $document->barangay_id);
        $this->authorizePrintable($document);

        if ($document->status !== 'approved') {
            return response()->json(['message' => 'Request must be approved before printing.'], 422);
        }

        if ($document->printed_at !== null) {
            return response()->json(['message' => 'Certificate already marked as printed.', 'status' => $document->status]);
        }

        $document->update([
            'printed_at' => now(),
            'status' => 'completed',
            'remarks' => $this->remarks->remarkFor($document, 'completed'),
            'processed_by' => $request->user()->user_id,
        ]);

        AuditLogService::log('document_printed', 'documents', $document->barangay_id, [
            'request_id' => $document->request_id,
        ]);

        return response()->json([
            'message' => 'Certificate printed. Status updated to completed.',
            'status' => 'completed',
        ]);
    }

    private function authorizePrintable(DocumentRequest $document): void
    {
        $meta = DocumentTypeRegistry::meta($document->document_type);

        if (! ($meta['printable'] ?? false)) {
            abort(404);
        }
    }

    private function authorizeBarangay(Request $request, int $barangayId): void
    {
        if (! $this->scope->canAccessBarangay($request->user(), $barangayId)) {
            abort(403);
        }
    }
}
