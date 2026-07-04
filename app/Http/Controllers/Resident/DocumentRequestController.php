<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Models\LocPurok;
use App\Services\AuditLogService;
use App\Support\DocumentTypeRegistry;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DocumentRequestController extends Controller
{
    public function index()
    {
        return view('resident.documents.index');
    }

    public function myRequests(Request $request)
    {
        $activeSlug = $request->get('tab', DocumentTypeRegistry::slug(DocumentTypeRegistry::names()[0]));
        $activeType = DocumentTypeRegistry::fromSlug($activeSlug) ?? DocumentTypeRegistry::names()[0];

        $baseQuery = DocumentRequest::where('user_id', $request->user()->user_id);

        $counts = [];
        foreach (DocumentTypeRegistry::names() as $type) {
            $counts[$type] = (clone $baseQuery)->where('document_type', $type)->count();
        }

        $documents = (clone $baseQuery)
            ->where('document_type', $activeType)
            ->with('barangay')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('resident.documents.my-requests', [
            'documents' => $documents,
            'activeSlug' => DocumentTypeRegistry::slug($activeType),
            'activeType' => $activeType,
            'typeMeta' => DocumentTypeRegistry::meta($activeType),
            'counts' => $counts,
        ]);
    }

    public function create(Request $request, string $type)
    {
        $documentType = DocumentTypeRegistry::fromSlug($type);

        if (! $documentType) {
            abort(404);
        }

        $user = auth()->user();
        $birthdate = $user->date_of_birth;
        $age = $birthdate ? Carbon::parse($birthdate)->age : null;

        $puroks = LocPurok::query()
            ->where('barangay_id', $user->barangay_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('resident.documents.create', [
            'documentType' => $documentType,
            'typeMeta' => DocumentTypeRegistry::meta($documentType),
            'standardRequirements' => config('documents.standard_requirements'),
            'importantReminders' => config('documents.important_reminders'),
            'age' => $age,
            'birthdate' => $birthdate?->format('Y-m-d'),
            'puroks' => $puroks,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $birthdate = $user->date_of_birth?->format('Y-m-d');
        $calculatedAge = $user->date_of_birth ? Carbon::parse($user->date_of_birth)->age : null;

        $documentType = $request->input('document_type');
        $typeMeta = DocumentTypeRegistry::meta($documentType);
        $isStructured = $typeMeta['structured_form'] ?? false;
        $requiresAdditional = $typeMeta['requires_additional_details'] ?? true;

        $rules = [
            'document_type' => ['required', Rule::in(DocumentTypeRegistry::names())],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'purpose_type' => ['required', 'string', Rule::in($typeMeta['purposes'] ?? [])],
            'purok' => ['nullable', 'string', 'max:100'],
            'full_address' => ['nullable', 'string', 'max:500'],
            'previous_address' => ['nullable', 'string', 'max:500'],
            'years_of_residency' => ['nullable', 'integer', 'min:0'],
            'monthly_income' => ['nullable', 'string', 'max:50'],
            'household_size' => ['nullable', 'integer', 'min:1'],
            'business_name' => ['nullable', 'string', 'max:200'],
            'business_type' => ['nullable', 'string', 'max:150'],
            'business_address' => ['nullable', 'string', 'max:500'],
            'deceased_name' => ['nullable', 'string', 'max:200'],
            'relationship' => ['nullable', 'string', 'max:100'],
            'date_of_death' => ['nullable', 'date'],
            'place_of_death' => ['nullable', 'string', 'max:200'],
        ];

        if ($requiresAdditional) {
            $rules['additional_details'] = ['required', 'string', 'max:2000'];
        } else {
            $rules['additional_details'] = ['nullable', 'string', 'max:2000'];
        }

        if ($isStructured) {
            $allowedGenders = $typeMeta['genders'] ?? config('documents.genders');
            $rules['gender'] = ['required', Rule::in($allowedGenders)];
            $rules['civil_status'] = ['required', Rule::in(config('documents.civil_statuses'))];
            $rules['address_type'] = ['required', Rule::in(['purok', 'full'])];
            $rules['purok_id'] = ['nullable', 'integer', 'exists:loc_puroks,purok_id'];
            $rules['purpose_other'] = ['nullable', 'string', 'max:255'];
            $rules['first_name'] = ['nullable', 'string', 'max:100'];
            $rules['middle_name'] = ['nullable', 'string', 'max:100'];
            $rules['last_name'] = ['nullable', 'string', 'max:100'];
        }

        $validated = $request->validate($rules);

        if ($calculatedAge === null) {
            return back()
                ->withInput()
                ->withErrors(['age' => 'Birthdate is required on your profile to calculate age. Contact your barangay office.']);
        }

        if ($isStructured) {
            $allowedGenders = $typeMeta['genders'] ?? config('documents.genders');

            $validated['first_name'] = $user->first_name;
            $validated['middle_name'] = $user->middle_name;
            $validated['last_name'] = $user->last_name;

            if ($user->gender && in_array($user->gender, $allowedGenders, true)) {
                $validated['gender'] = $user->gender;
            }

            if ($validated['purpose_type'] === 'Other' && empty($validated['purpose_other'])) {
                return back()
                    ->withInput()
                    ->withErrors(['purpose_other' => 'Please specify your purpose when selecting Other.']);
            }

            if ($validated['address_type'] === 'purok') {
                $purok = LocPurok::query()
                    ->where('purok_id', $validated['purok_id'] ?? null)
                    ->where('barangay_id', $user->barangay_id)
                    ->first();

                if (! $purok) {
                    return back()
                        ->withInput()
                        ->withErrors(['purok_id' => 'Please select a valid purok for your barangay.']);
                }
            } elseif (empty($validated['full_address'])) {
                return back()
                    ->withInput()
                    ->withErrors(['full_address' => 'Full address is required.']);
            }
        }

        $formData = [
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'] ?? null,
            'last_name' => $validated['last_name'],
            'age' => $calculatedAge,
            'birthdate' => $birthdate,
            'purpose_type' => $validated['purpose_type'],
        ];

        if ($isStructured) {
            $formData['gender'] = $validated['gender'];
            $formData['civil_status'] = $validated['civil_status'];
            $formData['address_type'] = $validated['address_type'];

            if ($validated['address_type'] === 'purok') {
                $purok = LocPurok::find($validated['purok_id']);
                $formData['purok_id'] = $purok->purok_id;
                $formData['purok'] = $purok->name;
                $formData['purok_code'] = $purok->code;
                if ($purok->description) {
                    $formData['purok_description'] = $purok->description;
                }
            } else {
                $formData['full_address'] = $validated['full_address'];
            }

            if ($validated['purpose_type'] === 'Other') {
                $formData['purpose_other'] = $validated['purpose_other'];
            }

            $purposeSummary = $validated['purpose_type'] === 'Other'
                ? $validated['purpose_other']
                : $validated['purpose_type'];
        } else {
            $extraFields = $typeMeta['fields'] ?? [];
            foreach ($extraFields as $field) {
                if ($field !== 'purpose_type' && isset($validated[$field])) {
                    $formData[$field] = $validated[$field];
                }
            }
            $purposeSummary = $validated['additional_details'] ?? $validated['purpose_type'];
        }

        $document = DocumentRequest::create([
            'user_id' => $user->user_id,
            'barangay_id' => $user->barangay_id,
            'document_type' => $validated['document_type'],
            'purpose' => $purposeSummary,
            'additional_info' => $validated['additional_details'] ?? null,
            'form_data' => $formData,
            'status' => 'pending',
            'request_date' => now(),
        ]);

        AuditLogService::log('document_submitted', 'documents', $user->barangay_id, [
            'request_id' => $document->request_id,
            'type' => $document->document_type,
        ]);

        $tab = DocumentTypeRegistry::slug($document->document_type);

        return redirect()->route('resident.documents.my-requests', ['tab' => $tab])
            ->with('success', $document->document_type.' request submitted successfully.');
    }

    public function show(Request $request, DocumentRequest $document)
    {
        if ($document->user_id !== $request->user()->user_id) {
            abort(403);
        }

        return view('resident.documents.show', [
            'document' => $document->load('barangay'),
            'typeMeta' => DocumentTypeRegistry::meta($document->document_type),
        ]);
    }
}
