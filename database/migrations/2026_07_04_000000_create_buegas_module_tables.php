<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resident_profiles', function (Blueprint $table) {
            $table->id('profile_id');
            $table->unsignedBigInteger('user_id')->unique();
            $table->unsignedInteger('barangay_id');
            $table->string('address')->nullable();
            $table->string('house_number', 50)->nullable();
            $table->string('civil_status', 30)->nullable();
            $table->boolean('is_senior')->default(false);
            $table->string('senior_id', 50)->nullable();
            $table->boolean('is_pwd')->default(false);
            $table->string('pwd_id', 50)->nullable();
            $table->string('disability_type', 100)->nullable();
            $table->boolean('is_pregnant')->default(false);
            $table->date('pregnancy_due_date')->nullable();
            $table->date('last_menstrual_period')->nullable();
            $table->string('profile_picture')->nullable();
            $table->string('id_image')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('user_id')->on('ac_users')->cascadeOnDelete();
            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
        });

        Schema::create('household_members', function (Blueprint $table) {
            $table->id('member_id');
            $table->unsignedBigInteger('head_user_id');
            $table->unsignedInteger('barangay_id');
            $table->string('house_number', 50)->nullable();
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100);
            $table->date('birthdate')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable();
            $table->string('civil_status', 30)->nullable();
            $table->string('relationship', 50)->nullable();
            $table->string('password')->nullable();
            $table->string('personal_email', 100)->nullable();
            $table->boolean('email_verified')->default(false);
            $table->string('contact_number', 20)->nullable();
            $table->boolean('is_senior')->default(false);
            $table->boolean('is_pwd')->default(false);
            $table->boolean('is_pregnant')->default(false);
            $table->string('profile_picture')->nullable();
            $table->string('id_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('head_user_id')->references('user_id')->on('ac_users')->cascadeOnDelete();
            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id('announcement_id');
            $table->unsignedInteger('barangay_id');
            $table->unsignedBigInteger('posted_by');
            $table->string('title');
            $table->text('content');
            $table->string('image_path')->nullable();
            $table->string('category', 50)->default('general');
            $table->string('target_audience', 50)->default('all');
            $table->timestamp('posted_at')->useCurrent();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
            $table->foreign('posted_by')->references('user_id')->on('ac_users');
        });

        Schema::create('aid_distributions', function (Blueprint $table) {
            $table->id('aid_id');
            $table->unsignedInteger('barangay_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('distributed_by');
            $table->string('aid_type', 100);
            $table->string('quantity', 50)->nullable();
            $table->date('date_distributed');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
            $table->foreign('user_id')->references('user_id')->on('ac_users');
            $table->foreign('distributed_by')->references('user_id')->on('ac_users');
        });

        Schema::create('barangay_officials', function (Blueprint $table) {
            $table->id('official_id');
            $table->unsignedInteger('barangay_id');
            $table->string('name');
            $table->string('position');
            $table->string('official_type', 50)->default('official');
            $table->string('committee')->nullable();
            $table->string('photo_path')->nullable();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
        });

        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id('notification_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('barangay_id')->nullable();
            $table->string('type', 50)->default('info');
            $table->string('title')->nullable();
            $table->text('message');
            $table->string('link')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('ac_users')->cascadeOnDelete();
        });

        Schema::create('census_records', function (Blueprint $table) {
            $table->id('census_id');
            $table->unsignedInteger('barangay_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('household_member_id')->nullable();
            $table->string('house_number', 50)->nullable();
            $table->string('source', 30)->default('admin');
            $table->boolean('is_senior')->default(false);
            $table->boolean('is_pwd')->default(false);
            $table->boolean('is_pregnant')->default(false);
            $table->boolean('is_4ps')->default(false);
            $table->string('occupation')->nullable();
            $table->string('education_level')->nullable();
            $table->decimal('monthly_income', 12, 2)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
            $table->foreign('user_id')->references('user_id')->on('ac_users')->nullOnDelete();
        });

        Schema::create('pwd_verification_requests', function (Blueprint $table) {
            $table->id('request_id');
            $table->unsignedInteger('barangay_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('household_member_id')->nullable();
            $table->string('pwd_id_number', 50)->nullable();
            $table->string('disability_type', 100);
            $table->enum('status', ['pending', 'approved', 'rejected', 'expired'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
            $table->foreign('user_id')->references('user_id')->on('ac_users');
        });

        Schema::create('pregnancy_validations', function (Blueprint $table) {
            $table->id('validation_id');
            $table->unsignedInteger('barangay_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('household_member_id')->nullable();
            $table->string('request_type', 30)->default('pregnancy');
            $table->date('last_menstrual_period')->nullable();
            $table->date('expected_due_date')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->unsignedBigInteger('validated_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
        });

        Schema::create('health_profiles', function (Blueprint $table) {
            $table->id('health_profile_id');
            $table->unsignedInteger('barangay_id');
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('blood_type', 10)->nullable();
            $table->string('height', 20)->nullable();
            $table->string('weight', 20)->nullable();
            $table->string('blood_pressure', 20)->nullable();
            $table->text('allergies')->nullable();
            $table->text('medications')->nullable();
            $table->text('medical_history')->nullable();
            $table->text('chronic_diseases')->nullable();
            $table->text('disability_details')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
            $table->foreign('user_id')->references('user_id')->on('ac_users');
        });

        Schema::create('appointment_slots', function (Blueprint $table) {
            $table->id('slot_id');
            $table->unsignedInteger('barangay_id');
            $table->unsignedBigInteger('healthworker_id');
            $table->date('slot_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedSmallInteger('max_bookings')->default(1);
            $table->string('appointment_type', 50)->default('general');
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
            $table->foreign('healthworker_id')->references('user_id')->on('ac_users');
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id('appointment_id');
            $table->unsignedInteger('barangay_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('slot_id')->nullable();
            $table->unsignedBigInteger('healthworker_id')->nullable();
            $table->string('appointment_type', 50)->default('general');
            $table->date('scheduled_date');
            $table->time('scheduled_time')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled', 'no_show'])->default('pending');
            $table->string('reference_number', 30)->nullable();
            $table->string('contact_number', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
            $table->foreign('user_id')->references('user_id')->on('ac_users');
            $table->foreign('slot_id')->references('slot_id')->on('appointment_slots')->nullOnDelete();
        });

        Schema::create('barangay_chat_messages', function (Blueprint $table) {
            $table->id('message_id');
            $table->unsignedInteger('barangay_id');
            $table->unsignedBigInteger('sender_id');
            $table->unsignedBigInteger('recipient_id')->nullable();
            $table->enum('sender_role', ['admin', 'resident', 'healthworker']);
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
            $table->foreign('sender_id')->references('user_id')->on('ac_users');
        });

        Schema::create('job_postings', function (Blueprint $table) {
            $table->id('job_id');
            $table->unsignedInteger('barangay_id');
            $table->unsignedBigInteger('posted_by');
            $table->string('title');
            $table->string('company')->nullable();
            $table->string('job_type', 50)->nullable();
            $table->string('category', 50)->nullable();
            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->string('salary_range', 100)->nullable();
            $table->string('location')->nullable();
            $table->date('deadline')->nullable();
            $table->unsignedSmallInteger('slots')->default(1);
            $table->enum('status', ['active', 'closed', 'draft'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays');
            $table->foreign('posted_by')->references('user_id')->on('ac_users');
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->id('setting_id');
            $table->unsignedInteger('barangay_id')->nullable();
            $table->string('key');
            $table->text('value')->nullable();
            $table->timestamps();

            $table->unique(['barangay_id', 'key']);
            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('job_postings');
        Schema::dropIfExists('barangay_chat_messages');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('appointment_slots');
        Schema::dropIfExists('health_profiles');
        Schema::dropIfExists('pregnancy_validations');
        Schema::dropIfExists('pwd_verification_requests');
        Schema::dropIfExists('census_records');
        Schema::dropIfExists('app_notifications');
        Schema::dropIfExists('barangay_officials');
        Schema::dropIfExists('aid_distributions');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('household_members');
        Schema::dropIfExists('resident_profiles');
    }
};
