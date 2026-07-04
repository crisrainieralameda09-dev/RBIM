<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('document_requests')
            ->where('document_type', 'Certificate of Residency')
            ->update(['document_type' => 'Residency Certification']);

        DB::table('document_requests')
            ->where('document_type', 'Indigency')
            ->update(['document_type' => 'Indigency Certification']);

        DB::table('document_requests')
            ->whereIn('document_type', ['First Time Job Seeker', 'Other'])
            ->update(['document_type' => 'Barangay Clearance']);

        DB::statement("ALTER TABLE document_requests MODIFY document_type ENUM(
            'Barangay Clearance',
            'Indigency Certification',
            'Residency Certification',
            'Business Permit',
            'Death Certificate'
        ) NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE document_requests MODIFY document_type ENUM(
            'Barangay Clearance',
            'Certificate of Residency',
            'Indigency',
            'First Time Job Seeker',
            'Other'
        ) NOT NULL");
    }
};
