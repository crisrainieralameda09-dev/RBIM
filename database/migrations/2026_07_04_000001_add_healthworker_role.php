<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! DB::table('ac_roles')->where('slug', 'healthworker')->exists()) {
            DB::table('ac_roles')->insert([
                'name' => 'Health Worker',
                'slug' => 'healthworker',
                'description' => 'Barangay health worker portal',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('ac_roles')->where('slug', 'healthworker')->delete();
    }
};
