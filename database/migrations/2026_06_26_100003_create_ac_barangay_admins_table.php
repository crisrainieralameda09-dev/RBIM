<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ac_barangay_admins', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('barangay_id');
            $table->timestamps();

            $table->unique(['user_id', 'barangay_id'], 'uq_brgy_admin');
            $table->foreign('user_id')->references('user_id')->on('ac_users')->cascadeOnDelete();
            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ac_barangay_admins');
    }
};
