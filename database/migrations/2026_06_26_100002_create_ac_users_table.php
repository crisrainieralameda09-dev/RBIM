<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ac_users', function (Blueprint $table) {
            $table->id('user_id');
            $table->unsignedTinyInteger('role_id');
            $table->unsignedInteger('barangay_id')->nullable();
            $table->string('resident_code', 20)->nullable();
            $table->string('philsys_id', 50)->nullable();
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100);
            $table->string('suffix', 20)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable();
            $table->string('email', 100)->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->boolean('is_email_verified')->default(false);
            $table->boolean('is_phone_verified')->default(false);
            $table->string('username', 100)->nullable();
            $table->string('password', 255)->nullable();
            $table->rememberToken();
            $table->string('session_token', 255)->nullable();
            $table->enum('user_type', ['staff', 'resident', 'non_resident', 'minor'])->default('staff');
            $table->enum('status', ['pending', 'active', 'suspended', 'rejected'])->default('pending');
            $table->unsignedBigInteger('minor_managed_by')->nullable();
            $table->enum('minor_approval_status', ['pending', 'approved', 'rejected'])->nullable();
            $table->boolean('minor_pii_locked')->default(false);
            $table->unsignedBigInteger('minor_approved_by')->nullable();
            $table->timestamp('minor_approved_at')->nullable();
            $table->text('minor_review_remarks')->nullable();
            $table->timestamp('last_login')->nullable();
            $table->timestamps();

            $table->unique('email', 'uq_user_email');
            $table->unique('philsys_id', 'uq_user_philsys');
            $table->unique('resident_code', 'uq_user_resident_code');
            $table->index('role_id', 'idx_user_role');
            $table->index('barangay_id', 'idx_user_barangay');
            $table->index('last_name', 'idx_user_lastname');

            $table->foreign('role_id')->references('role_id')->on('ac_roles')->cascadeOnUpdate();
            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('minor_managed_by')->references('user_id')->on('ac_users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ac_users');
    }
};
