<?php

namespace App\Services\Certificates;

use App\Models\DocumentRequest;
use App\Support\DocumentTypeRegistry;
use Illuminate\Support\Str;

class CertificateWordExporter
{
    public function __construct(private CertificateDataFactory $dataFactory) {}

    public function canExport(DocumentRequest $document): bool
    {
        $meta = DocumentTypeRegistry::meta($document->document_type);

        return ($meta['printable'] ?? false) && $document->status === 'approved';
    }

    public function downloadFilename(DocumentRequest $document): string
    {
        $form = $document->form_data ?? [];
        $last = $form['last_name'] ?? 'resident';
        $slug = DocumentTypeRegistry::slug($document->document_type) ?: 'certificate';

        return $slug.'-'.$document->request_id.'-'.Str::slug($last).'.doc';
    }

    public function build(DocumentRequest $document): string
    {
        $data = $this->dataFactory->make($document);
        $html = view('certificates.export.word', $data)->render();

        $tmp = tempnam(sys_get_temp_dir(), 'cert_');
        $path = $tmp.'.doc';
        @unlink($tmp);

        file_put_contents($path, $html);

        return $path;
    }
}
