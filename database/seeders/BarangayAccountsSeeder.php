<?php

namespace Database\Seeders;

use App\Models\AcBarangayAdmin;
use App\Models\AcRole;
use App\Models\AcUser;
use App\Models\LocBarangay;
use App\Support\BarangayAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BarangayAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = AcRole::firstOrCreate(
            ['slug' => 'barangay_admin'],
            ['name' => 'Barangay Administrator', 'description' => 'Barangay-scoped administrator', 'is_active' => true]
        );

        $residentRole = AcRole::firstOrCreate(
            ['slug' => 'resident'],
            ['name' => 'Resident', 'description' => 'Barangay resident portal', 'is_active' => true]
        );

        $barangays = LocBarangay::orderBy('barangay_id')->get();

        if ($barangays->isEmpty()) {
            $this->command?->warn('No barangays found. Run EservicesSeeder first.');

            return;
        }

        foreach ($barangays as $barangay) {
            $username = BarangayAccount::adminUsername($barangay->name);

            $admin = AcUser::updateOrCreate(
                ['username' => $username],
                [
                    'role_id' => $adminRole->role_id,
                    'barangay_id' => $barangay->barangay_id,
                    'first_name' => $barangay->name,
                    'last_name' => 'Admin',
                    'email' => BarangayAccount::adminEmail($barangay->name),
                    'password' => Hash::make('password'),
                    'user_type' => 'staff',
                    'status' => 'active',
                ]
            );

            AcBarangayAdmin::updateOrCreate(
                ['user_id' => $admin->user_id, 'barangay_id' => $barangay->barangay_id],
                []
            );

            AcUser::updateOrCreate(
                ['username' => BarangayAccount::residentUsername($barangay->name)],
                [
                    'role_id' => $residentRole->role_id,
                    'barangay_id' => $barangay->barangay_id,
                    'resident_code' => 'BGO26'.str_pad((string) $barangay->barangay_id, 4, '0', STR_PAD_LEFT),
                    'first_name' => 'Juan',
                    'last_name' => 'Dela Cruz',
                    'email' => BarangayAccount::residentUsername($barangay->name).'@example.com',
                    'password' => Hash::make('password'),
                    'user_type' => 'resident',
                    'status' => 'active',
                    'date_of_birth' => '1995-06-15',
                    'gender' => 'Male',
                    'phone_number' => '0917'.str_pad((string) $barangay->barangay_id, 7, '0', STR_PAD_LEFT),
                ]
            );
        }

        $this->command?->info('Ensured '.$barangays->count().' barangay admin + resident accounts.');
    }
}
