<?php

namespace Database\Seeders;

use App\Models\LocBarangay;
use App\Services\Certificates\BarangayLogoService;
use Illuminate\Database\Seeder;

class BarangayLogoSeeder extends Seeder
{
    public function run(): void
    {
        $logos = app(BarangayLogoService::class);
        $logos->generateAllLogos();

        LocBarangay::where('name', 'Balingasag')->update([
            'barangay_captain' => 'HON. ASAHEL P. GAYATIN',
        ]);

        $this->command?->info('Barangay logo files generated in storage/app/public/barangay-logos/');
        $this->command?->info('Place the City of Bago logo at storage/app/public/certificates/logo.png');
        $this->command?->info('Replace any barangay SVG/PNG in storage/app/public/barangay-logos/{slug}.png when official seals are available.');
    }
}
