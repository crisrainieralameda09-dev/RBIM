<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('record_transfers', function (Blueprint $table) {
            $table->id('transfer_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('from_barangay_id');
            $table->unsignedInteger('to_barangay_id');
            $table->text('reason');
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            $table->unsignedBigInteger('requested_by');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->text('admin_remarks')->nullable();
            $table->json('records_snapshot')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('status');
            $table->index('from_barangay_id');
            $table->index('to_barangay_id');

            $table->foreign('user_id')->references('user_id')->on('ac_users')->cascadeOnDelete();
            $table->foreign('from_barangay_id')->references('barangay_id')->on('loc_barangays')->restrictOnDelete();
            $table->foreign('to_barangay_id')->references('barangay_id')->on('loc_barangays')->restrictOnDelete();
            $table->foreign('requested_by')->references('user_id')->on('ac_users')->restrictOnDelete();
            $table->foreign('approved_by')->references('user_id')->on('ac_users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('record_transfers');
    }
};
