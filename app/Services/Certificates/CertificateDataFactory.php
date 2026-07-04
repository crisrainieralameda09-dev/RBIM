<?php

namespace App\Services\Certificates;

use App\Models\DocumentRequest;
use App\Support\DocumentTypeRegistry;
use Carbon\Carbon;

class CertificateDataFactory
{
    public function __construct(private BarangayLogoService $logos) {}

    public function make(DocumentRequest $document): array
    {
        $form = $document->form_data ?? [];
        $barangay = $document->barangay;
        $barangayName = strtoupper($barangay?->name ?? 'BAGO CITY');

        $fullName = trim(implode(' ', array_filter([
            $form['first_name'] ?? $document->user?->first_name,
            $form['middle_name'] ?? $document->user?->middle_name,
            $form['last_name'] ?? $document->user?->last_name,
        ])));

        $birthdate = ! empty($form['birthdate'])
            ? Carbon::parse($form['birthdate'])
            : null;

        $purok = ($form['address_type'] ?? '') === 'purok'
            ? ($form['purok'] ?? '—')
            : ($form['full_address'] ?? '—');

        $purpose = $form['purpose_type'] ?? $document->purpose ?? '—';
        if (($form['purpose_type'] ?? '') === 'Other' && ! empty($form['purpose_other'])) {
            $purpose = $form['purpose_other'];
        }

        $gender = strtolower($form['gender'] ?? '');
        $pronoun = in_array($gender, ['male', 'm'], true) ? 'he' : (in_array($gender, ['female', 'f'], true) ? 'she' : 'he/she');
        $possessive = in_array($gender, ['male', 'm'], true) ? 'his' : (in_array($gender, ['female', 'f'], true) ? 'her' : 'his/her');
        $object = in_array($gender, ['male', 'm'], true) ? 'him' : (in_array($gender, ['female', 'f'], true) ? 'her' : 'him/her');

        $captain = $barangay?->barangay_captain ?? 'Punong Barangay';
        if (! str_starts_with(strtoupper($captain), 'HON.')) {
            $captain = 'HON. '.strtoupper($captain);
        }

        $this->logos->ensureCityLogo();

        if ($barangay) {
            $this->logos->ensureBarangayLogo($barangay);
        }

        $typeMeta = DocumentTypeRegistry::meta($document->document_type);
        $slug = $typeMeta['slug'] ?? '';

        return [
            'document' => $document,
            'form' => $form,
            'typeMeta' => $typeMeta,
            'template' => $slug,
            'title' => $slug === 'indigency-certification' ? 'CERTIFICATE OF INDIGENCY' : 'BARANGAY CLEARANCE',
            'fullName' => $fullName,
            'age' => $form['age'] ?? '—',
            'gender' => $form['gender'] ?? '—',
            'genderLower' => $gender ?: '—',
            'civilStatus' => strtolower($form['civil_status'] ?? '—'),
            'birthdate' => $birthdate?->format('F j, Y') ?? '—',
            'purok' => $purok,
            'barangayName' => $barangayName,
            'barangayDisplay' => $barangay?->name ?? 'Bago City',
            'purpose' => $purpose,
            'pronoun' => $pronoun,
            'possessive' => $possessive,
            'object' => $object,
            'day' => now()->format('j'),
            'month' => now()->format('F'),
            'year' => now()->format('Y'),
            'captain' => strtoupper($captain),
            'cityLogo' => $this->logos->cityLogoDataUri(),
            'barangayLogo' => $barangay ? $this->logos->barangayLogoDataUri($barangay) : null,
        ];
    }
}
