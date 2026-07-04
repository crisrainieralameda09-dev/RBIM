<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_seeker_applications', function (Blueprint $table) {
            $table->id('application_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('barangay_id');
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100);
            $table->unsignedTinyInteger('age');
            $table->date('birthdate')->nullable();
            $table->string('education_level', 100);
            $table->json('skills')->nullable();
            $table->text('work_experience')->nullable();
            $table->boolean('has_birth_certificate')->default(false);
            $table->boolean('has_valid_id')->default(false);
            $table->boolean('has_barangay_clearance')->default(false);
            $table->boolean('has_photo_2x2')->default(false);
            $table->boolean('is_first_time_jobseeker')->default(true);
            $table->text('additional_details')->nullable();
            $table->decimal('ats_score', 5, 2)->nullable();
            $table->json('ats_breakdown')->nullable();
            $table->string('ats_recommendation', 50)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->timestamp('applied_at')->useCurrent();
            $table->softDeletes();
            $table->timestamps();

            $table->index('user_id');
            $table->index('barangay_id');
            $table->index('status');
            $table->index('ats_score');

            $table->foreign('user_id')->references('user_id')->on('ac_users')->cascadeOnDelete();
            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays')->restrictOnDelete();
            $table->foreign('processed_by')->references('user_id')->on('ac_users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_seeker_applications');
    }
};
