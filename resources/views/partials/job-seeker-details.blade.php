<dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
    @if($application->reference_number)
    <div class="md:col-span-2">
        <dt class="text-slate-500">Reference Number</dt>
        <dd class="font-mono font-semibold text-brand-700">{{ $application->reference_number }}</dd>
    </div>
    @endif
    @if($application->certification_number)
    <div>
        <dt class="text-slate-500">Certification No.</dt>
        <dd class="font-mono font-semibold text-emerald-700">{{ $application->certification_number }}</dd>
    </div>
    <div>
        <dt class="text-slate-500">Valid Until</dt>
        <dd>{{ $application->valid_until?->format('F j, Y') ?? '—' }}</dd>
    </div>
    @endif
</dl>

<h4 class="font-semibold text-slate-800 mt-6 mb-3 border-b pb-2">I. Personal Information</h4>
<dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
    <div><dt class="text-slate-500">Full Name</dt><dd class="font-medium">{{ $application->fullName() }}</dd></div>
    <div><dt class="text-slate-500">Resident Code</dt><dd>{{ $application->resident_code ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Age</dt><dd>{{ $application->age }} years old</dd></div>
    <div><dt class="text-slate-500">Birthdate</dt><dd>{{ $application->birthdate?->format('F j, Y') ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Place of Birth</dt><dd>{{ $application->place_of_birth ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Sex</dt><dd>{{ $application->gender ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Civil Status</dt><dd>{{ $application->civil_status ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Citizenship</dt><dd>{{ $application->citizenship ?? 'Filipino' }}</dd></div>
    <div><dt class="text-slate-500">PhilSys ID</dt><dd>{{ $application->philsys_id ?? '—' }}</dd></div>
</dl>

<h4 class="font-semibold text-slate-800 mt-6 mb-3 border-b pb-2">II. Barangay Residency (PSGC)</h4>
<dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
    <div><dt class="text-slate-500">Purok / Sitio</dt><dd>{{ $application->purok_name ?? $application->purok?->name ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Street / House No.</dt><dd>{{ $application->street_address ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Barangay</dt><dd>Brgy. {{ $application->barangay?->name }}</dd></div>
    <div><dt class="text-slate-500">City / Municipality</dt><dd>{{ $application->city_municipality }}</dd></div>
    <div><dt class="text-slate-500">Province</dt><dd>{{ $application->province }}</dd></div>
    <div><dt class="text-slate-500">Zip Code</dt><dd>{{ $application->zip_code }}</dd></div>
    <div class="md:col-span-2"><dt class="text-slate-500">Complete Address</dt><dd>{{ $application->fullAddress() }}</dd></div>
    <div><dt class="text-slate-500">Years of Residency</dt><dd>{{ $application->years_of_residency ?? '—' }} year(s)</dd></div>
</dl>

<h4 class="font-semibold text-slate-800 mt-6 mb-3 border-b pb-2">III. Contact Information</h4>
<dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
    <div><dt class="text-slate-500">Mobile Number</dt><dd>{{ $application->mobile_number ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Email</dt><dd>{{ $application->email ?? '—' }}</dd></div>
</dl>

<h4 class="font-semibold text-slate-800 mt-6 mb-3 border-b pb-2">IV. Educational Background</h4>
<dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
    <div><dt class="text-slate-500">Highest Attainment</dt><dd class="font-medium">{{ $application->education_level }}</dd></div>
    <div><dt class="text-slate-500">School / Institution</dt><dd>{{ $application->school_name ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Course / Strand</dt><dd>{{ $application->course_or_strand ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Year Graduated</dt><dd>{{ $application->year_graduated ?? '—' }}</dd></div>
    @if($application->skills)
    <div class="md:col-span-2"><dt class="text-slate-500">Skills</dt><dd>{{ implode(', ', $application->skills) }}</dd></div>
    @endif
    @if($application->certifications_trainings)
    <div class="md:col-span-2"><dt class="text-slate-500">Certifications / Trainings</dt><dd>{{ $application->certifications_trainings }}</dd></div>
    @endif
    @if($application->work_experience)
    <div class="md:col-span-2"><dt class="text-slate-500">OJT / Volunteer / Related Experience</dt><dd>{{ $application->work_experience }}</dd></div>
    @endif
</dl>

<h4 class="font-semibold text-slate-800 mt-6 mb-3 border-b pb-2">V. Certification Purpose (RA 11261)</h4>
<dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
    <div><dt class="text-slate-500">Purpose</dt><dd class="font-medium">{{ $application->purpose_of_certification ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Target Employer / Industry</dt><dd>{{ $application->target_employer_or_industry ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">First-Time Job Seeker</dt><dd>{{ $application->is_first_time_jobseeker ? 'Yes — RA 11261' : 'No' }}</dd></div>
    <div><dt class="text-slate-500">Never Employed (Certified)</dt><dd>{{ $application->never_employed_certified ? 'Yes' : 'No' }}</dd></div>
</dl>

<h4 class="font-semibold text-slate-800 mt-6 mb-3 border-b pb-2">VI. Valid ID Presented</h4>
<dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
    <div><dt class="text-slate-500">ID Type</dt><dd>{{ $application->valid_id_type ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">ID Number</dt><dd>{{ $application->valid_id_number ?? '—' }}</dd></div>
</dl>

<h4 class="font-semibold text-slate-800 mt-6 mb-3 border-b pb-2">VII. Documentary Requirements</h4>
<div class="flex flex-wrap gap-2 text-sm">
    @foreach(array_merge(config('job_seeker.required_documents'), config('job_seeker.optional_documents')) as $field => $label)
    <span class="text-xs px-2 py-1 rounded-full {{ $application->$field ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
        {{ $label }}: {{ $application->$field ? 'Submitted' : 'Missing' }}
    </span>
    @endforeach
</div>

@if($application->additional_details)
<div class="mt-4 text-sm">
    <dt class="text-slate-500">Remarks / Additional Details</dt>
    <dd class="mt-1 text-slate-800">{{ $application->additional_details }}</dd>
</div>
@endif
