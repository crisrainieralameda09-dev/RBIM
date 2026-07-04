@php
    $meta = \App\Support\DocumentTypeRegistry::meta($documentType);
    $isStructured = $meta['structured_form'] ?? false;
    $requiresAdditional = $meta['requires_additional_details'] ?? true;
    $inputClass = 'w-full mt-2 rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-brand-500 focus:ring-1 focus:ring-brand-500';
    $readonlyClass = $inputClass . ' bg-slate-50 text-slate-700 cursor-not-allowed';
    $formId = $meta['slug'] ?? 'document';
    $user = auth()->user();
@endphp

<div class="bg-brand-50 border border-brand-100 rounded-xl p-5 mb-6 text-sm">
    <h3 class="font-semibold text-slate-800">{{ \App\Support\DocumentTypeRegistry::cardLabel($documentType) }}</h3>
    <p class="text-slate-600 mt-1">{{ $meta['description'] ?? '' }}</p>
</div>

@if(!$isStructured)
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm text-slate-600 mb-6">
    <div>
        <p class="font-semibold text-slate-800 mb-2">Standard Requirements</p>
        <ul class="list-disc list-inside space-y-1">
            @foreach($standardRequirements as $item)<li>{{ $item }}</li>@endforeach
        </ul>
    </div>
    <div>
        <p class="font-semibold text-slate-800 mb-2">Important Reminders</p>
        <ul class="list-disc list-inside space-y-1">
            @foreach($importantReminders as $item)<li>{{ $item }}</li>@endforeach
        </ul>
    </div>
</div>
@endif

<input type="hidden" name="document_type" value="{{ $documentType }}">

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div>
        <label class="font-medium text-slate-700">First Name <span class="text-red-500">*</span></label>
        @if($isStructured)
        <input type="text" value="{{ $user->first_name }}" readonly class="{{ $readonlyClass }}">
        <input type="hidden" name="first_name" value="{{ $user->first_name }}">
        @else
        <input name="first_name" value="{{ old('first_name', $user->first_name) }}" required class="{{ $inputClass }}">
        @endif
    </div>
    <div>
        <label class="font-medium text-slate-700">Middle Name</label>
        @if($isStructured)
        <input type="text" value="{{ $user->middle_name ?? '—' }}" readonly class="{{ $readonlyClass }}">
        <input type="hidden" name="middle_name" value="{{ $user->middle_name }}">
        @else
        <input name="middle_name" value="{{ old('middle_name', $user->middle_name) }}" class="{{ $inputClass }}">
        @endif
    </div>
    <div>
        <label class="font-medium text-slate-700">Last Name <span class="text-red-500">*</span></label>
        @if($isStructured)
        <input type="text" value="{{ $user->last_name }}" readonly class="{{ $readonlyClass }}">
        <input type="hidden" name="last_name" value="{{ $user->last_name }}">
        @else
        <input name="last_name" value="{{ old('last_name', $user->last_name) }}" required class="{{ $inputClass }}">
        @endif
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
    <div>
        <label class="font-medium text-slate-700">Birthdate <span class="text-red-500">*</span></label>
        <input type="text" value="{{ $birthdate ? \Carbon\Carbon::parse($birthdate)->format('F j, Y') : '—' }}" readonly class="{{ $readonlyClass }}">
        <input type="hidden" name="birthdate" value="{{ $birthdate }}">
        @if(!$birthdate)
        <p class="text-xs text-amber-600 mt-1">Birthdate is missing on your profile. Contact your barangay office.</p>
        @endif
    </div>
    <div>
        <label class="font-medium text-slate-700">Age <span class="text-red-500">*</span></label>
        <input type="text" value="{{ $age ?? '—' }}" readonly class="{{ $readonlyClass }} max-w-xs">
        @error('age')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
</div>

@if($isStructured)
    @include('partials.forms.structured-document-fields', [
        'meta' => $meta,
        'puroks' => $puroks ?? collect(),
        'inputClass' => $inputClass,
        'readonlyClass' => $readonlyClass,
        'formId' => $formId,
    ])
@else
    <div class="mt-4">
        <label class="font-medium text-slate-700">Purpose <span class="text-red-500">*</span></label>
        <select name="purpose_type" required class="{{ $inputClass }} max-w-md">
            <option value="">Select purpose...</option>
            @foreach($meta['purposes'] ?? [] as $purpose)
            <option value="{{ $purpose }}" @selected(old('purpose_type') === $purpose)>{{ $purpose }}</option>
            @endforeach
        </select>
    </div>

    @foreach($meta['fields'] ?? [] as $field)
        @if(in_array($field, ['purpose_type', 'address_type', 'purok_id', 'gender', 'civil_status'])) @continue @endif
        <div class="mt-4">
            @switch($field)
                @case('purok')
                    <label class="font-medium text-slate-700">Purok / Sitio</label>
                    <input name="purok" value="{{ old('purok') }}" class="{{ $inputClass }}" placeholder="e.g. Purok Mabuhay">
                    @break
                @case('full_address')
                    <label class="font-medium text-slate-700">Complete Address <span class="text-red-500">*</span></label>
                    <input name="full_address" value="{{ old('full_address') }}" required class="{{ $inputClass }}" placeholder="House No., Street, Barangay">
                    @break
                @case('previous_address')
                    <label class="font-medium text-slate-700">Previous Address (if applicable)</label>
                    <input name="previous_address" value="{{ old('previous_address') }}" class="{{ $inputClass }}">
                    @break
                @case('years_of_residency')
                    <label class="font-medium text-slate-700">Years of Residency in Barangay <span class="text-red-500">*</span></label>
                    <input type="number" name="years_of_residency" min="0" value="{{ old('years_of_residency', 1) }}" required class="{{ $inputClass }} max-w-xs">
                    @break
                @case('monthly_income')
                    <label class="font-medium text-slate-700">Estimated Monthly Household Income (PHP)</label>
                    <input name="monthly_income" value="{{ old('monthly_income') }}" class="{{ $inputClass }} max-w-xs" placeholder="e.g. 5000">
                    @break
                @case('household_size')
                    <label class="font-medium text-slate-700">Household Size</label>
                    <input type="number" name="household_size" min="1" value="{{ old('household_size') }}" class="{{ $inputClass }} max-w-xs">
                    @break
                @case('business_name')
                    <label class="font-medium text-slate-700">Business Name <span class="text-red-500">*</span></label>
                    <input name="business_name" value="{{ old('business_name') }}" required class="{{ $inputClass }}">
                    @break
                @case('business_type')
                    <label class="font-medium text-slate-700">Type of Business <span class="text-red-500">*</span></label>
                    <input name="business_type" value="{{ old('business_type') }}" required class="{{ $inputClass }}" placeholder="e.g. Sari-sari store">
                    @break
                @case('business_address')
                    <label class="font-medium text-slate-700">Business Address <span class="text-red-500">*</span></label>
                    <input name="business_address" value="{{ old('business_address') }}" required class="{{ $inputClass }}">
                    @break
                @case('deceased_name')
                    <label class="font-medium text-slate-700">Name of Deceased <span class="text-red-500">*</span></label>
                    <input name="deceased_name" value="{{ old('deceased_name') }}" required class="{{ $inputClass }}">
                    @break
                @case('relationship')
                    <label class="font-medium text-slate-700">Relationship to Deceased <span class="text-red-500">*</span></label>
                    <input name="relationship" value="{{ old('relationship') }}" required class="{{ $inputClass }}" placeholder="e.g. Son, Daughter, Spouse">
                    @break
                @case('date_of_death')
                    <label class="font-medium text-slate-700">Date of Death <span class="text-red-500">*</span></label>
                    <input type="date" name="date_of_death" value="{{ old('date_of_death') }}" required class="{{ $inputClass }} max-w-xs">
                    @break
                @case('place_of_death')
                    <label class="font-medium text-slate-700">Place of Death</label>
                    <input name="place_of_death" value="{{ old('place_of_death') }}" class="{{ $inputClass }}">
                    @break
            @endswitch
        </div>
    @endforeach
@endif

@if($requiresAdditional)
<div class="mt-4">
    <label class="font-medium text-slate-700">Additional Details <span class="text-red-500">*</span></label>
    <textarea name="additional_details" rows="6" required class="{{ $inputClass }} min-h-[190px]" placeholder="Please provide additional details about your request...">{{ old('additional_details') }}</textarea>
</div>
@endif
