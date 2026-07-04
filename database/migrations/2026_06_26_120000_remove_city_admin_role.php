<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $cityAdminRole = DB::table('ac_roles')->where('slug', 'city_admin')->first();

        if ($cityAdminRole) {
            DB::table('ac_users')->where('role_id', $cityAdminRole->role_id)->delete();
            DB::table('ac_roles')->where('role_id', $cityAdminRole->role_id)->delete();
        }
    }

    public function down(): void
    {
        // Not restored — barangay admins are the only admin role.
    }
};
