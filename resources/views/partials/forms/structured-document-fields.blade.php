@php
    $addressType = old('address_type', $puroks->isNotEmpty() ? 'purok' : 'full');
    $showOther = old('purpose_type') === 'Other';
    $formId = $formId ?? 'doc-form';
    $purposeLabel = $meta['purpose_label'] ?? 'Purpose';
    $genders = $meta['genders'] ?? config('documents.genders');
    $profileGender = auth()->user()->gender;
    $genderFromProfile = $profileGender && in_array($profileGender, $genders, true);
    $readonlyClass = $readonlyClass ?? ($inputClass . ' bg-slate-50 text-slate-700 cursor-not-allowed');
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
    <div>
        <label class="font-medium text-slate-700">Gender <span class="text-red-500">*</span></label>
        @if($genderFromProfile)
        <input type="text" value="{{ $profileGender }}" readonly class="{{ $readonlyClass }} max-w-xs">
        <input type="hidden" name="gender" value="{{ $profileGender }}">
        @else
        <select name="gender" required class="{{ $inputClass }} max-w-xs">
            <option value="">Select gender...</option>
            @foreach($genders as $gender)
            <option value="{{ $gender }}" @selected(old('gender') === $gender)>{{ $gender }}</option>
            @endforeach
        </select>
        @endif
        @error('gender')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="font-medium text-slate-700">Civil Status <span class="text-red-500">*</span></label>
        <select name="civil_status" required class="{{ $inputClass }} max-w-xs">
            <option value="">Select civil status...</option>
            @foreach(config('documents.civil_statuses') as $status)
            <option value="{{ $status }}" @selected(old('civil_status') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('civil_status')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
</div>

<div class="mt-6 pt-4 border-t border-slate-100">
    <p class="font-semibold text-slate-800 mb-3">Address</p>
    <p class="text-xs text-slate-500 mb-3">Provide your full address or select your purok from barangay records.</p>

    <div class="flex flex-wrap gap-4 mb-4">
        @if($puroks->isNotEmpty())
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="radio" name="address_type" value="purok" @checked($addressType === 'purok') class="text-brand-600 focus:ring-brand-500" data-address-toggle="{{ $formId }}">
            <span class="text-sm text-slate-700">Purok / Sitio</span>
        </label>
        @endif
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="radio" name="address_type" value="full" @checked($addressType === 'full') class="text-brand-600 focus:ring-brand-500" data-address-toggle="{{ $formId }}">
            <span class="text-sm text-slate-700">Full Address</span>
        </label>
    </div>

    <div id="purok-field-{{ $formId }}" class="{{ $addressType === 'full' ? 'hidden' : '' }}">
        <label class="font-medium text-slate-700">Purok <span class="text-red-500">*</span></label>
        @if($puroks->isNotEmpty())
        <select name="purok_id" class="{{ $inputClass }} max-w-lg" data-purok-select="{{ $formId }}">
            <option value="">Select purok...</option>
            @foreach($puroks as $purok)
            <option value="{{ $purok->purok_id }}" @selected((string) old('purok_id') === (string) $purok->purok_id)>
                {{ $purok->name }}@if($purok->description) — {{ $purok->description }}@endif
            </option>
            @endforeach
        </select>
        @else
        <p class="text-sm text-amber-700 bg-amber-50 border border-amber-100 rounded-lg px-3 py-2 mt-2">No purok records found for your barangay. Please use full address instead.</p>
        @endif
        @error('purok_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <div id="full-address-field-{{ $formId }}" class="{{ $addressType === 'purok' ? 'hidden' : '' }}">
        <label class="font-medium text-slate-700">Full Address <span class="text-red-500">*</span></label>
        <textarea name="full_address" rows="3" class="{{ $inputClass }}" placeholder="House No., Street, Purok/Sitio, Barangay" data-full-address="{{ $formId }}">{{ old('full_address') }}</textarea>
        @error('full_address')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    @error('address_type')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
</div>

<div class="mt-6">
    <label class="font-medium text-slate-700">{{ $purposeLabel }} <span class="text-red-500">*</span></label>
    <select name="purpose_type" required class="{{ $inputClass }} max-w-lg" id="purpose-{{ $formId }}">
        <option value="">Select purpose...</option>
        @foreach($meta['purposes'] ?? [] as $purpose)
        <option value="{{ $purpose }}" @selected(old('purpose_type') === $purpose)>{{ $purpose }}</option>
        @endforeach
    </select>
    @error('purpose_type')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
</div>

<div id="purpose-other-field-{{ $formId }}" class="mt-4 {{ $showOther ? '' : 'hidden' }}">
    <label class="font-medium text-slate-700">Please specify other purpose <span class="text-red-500">*</span></label>
    <input type="text" name="purpose_other" value="{{ old('purpose_other') }}" class="{{ $inputClass }} max-w-lg" placeholder="Enter your purpose..." id="purpose-other-input-{{ $formId }}">
    @error('purpose_other')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formId = @json($formId);
    const purposeSelect = document.getElementById('purpose-' + formId);
    const otherField = document.getElementById('purpose-other-field-' + formId);
    const otherInput = document.getElementById('purpose-other-input-' + formId);
    const purokField = document.getElementById('purok-field-' + formId);
    const fullAddressField = document.getElementById('full-address-field-' + formId);
    const purokSelect = document.querySelector('[data-purok-select="' + formId + '"]');
    const fullAddressInput = document.querySelector('[data-full-address="' + formId + '"]');

    purposeSelect?.addEventListener('change', function () {
        const isOther = this.value === 'Other';
        otherField?.classList.toggle('hidden', !isOther);
        if (otherInput) {
            otherInput.required = isOther;
            if (!isOther) otherInput.value = '';
        }
    });

    if (purposeSelect?.value === 'Other' && otherInput) {
        otherInput.required = true;
    }

    document.querySelectorAll('[data-address-toggle="' + formId + '"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            const usePurok = this.value === 'purok';
            purokField?.classList.toggle('hidden', !usePurok);
            fullAddressField?.classList.toggle('hidden', usePurok);
            if (purokSelect) purokSelect.required = usePurok;
            if (fullAddressInput) fullAddressInput.required = !usePurok;
        });
    });

    const checked = document.querySelector('[data-address-toggle="' + formId + '"]:checked');
    if (checked) {
        const usePurok = checked.value === 'purok';
        if (purokSelect) purokSelect.required = usePurok;
        if (fullAddressInput) fullAddressInput.required = !usePurok;
    }
});
</script>
