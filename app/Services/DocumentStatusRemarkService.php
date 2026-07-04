<?php

namespace App\Services;

use App\Models\DocumentRequest;
use App\Support\DocumentTypeRegistry;

class DocumentStatusRemarkService
{
    public function remarkFor(DocumentRequest $document, string $status): string
    {
        $meta = DocumentTypeRegistry::meta($document->document_type);
        $label = DocumentTypeRegistry::cardLabel($document->document_type);
        $templates = config('documents.status_remarks', []);

        $template = $templates[$status] ?? 'Your document request status has been updated to '.ucfirst($status).'.';

        return str_replace(
            ['{document_type}', '{card_label}', '{request_id}'],
            [$document->document_type, $label, (string) $document->request_id],
            $template
        );
    }

    public function allowedStatuses(DocumentRequest $document): array
    {
        $statuses = ['pending', 'approved', 'rejected'];

        if ($document->printed_at !== null || $document->status === 'completed') {
            $statuses[] = 'completed';
        }

        return $statuses;
    }

    public function canSelectCompleted(DocumentRequest $document): bool
    {
        return $document->printed_at !== null;
    }
}
