<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_requests', function (Blueprint $table) {
            $table->id('request_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('barangay_id');
            $table->unsignedBigInteger('household_member_id')->nullable();
            $table->enum('document_type', [
                'Barangay Clearance',
                'Certificate of Residency',
                'Indigency',
                'First Time Job Seeker',
                'Other',
            ]);
            $table->text('purpose')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            $table->text('remarks')->nullable();
            $table->text('additional_info')->nullable();
            $table->json('form_data')->nullable();
            $table->decimal('ats_score', 5, 2)->nullable();
            $table->json('ats_breakdown')->nullable();
            $table->string('ats_recommendation', 50)->nullable();
            $table->timestamp('request_date')->useCurrent();
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('user_id');
            $table->index('barangay_id');
            $table->index('status');
            $table->index('request_date');

            $table->foreign('user_id')->references('user_id')->on('ac_users')->cascadeOnDelete();
            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays')->restrictOnDelete();
            $table->foreign('processed_by')->references('user_id')->on('ac_users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_requests');
    }
};
