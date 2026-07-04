<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loc_regions', function (Blueprint $table) {
            $table->tinyIncrements('region_id');
            $table->string('code', 10)->nullable();
            $table->string('name', 100);
            $table->string('abbreviation', 20)->nullable();
            $table->timestamps();
        });

        Schema::create('loc_provinces', function (Blueprint $table) {
            $table->smallIncrements('province_id');
            $table->unsignedTinyInteger('region_id');
            $table->string('code', 20)->nullable();
            $table->string('name', 100);
            $table->timestamps();

            $table->foreign('region_id')->references('region_id')->on('loc_regions')->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::create('loc_cities', function (Blueprint $table) {
            $table->smallIncrements('city_id');
            $table->unsignedSmallInteger('province_id');
            $table->string('code', 20)->nullable();
            $table->string('name', 100);
            $table->string('zip_code', 10)->nullable();
            $table->timestamps();

            $table->foreign('province_id')->references('province_id')->on('loc_provinces')->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::create('loc_barangays', function (Blueprint $table) {
            $table->increments('barangay_id');
            $table->unsignedSmallInteger('city_id')->default(1);
            $table->string('code', 10)->nullable();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('contact_email', 100)->nullable();
            $table->string('contact_phone', 20)->nullable();
            $table->string('barangay_captain', 150)->nullable();
            $table->string('captain_signature_path', 255)->nullable();
            $table->unsignedInteger('total_population')->default(0);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('evacuation_needed')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('code', 'uq_barangay_code');
            $table->foreign('city_id')->references('city_id')->on('loc_cities')->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::create('loc_puroks', function (Blueprint $table) {
            $table->increments('purok_id');
            $table->unsignedInteger('barangay_id');
            $table->string('code', 20)->nullable();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('purok_leader', 150)->nullable();
            $table->string('pickup_point_name', 200)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays')->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loc_puroks');
        Schema::dropIfExists('loc_barangays');
        Schema::dropIfExists('loc_cities');
        Schema::dropIfExists('loc_provinces');
        Schema::dropIfExists('loc_regions');
    }
};
