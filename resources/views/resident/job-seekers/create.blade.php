@extends('layouts.app')
@section('title', 'Apply — Job Seeker')
@section('page-title', 'Barangay First Time Job Seeker Application')
@section('page-subtitle', 'RA 11261 — Free barangay certification for first-time job seekers')
@section('sidebar')@include('partials.sidebar-resident')@endsection
@section('content')
<form method="POST" action="{{ route('resident.job-seekers.store') }}" class="max-w-3xl bg-white rounded-xl border p-6 shadow-sm space-y-6 text-sm">
    @csrf

    <p class="text-xs text-slate-500 bg-slate-50 border rounded-lg p-3">{{ $legalBasis }}</p>
    <ul class="list-disc list-inside text-slate-600 space-y-1 text-xs">
        @foreach($requirements as $item)<li>{{ $item }}</li>@endforeach
    </ul>

    <section>
        <h3 class="font-semibold text-slate-800 border-b pb-2 mb-4">I. Personal Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div><label>First Name *</label><input name="first_name" value="{{ old('first_name', $user->first_name) }}" required class="w-full mt-1 rounded-lg border-slate-300"></div>
            <div><label>Middle Name</label><input name="middle_name" value="{{ old('middle_name', $user->middle_name) }}" class="w-full mt-1 rounded-lg border-slate-300"></div>
            <div><label>Last Name *</label><input name="last_name" value="{{ old('last_name', $user->last_name) }}" required class="w-full mt-1 rounded-lg border-slate-300"></div>
            <div><label>Suffix</label><input name="suffix" value="{{ old('suffix', $user->suffix) }}" placeholder="Jr., Sr." class="w-full mt-1 rounded-lg border-slate-300"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
            <div>
                <label>Age *</label>
                <input type="text" value="{{ $age ?? '—' }}" readonly class="w-full mt-1 rounded-lg border-slate-300 bg-slate-50">
                @error('age')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label>Sex *</label>
                <select name="gender" required class="w-full mt-1 rounded-lg border-slate-300">
                    @foreach($genders as $g)<option value="{{ $g }}" @selected(old('gender', $user->gender) === $g)>{{ $g }}</option>@endforeach
                </select>
            </div>
            <div>
                <label>Civil Status *</label>
                <select name="civil_status" required class="w-full mt-1 rounded-lg border-slate-300">
                    @foreach($civilStatuses as $s)<option value="{{ $s }}" @selected(old('civil_status') === $s)>{{ $s }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div><label>Place of Birth *</label><input name="place_of_birth" value="{{ old('place_of_birth') }}" required placeholder="City/Municipality, Province" class="w-full mt-1 rounded-lg border-slate-300"></div>
            <div><label>PhilSys National ID No.</label><input name="philsys_id" value="{{ old('philsys_id', $user->philsys_id) }}" class="w-full mt-1 rounded-lg border-slate-300"></div>
        </div>
    </section>

    <section>
        <h3 class="font-semibold text-slate-800 border-b pb-2 mb-4">II. Barangay Residency</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label>Purok / Sitio</label>
                <select name="purok_id" class="w-full mt-1 rounded-lg border-slate-300">
                    <option value="">Select purok...</option>
                    @foreach($puroks as $p)<option value="{{ $p->purok_id }}" @selected(old('purok_id') == $p->purok_id)>{{ $p->name }}</option>@endforeach
                </select>
            </div>
            <div><label>Years of Residency in Barangay *</label><input type="number" name="years_of_residency" min="0" max="100" value="{{ old('years_of_residency', 1) }}" required class="w-full mt-1 rounded-lg border-slate-300"></div>
            <div class="md:col-span-2"><label>Street / House No. *</label><input name="street_address" value="{{ old('street_address') }}" required class="w-full mt-1 rounded-lg border-slate-300"></div>
            <div><label>Barangay</label><input value="Brgy. {{ $user->barangay?->name }}" readonly class="w-full mt-1 rounded-lg border-slate-300 bg-slate-50"></div>
            <div><label>City</label><input value="Bago City, Negros Occidental 6101" readonly class="w-full mt-1 rounded-lg border-slate-300 bg-slate-50"></div>
        </div>
    </section>

    <section>
        <h3 class="font-semibold text-slate-800 border-b pb-2 mb-4">III. Contact</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label>Mobile Number *</label><input name="mobile_number" value="{{ old('mobile_number', $user->phone_number) }}" required class="w-full mt-1 rounded-lg border-slate-300"></div>
            <div><label>Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full mt-1 rounded-lg border-slate-300"></div>
        </div>
    </section>

    <section>
        <h3 class="font-semibold text-slate-800 border-b pb-2 mb-4">IV. Educational Background</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label>Highest Educational Attainment *</label>
                <select name="education_level" required class="w-full mt-1 rounded-lg border-slate-300">
                    <option value="">Select...</option>
                    @foreach($educationLevels as $level)<option value="{{ $level }}" @selected(old('education_level') === $level)>{{ $level }}</option>@endforeach
                </select>
            </div>
            <div><label>School / Institution *</label><input name="school_name" value="{{ old('school_name') }}" required class="w-full mt-1 rounded-lg border-slate-300"></div>
            <div><label>Course / Strand</label><input name="course_or_strand" value="{{ old('course_or_strand') }}" class="w-full mt-1 rounded-lg border-slate-300"></div>
            <div><label>Year Graduated</label><input type="number" name="year_graduated" min="1950" max="{{ date('Y') }}" value="{{ old('year_graduated') }}" class="w-full mt-1 rounded-lg border-slate-300"></div>
            <div class="md:col-span-2"><label>Skills (comma separated)</label><input name="skills_input" value="{{ old('skills_input') }}" placeholder="Communication, MS Office, Customer Service" class="w-full mt-1 rounded-lg border-slate-300"></div>
            <div class="md:col-span-2"><label>Certifications / Trainings</label><textarea name="certifications_trainings" rows="2" class="w-full mt-1 rounded-lg border-slate-300">{{ old('certifications_trainings') }}</textarea></div>
            <div class="md:col-span-2"><label>OJT / Volunteer Experience</label><textarea name="work_experience" rows="2" class="w-full mt-1 rounded-lg border-slate-300">{{ old('work_experience') }}</textarea></div>
        </div>
    </section>

    <section>
        <h3 class="font-semibold text-slate-800 border-b pb-2 mb-4">V. Purpose of Certification</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label>Purpose *</label>
                <select name="purpose_of_certification" required class="w-full mt-1 rounded-lg border-slate-300">
                    @foreach($purposes as $p)<option value="{{ $p }}" @selected(old('purpose_of_certification') === $p)>{{ $p }}</option>@endforeach
                </select>
            </div>
            <div><label>Target Employer / Industry</label><input name="target_employer_or_industry" value="{{ old('target_employer_or_industry') }}" class="w-full mt-1 rounded-lg border-slate-300"></div>
        </div>
    </section>

    <section>
        <h3 class="font-semibold text-slate-800 border-b pb-2 mb-4">VI. Valid ID</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label>ID Type *</label>
                <select name="valid_id_type" required class="w-full mt-1 rounded-lg border-slate-300">
                    @foreach($validIdTypes as $id)<option value="{{ $id }}" @selected(old('valid_id_type') === $id)>{{ $id }}</option>@endforeach
                </select>
            </div>
            <div><label>ID Number</label><input name="valid_id_number" value="{{ old('valid_id_number') }}" class="w-full mt-1 rounded-lg border-slate-300"></div>
        </div>
    </section>

    <section>
        <h3 class="font-semibold text-slate-800 border-b pb-2 mb-4">VII. Documentary Requirements</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            @foreach($requiredDocuments as $field => $label)
            <label class="flex items-center gap-2"><input type="checkbox" name="{{ $field }}" value="1" @checked(old($field)) class="rounded text-brand-600">{{ $label }}</label>
            @endforeach
            @foreach($optionalDocuments as $field => $label)
            <label class="flex items-center gap-2 text-slate-600"><input type="checkbox" name="{{ $field }}" value="1" @checked(old($field)) class="rounded text-brand-600">{{ $label }}</label>
            @endforeach
        </div>
    </section>

    <section class="space-y-2">
        <label class="flex items-start gap-2"><input type="checkbox" name="is_first_time_jobseeker" value="1" required @checked(old('is_first_time_jobseeker', true)) class="mt-1 rounded text-brand-600"> I certify under RA 11261 that I am a first-time job seeker and have never been employed.</label>
        <label class="flex items-start gap-2"><input type="checkbox" name="never_employed_certified" value="1" required @checked(old('never_employed_certified', true)) class="mt-1 rounded text-brand-600"> I certify that I have never been employed locally or abroad.</label>
    </section>

    <div><label>Additional Remarks</label><textarea name="additional_details" rows="2" class="w-full mt-1 rounded-lg border-slate-300">{{ old('additional_details') }}</textarea></div>

    <button type="submit" class="bg-brand-600 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-brand-700">Submit Application &amp; Compute ATS Score</button>
</form>
@endsection
