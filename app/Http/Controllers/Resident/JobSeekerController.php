<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\JobSeekerApplication;
use App\Models\LocPurok;
use App\Services\AtsScoringService;
use App\Services\AuditLogService;
use App\Services\JobSeekerReferenceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JobSeekerController extends Controller
{
    public function index(Request $request)
    {
        return view('resident.job-seekers.index', [
            'applications' => JobSeekerApplication::where('user_id', $request->user()->user_id)
                ->with('barangay')
                ->latest('applied_at')
                ->paginate(10),
        ]);
    }

    public function create()
    {
        $user = auth()->user()->load('barangay');
        $birthdate = $user->date_of_birth;
        $age = $birthdate ? Carbon::parse($birthdate)->age : null;

        $puroks = LocPurok::where('barangay_id', $user->barangay_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('resident.job-seekers.create', [
            'user' => $user,
            'puroks' => $puroks,
            'educationLevels' => config('job_seeker.education_levels'),
            'civilStatuses' => config('job_seeker.civil_statuses'),
            'genders' => config('job_seeker.genders'),
            'purposes' => config('job_seeker.purposes'),
            'validIdTypes' => config('job_seeker.valid_id_types'),
            'requiredDocuments' => config('job_seeker.required_documents'),
            'optionalDocuments' => config('job_seeker.optional_documents'),
            'requirements' => config('job_seeker.requirements'),
            'legalBasis' => config('job_seeker.legal_basis'),
            'age' => $age,
            'birthdate' => $birthdate?->format('Y-m-d'),
        ]);
    }

    public function store(Request $request, AtsScoringService $ats, JobSeekerReferenceService $refs)
    {
        $user = $request->user()->load('barangay');
        $birthdate = $user->date_of_birth?->format('Y-m-d');
        $age = $user->date_of_birth ? Carbon::parse($user->date_of_birth)->age : null;

        if ($age === null) {
            return back()->withInput()->withErrors(['age' => 'Birthdate must be on your resident profile. Contact your barangay office.']);
        }

        if ($age < 18) {
            return back()->withInput()->withErrors(['age' => 'Applicant must be at least 18 years old.']);
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'gender' => ['required', Rule::in(config('job_seeker.genders'))],
            'civil_status' => ['required', Rule::in(config('job_seeker.civil_statuses'))],
            'place_of_birth' => ['required', 'string', 'max:150'],
            'philsys_id' => ['nullable', 'string', 'max:50'],
            'purok_id' => ['nullable', 'exists:loc_puroks,purok_id'],
            'purok_name' => ['nullable', 'string', 'max:100'],
            'street_address' => ['required', 'string', 'max:255'],
            'years_of_residency' => ['required', 'integer', 'min:0', 'max:100'],
            'mobile_number' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'education_level' => ['required', Rule::in(config('job_seeker.education_levels'))],
            'school_name' => ['required', 'string', 'max:200'],
            'course_or_strand' => ['nullable', 'string', 'max:150'],
            'year_graduated' => ['nullable', 'integer', 'min:1950', 'max:'.date('Y')],
            'skills_input' => ['nullable', 'string', 'max:500'],
            'work_experience' => ['nullable', 'string', 'max:2000'],
            'certifications_trainings' => ['nullable', 'string', 'max:2000'],
            'purpose_of_certification' => ['required', Rule::in(config('job_seeker.purposes'))],
            'target_employer_or_industry' => ['nullable', 'string', 'max:200'],
            'valid_id_type' => ['required', Rule::in(config('job_seeker.valid_id_types'))],
            'valid_id_number' => ['nullable', 'string', 'max:50'],
            'additional_details' => ['nullable', 'string', 'max:2000'],
            'is_first_time_jobseeker' => ['accepted'],
            'never_employed_certified' => ['accepted'],
        ]);

        $purokName = $validated['purok_name'] ?? null;
        if (! empty($validated['purok_id'])) {
            $purokName = LocPurok::find($validated['purok_id'])?->name ?? $purokName;
        }

        $skills = $request->filled('skills_input')
            ? array_map('trim', explode(',', $request->input('skills_input')))
            : [];

        $atsPayload = [
            'education_level' => $validated['education_level'],
            'school_name' => $validated['school_name'],
            'year_graduated' => $validated['year_graduated'] ?? null,
            'skills' => $skills,
            'work_experience' => $validated['work_experience'] ?? '',
            'certifications_trainings' => $validated['certifications_trainings'] ?? '',
            'age' => $age,
            'years_of_residency' => $validated['years_of_residency'],
            'is_first_time_jobseeker' => 'yes',
            'never_employed_certified' => $request->has('never_employed_certified'),
            'birth_certificate' => $request->boolean('has_birth_certificate'),
            'valid_id' => $request->boolean('has_valid_id'),
            'proof_of_residency' => $request->boolean('has_proof_of_residency'),
            'photo_2x2' => $request->boolean('has_photo_2x2'),
        ];

        $atsResult = $ats->score($atsPayload);

        $application = JobSeekerApplication::create([
            'user_id' => $user->user_id,
            'barangay_id' => $user->barangay_id,
            'reference_number' => $refs->generate($user->barangay),
            'resident_code' => $user->resident_code,
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'] ?? null,
            'last_name' => $validated['last_name'],
            'suffix' => $validated['suffix'] ?? null,
            'age' => $age,
            'birthdate' => $birthdate,
            'gender' => $validated['gender'],
            'civil_status' => $validated['civil_status'],
            'citizenship' => 'Filipino',
            'place_of_birth' => $validated['place_of_birth'],
            'philsys_id' => $validated['philsys_id'] ?? $user->philsys_id,
            'purok_id' => $validated['purok_id'] ?? null,
            'purok_name' => $purokName,
            'street_address' => $validated['street_address'],
            'city_municipality' => 'Bago City',
            'province' => 'Negros Occidental',
            'zip_code' => '6101',
            'years_of_residency' => $validated['years_of_residency'],
            'mobile_number' => $validated['mobile_number'],
            'email' => $validated['email'] ?? $user->email,
            'education_level' => $validated['education_level'],
            'school_name' => $validated['school_name'],
            'course_or_strand' => $validated['course_or_strand'] ?? null,
            'year_graduated' => $validated['year_graduated'] ?? null,
            'skills' => $skills,
            'work_experience' => $validated['work_experience'] ?? null,
            'certifications_trainings' => $validated['certifications_trainings'] ?? null,
            'purpose_of_certification' => $validated['purpose_of_certification'],
            'target_employer_or_industry' => $validated['target_employer_or_industry'] ?? null,
            'valid_id_type' => $validated['valid_id_type'],
            'valid_id_number' => $validated['valid_id_number'] ?? null,
            'has_birth_certificate' => $request->boolean('has_birth_certificate'),
            'has_valid_id' => $request->boolean('has_valid_id'),
            'has_proof_of_residency' => $request->boolean('has_proof_of_residency'),
            'has_barangay_clearance' => $request->boolean('has_barangay_clearance'),
            'has_photo_2x2' => $request->boolean('has_photo_2x2'),
            'is_first_time_jobseeker' => true,
            'never_employed_certified' => $request->has('never_employed_certified'),
            'additional_details' => $validated['additional_details'] ?? null,
            'status' => 'pending',
            'applied_at' => now(),
            ...$atsResult,
        ]);

        AuditLogService::log('job_seeker_submitted', 'job_seeker', $user->barangay_id, [
            'application_id' => $application->application_id,
            'reference_number' => $application->reference_number,
            'ats_score' => $application->ats_score,
        ]);

        return redirect()->route('resident.job-seekers.show', $application)
            ->with('success', 'Barangay job seeker application submitted. Reference: '.$application->reference_number);
    }

    public function show(Request $request, JobSeekerApplication $jobSeeker)
    {
        if ($jobSeeker->user_id !== $request->user()->user_id) {
            abort(403);
        }

        return view('resident.job-seekers.show', [
            'application' => $jobSeeker->load(['barangay', 'purok']),
        ]);
    }
}
