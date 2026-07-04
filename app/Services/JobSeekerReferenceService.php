<?php

namespace App\Services;

use App\Models\JobSeekerApplication;
use App\Models\LocBarangay;
use Illuminate\Support\Str;

class JobSeekerReferenceService
{
    public function generate(LocBarangay $barangay): string
    {
        $code = strtoupper(Str::slug($barangay->code ?? $barangay->name, ''));
        $year = now()->format('Y');
        $seq = str_pad((string) (JobSeekerApplication::where('barangay_id', $barangay->barangay_id)->count() + 1), 4, '0', STR_PAD_LEFT);

        return "FTJS-{$code}-{$year}-{$seq}";
    }
}
