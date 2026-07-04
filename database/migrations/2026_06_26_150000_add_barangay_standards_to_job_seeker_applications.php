<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_seeker_applications', function (Blueprint $table) {
            $columns = [
                'reference_number' => fn () => $table->string('reference_number', 30)->nullable()->unique()->after('barangay_id'),
                'resident_code' => fn () => $table->string('resident_code', 20)->nullable()->after('reference_number'),
                'suffix' => fn () => $table->string('suffix', 20)->nullable()->after('last_name'),
                'gender' => fn () => $table->enum('gender', ['Male', 'Female', 'Other'])->nullable()->after('birthdate'),
                'civil_status' => fn () => $table->enum('civil_status', ['Single', 'Married', 'Widowed', 'Separated', 'Divorced'])->default('Single')->after('gender'),
                'citizenship' => fn () => $table->string('citizenship', 50)->default('Filipino')->after('civil_status'),
                'place_of_birth' => fn () => $table->string('place_of_birth', 150)->nullable()->after('citizenship'),
                'philsys_id' => fn () => $table->string('philsys_id', 50)->nullable()->after('place_of_birth'),
                'purok_id' => fn () => $table->unsignedInteger('purok_id')->nullable()->after('philsys_id'),
                'purok_name' => fn () => $table->string('purok_name', 100)->nullable()->after('purok_id'),
                'street_address' => fn () => $table->string('street_address', 255)->nullable()->after('purok_name'),
                'city_municipality' => fn () => $table->string('city_municipality', 100)->default('Bago City')->after('street_address'),
                'province' => fn () => $table->string('province', 100)->default('Negros Occidental')->after('city_municipality'),
                'zip_code' => fn () => $table->string('zip_code', 10)->default('6101')->after('province'),
                'years_of_residency' => fn () => $table->unsignedTinyInteger('years_of_residency')->nullable()->after('zip_code'),
                'mobile_number' => fn () => $table->string('mobile_number', 20)->nullable()->after('years_of_residency'),
                'email' => fn () => $table->string('email', 100)->nullable()->after('mobile_number'),
                'school_name' => fn () => $table->string('school_name', 200)->nullable()->after('education_level'),
                'course_or_strand' => fn () => $table->string('course_or_strand', 150)->nullable()->after('school_name'),
                'year_graduated' => fn () => $table->unsignedSmallInteger('year_graduated')->nullable()->after('course_or_strand'),
                'certifications_trainings' => fn () => $table->text('certifications_trainings')->nullable()->after('work_experience'),
                'purpose_of_certification' => fn () => $table->string('purpose_of_certification', 80)->default('Local Employment')->after('is_first_time_jobseeker'),
                'target_employer_or_industry' => fn () => $table->string('target_employer_or_industry', 200)->nullable()->after('purpose_of_certification'),
                'never_employed_certified' => fn () => $table->boolean('never_employed_certified')->default(false)->after('target_employer_or_industry'),
                'valid_id_type' => fn () => $table->string('valid_id_type', 80)->nullable()->after('never_employed_certified'),
                'valid_id_number' => fn () => $table->string('valid_id_number', 50)->nullable()->after('valid_id_type'),
                'has_proof_of_residency' => fn () => $table->boolean('has_proof_of_residency')->default(false)->after('has_birth_certificate'),
                'certification_number' => fn () => $table->string('certification_number', 50)->nullable()->after('status'),
                'issued_at' => fn () => $table->date('issued_at')->nullable()->after('certification_number'),
                'valid_until' => fn () => $table->date('valid_until')->nullable()->after('issued_at'),
            ];

            foreach ($columns as $name => $callback) {
                if (! Schema::hasColumn('job_seeker_applications', $name)) {
                    $callback();
                }
            }
        });
    }

    public function down(): void
    {
        // Intentionally left empty — columns shared with production data.
    }
};
