<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(EservicesSeeder::class);
        $this->call(BarangayAccountsSeeder::class);
        $this->call(BarangayLogoSeeder::class);
        $this->call(JobSeekerSampleSeeder::class);
    }
}
