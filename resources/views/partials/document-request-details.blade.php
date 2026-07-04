@php
    $form = $document->form_data ?? [];
    $typeMeta = \App\Support\DocumentTypeRegistry::meta($document->document_type);
    $isStructured = $typeMeta['structured_form'] ?? false;
    $purposeDisplay = $form['purpose_type'] ?? '—';
    if (($form['purpose_type'] ?? '') === 'Other' && !empty($form['purpose_other'])) {
        $purposeDisplay = 'Other: '.$form['purpose_other'];
    }
    $addressDisplay = '—';
    if (($form['address_type'] ?? '') === 'purok' && !empty($form['purok'])) {
        $addressDisplay = $form['purok'];
        if (!empty($form['purok_description'])) {
            $addressDisplay .= ' ('.$form['purok_description'].')';
        }
    } elseif (!empty($form['full_address'])) {
        $addressDisplay = $form['full_address'];
    }
    $fieldLabels = [
        'gender' => 'Gender',
        'civil_status' => 'Civil Status',
        'purpose_type' => 'Purpose',
        'purpose_other' => 'Other Purpose',
        'address_type' => 'Address Type',
        'purok' => 'Purok',
        'purok_code' => 'Purok Code',
        'purok_description' => 'Purok Details',
        'full_address' => 'Full Address',
        'previous_address' => 'Previous Address',
        'years_of_residency' => 'Years of Residency',
        'monthly_income' => 'Monthly Household Income',
        'household_size' => 'Household Size',
        'business_name' => 'Business Name',
        'business_type' => 'Type of Business',
        'business_address' => 'Business Address',
        'deceased_name' => 'Name of Deceased',
        'relationship' => 'Relationship to Deceased',
        'date_of_death' => 'Date of Death',
        'place_of_death' => 'Place of Death',
    ];
@endphp

@if($typeMeta['description'] ?? null)
<p class="text-sm text-slate-600 mb-4 bg-slate-50 border rounded-lg p-3">{{ $typeMeta['description'] }}</p>
@endif

@if($isStructured)
<div class="space-y-6 text-sm">
    <div>
        <h4 class="font-semibold text-slate-800 mb-3 pb-2 border-b border-slate-100">Personal Information</h4>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><dt class="text-slate-500">Document Type</dt><dd class="font-medium text-slate-800">{{ \App\Support\DocumentTypeRegistry::cardLabel($document->document_type) }}</dd></div>
            <div><dt class="text-slate-500">First Name</dt><dd class="font-medium">{{ $form['first_name'] ?? $document->user?->first_name ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Middle Name</dt><dd class="font-medium">{{ $form['middle_name'] ?? $document->user?->middle_name ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Last Name</dt><dd class="font-medium">{{ $form['last_name'] ?? $document->user?->last_name ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Birthdate</dt><dd class="font-medium">{{ !empty($form['birthdate']) ? \Carbon\Carbon::parse($form['birthdate'])->format('F j, Y') : '—' }}</dd></div>
            <div><dt class="text-slate-500">Age</dt><dd class="font-medium">{{ $form['age'] ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Gender</dt><dd class="font-medium text-slate-800">{{ $form['gender'] ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Civil Status</dt><dd class="font-medium text-slate-800">{{ $form['civil_status'] ?? '—' }}</dd></div>
        </dl>
    </div>

    <div>
        <h4 class="font-semibold text-slate-800 mb-3 pb-2 border-b border-slate-100">Address</h4>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><dt class="text-slate-500">Address Type</dt><dd class="font-medium text-slate-800">{{ ($form['address_type'] ?? '') === 'purok' ? 'Purok / Sitio' : (($form['address_type'] ?? '') === 'full' ? 'Full Address' : '—') }}</dd></div>
            @if(($form['address_type'] ?? '') === 'purok')
            <div><dt class="text-slate-500">Purok</dt><dd class="font-medium text-slate-800">{{ $form['purok'] ?? '—' }}</dd></div>
            @if(!empty($form['purok_code']))
            <div><dt class="text-slate-500">Purok Code</dt><dd class="font-medium text-slate-800">{{ $form['purok_code'] }}</dd></div>
            @endif
            @if(!empty($form['purok_description']))
            <div class="md:col-span-2"><dt class="text-slate-500">Purok Details</dt><dd class="font-medium text-slate-800">{{ $form['purok_description'] }}</dd></div>
            @endif
            @else
            <div class="md:col-span-2"><dt class="text-slate-500">Full Address</dt><dd class="font-medium text-slate-800 whitespace-pre-line">{{ $form['full_address'] ?? '—' }}</dd></div>
            @endif
        </dl>
    </div>

    <div>
        <h4 class="font-semibold text-slate-800 mb-3 pb-2 border-b border-slate-100">{{ $typeMeta['purpose_label'] ?? 'Purpose' }}</h4>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><dt class="text-slate-500">Selected Purpose</dt><dd class="font-medium text-slate-800">{{ $form['purpose_type'] ?? '—' }}</dd></div>
            @if(!empty($form['purpose_other']))
            <div class="md:col-span-2"><dt class="text-slate-500">Other Purpose Details</dt><dd class="font-medium text-slate-800">{{ $form['purpose_other'] }}</dd></div>
            @endif
        </dl>
    </div>
</div>
@else
<dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
    <div><dt class="text-slate-500">Document Type</dt><dd class="font-medium text-slate-800">{{ $document->document_type }}</dd></div>
    <div><dt class="text-slate-500">First Name</dt><dd class="font-medium">{{ $form['first_name'] ?? $document->user?->first_name }}</dd></div>
    <div><dt class="text-slate-500">Middle Name</dt><dd class="font-medium">{{ $form['middle_name'] ?? $document->user?->middle_name ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Last Name</dt><dd class="font-medium">{{ $form['last_name'] ?? $document->user?->last_name }}</dd></div>
    <div><dt class="text-slate-500">Birthdate</dt><dd class="font-medium">{{ !empty($form['birthdate']) ? \Carbon\Carbon::parse($form['birthdate'])->format('F j, Y') : '—' }}</dd></div>
    <div><dt class="text-slate-500">Age</dt><dd class="font-medium">{{ $form['age'] ?? '—' }}</dd></div>
    @foreach($typeMeta['fields'] ?? [] as $field)
    @if(!empty($form[$field]))
    <div class="{{ in_array($field, ['full_address', 'business_address', 'previous_address']) ? 'md:col-span-2' : '' }}">
        <dt class="text-slate-500">{{ $fieldLabels[$field] ?? ucwords(str_replace('_', ' ', $field)) }}</dt>
        <dd class="font-medium text-slate-800">{{ $form[$field] }}</dd>
    </div>
    @endif
    @endforeach
    @if($document->additional_info ?? $document->purpose)
    <div class="md:col-span-2"><dt class="text-slate-500">Additional Details</dt><dd class="text-slate-800 mt-1">{{ $document->additional_info ?? $document->purpose }}</dd></div>
    @endif
</dl>
@endif
