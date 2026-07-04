<?php

namespace Database\Seeders;

use App\Models\JobSeekerApplication;
use App\Models\LocBarangay;
use App\Models\LocPurok;
use App\Services\AtsScoringService;
use App\Services\JobSeekerReferenceService;
use Illuminate\Database\Seeder;

class JobSeekerSampleSeeder extends Seeder
{
    public function run(): void
    {
        $ats = app(AtsScoringService::class);
        $refs = app(JobSeekerReferenceService::class);

        $barangays = LocBarangay::all();

        foreach ($barangays as $barangay) {
            for ($i = 1; $i <= 3; $i++) {
                LocPurok::firstOrCreate(
                    ['barangay_id' => $barangay->barangay_id, 'name' => 'Purok '.$i],
                    ['code' => 'P'.$i, 'is_active' => true]
                );
            }
        }

        $balingasag = LocBarangay::where('name', 'Balingasag')->first();
        if (! $balingasag) {
            return;
        }

        $resident = \App\Models\AcUser::where('username', 'resident.balingasag')->first();
        $purok = LocPurok::where('barangay_id', $balingasag->barangay_id)->first();

        if (! $resident || JobSeekerApplication::where('user_id', $resident->user_id)->exists()) {
            return;
        }

        $formData = [
            'education_level' => 'Senior High School Graduate',
            'school_name' => 'Bago City National High School',
            'year_graduated' => 2023,
            'skills' => ['Communication', 'Computer Literacy', 'Customer Service'],
            'work_experience' => 'School OJT at local sari-sari store, 80 hours.',
            'certifications_trainings' => 'TESDA NC II Bread and Pastry Production (ongoing)',
            'age' => 22,
            'years_of_residency' => 10,
            'is_first_time_jobseeker' => 'yes',
            'never_employed_certified' => true,
            'birth_certificate' => true,
            'valid_id' => true,
            'proof_of_residency' => true,
            'photo_2x2' => true,
        ];

        $atsResult = $ats->score($formData);

        JobSeekerApplication::create([
            'user_id' => $resident->user_id,
            'barangay_id' => $balingasag->barangay_id,
            'reference_number' => $refs->generate($balingasag),
            'resident_code' => $resident->resident_code,
            'first_name' => $resident->first_name,
            'middle_name' => $resident->middle_name,
            'last_name' => $resident->last_name,
            'age' => 22,
            'birthdate' => '2003-08-15',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'citizenship' => 'Filipino',
            'place_of_birth' => 'Bago City, Negros Occidental',
            'purok_id' => $purok?->purok_id,
            'purok_name' => $purok?->name,
            'street_address' => 'Purok Violetas, Sitio Riverside',
            'city_municipality' => 'Bago City',
            'province' => 'Negros Occidental',
            'zip_code' => '6101',
            'years_of_residency' => 10,
            'mobile_number' => $resident->phone_number,
            'email' => $resident->email,
            'education_level' => 'Senior High School Graduate',
            'school_name' => 'Bago City National High School',
            'course_or_strand' => 'General Academic Strand',
            'year_graduated' => 2023,
            'skills' => $formData['skills'],
            'work_experience' => $formData['work_experience'],
            'certifications_trainings' => $formData['certifications_trainings'],
            'purpose_of_certification' => 'Local Employment',
            'target_employer_or_industry' => 'Retail / BPO',
            'valid_id_type' => 'PhilSys National ID',
            'has_birth_certificate' => true,
            'has_valid_id' => true,
            'has_proof_of_residency' => true,
            'has_photo_2x2' => true,
            'is_first_time_jobseeker' => true,
            'never_employed_certified' => true,
            'additional_details' => 'Applying for first job after graduation.',
            'status' => 'pending',
            'applied_at' => now()->subDays(1),
            ...$atsResult,
        ]);
    }
}
