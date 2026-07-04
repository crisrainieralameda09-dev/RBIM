<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('summons_reports', function (Blueprint $table) {
            $table->id('report_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('barangay_id');
            $table->string('reference_number', 50)->nullable();
            $table->string('barangay_case_number', 50)->nullable();
            $table->string('criminal_case_number', 100)->nullable();
            $table->string('complainant_name', 255)->nullable();
            $table->text('complainant_address')->nullable();
            $table->string('complainant_contact', 100)->nullable();
            $table->enum('report_type', [
                'Summon', 'Mediation Request', 'Settlement Follow-up', 'Incident',
                'Noise Complaint', 'Property Dispute', 'Debt Collection', 'Physical Injury',
                'Oral Defamation', 'Threat', 'Trespassing', 'Damage to Property',
                'Harassment', 'Family Dispute', 'Neighbor Dispute', 'Business Dispute', 'Other Concern',
            ]);
            $table->string('complaint_type', 255)->nullable();
            $table->text('description');
            $table->text('complaint_description')->nullable();
            $table->text('requested_relief')->nullable();
            $table->string('respondent_name', 255)->nullable();
            $table->text('respondent_address')->nullable();
            $table->string('respondent_contact', 100)->nullable();
            $table->date('incident_date');
            $table->date('date_made')->nullable();
            $table->date('date_filed')->nullable();
            $table->string('barangay_official', 255)->nullable();
            $table->string('official_position', 100)->nullable();
            $table->text('lupon_members')->nullable();
            $table->dateTime('hearing_date')->nullable();
            $table->string('hearing_location', 255)->default('Barangay Hall');
            $table->decimal('settlement_amount', 10, 2)->nullable();
            $table->text('settlement_terms')->nullable();
            $table->text('case_notes')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->enum('urgency', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('status', [
                'new', 'for_mediation', 'summons_issued', 'mediation_scheduled', 'hearing_scheduled',
                'under_mediation', 'settled', 'no_settlement', 'certificate_issued', 'investigating',
                'resolved', 'dismissed', 'referred_to_court', 'closed',
            ])->default('new');
            $table->decimal('nlp_confidence', 3, 2)->nullable();
            $table->text('nlp_reasoning')->nullable();
            $table->dateTime('nlp_analysis_date')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('user_id');
            $table->index('barangay_id');
            $table->index('status');
            $table->index('urgency');
            $table->index('reference_number');

            $table->foreign('user_id')->references('user_id')->on('ac_users')->cascadeOnDelete();
            $table->foreign('barangay_id')->references('barangay_id')->on('loc_barangays')->restrictOnDelete();
            $table->foreign('processed_by')->references('user_id')->on('ac_users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('summons_reports');
    }
};
