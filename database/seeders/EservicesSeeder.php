<?php

namespace Database\Seeders;

use App\Models\AcBarangayAdmin;
use App\Models\AcRole;
use App\Models\AcUser;
use App\Models\LocBarangay;
use App\Models\LocCity;
use App\Models\LocProvince;
use App\Models\LocRegion;
use App\Support\BarangayAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EservicesSeeder extends Seeder
{
    public function run(): void
    {
        $brgyAdminRole = AcRole::create([
            'name' => 'Barangay Administrator',
            'slug' => 'barangay_admin',
            'description' => 'Manages e-service requests for assigned barangay',
        ]);

        $residentRole = AcRole::create([
            'name' => 'Resident',
            'slug' => 'resident',
            'description' => 'Barangay resident / citizen portal',
        ]);

        $healthWorkerRole = AcRole::where('slug', 'healthworker')->first()
            ?? AcRole::create([
                'name' => 'Health Worker',
                'slug' => 'healthworker',
                'description' => 'Barangay health worker portal',
            ]);

        LocRegion::create(['code' => 'VI', 'name' => 'Western Visayas', 'abbreviation' => 'Region VI']);
        LocProvince::create(['region_id' => 1, 'code' => 'NEG-OCC', 'name' => 'Negros Occidental']);
        LocCity::create(['province_id' => 1, 'code' => 'BAGO-CITY', 'name' => 'Bago City', 'zip_code' => '6101']);

        $barangays = BarangayAccount::barangayNames();

        foreach ($barangays as $index => $name) {
            LocBarangay::create([
                'city_id' => 1,
                'code' => 'BRGY-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'name' => $name,
                'barangay_captain' => 'Barangay Captain of '.$name,
                'is_active' => true,
            ]);
        }

        $allBarangays = LocBarangay::orderBy('barangay_id')->get();

        foreach ($allBarangays as $barangay) {
            $slug = BarangayAccount::slug($barangay->name);

            $admin = AcUser::create([
                'role_id' => $brgyAdminRole->role_id,
                'barangay_id' => $barangay->barangay_id,
                'first_name' => $barangay->name,
                'last_name' => 'Admin',
                'email' => BarangayAccount::adminEmail($barangay->name),
                'username' => BarangayAccount::adminUsername($barangay->name),
                'password' => Hash::make('password'),
                'user_type' => 'staff',
                'status' => 'active',
            ]);

            AcBarangayAdmin::create([
                'user_id' => $admin->user_id,
                'barangay_id' => $barangay->barangay_id,
            ]);

            AcUser::create([
                'role_id' => $residentRole->role_id,
                'barangay_id' => $barangay->barangay_id,
                'resident_code' => 'BGO26'.str_pad((string) $barangay->barangay_id, 4, '0', STR_PAD_LEFT),
                'first_name' => 'Juan',
                'last_name' => 'Dela Cruz',
                'email' => 'resident.'.$slug.'@example.com',
                'username' => BarangayAccount::residentUsername($barangay->name),
                'password' => Hash::make('password'),
                'user_type' => 'resident',
                'status' => 'active',
                'date_of_birth' => '1995-06-15',
                'gender' => 'Male',
                'phone_number' => '09'.rand(100000000, 999999999),
            ]);

            if ($barangay->barangay_id === 1) {
                AcUser::create([
                    'role_id' => $healthWorkerRole->role_id,
                    'barangay_id' => $barangay->barangay_id,
                    'first_name' => 'Maria',
                    'last_name' => 'Santos',
                    'email' => 'healthworker.'.$slug.'@example.com',
                    'username' => 'hw.'.$slug,
                    'password' => Hash::make('password'),
                    'user_type' => 'staff',
                    'status' => 'active',
                ]);
            }
        }
