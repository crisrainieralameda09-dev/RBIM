<?php

namespace App\Services\Certificates;

use App\Models\LocBarangay;
use App\Support\BarangayAccount;
use Illuminate\Support\Facades\File;

class BarangayLogoService
{
    public function cityLogoPath(): ?string
    {
        foreach (['certificates/logo.png', 'certificates/logo.jpg', 'certificates/logo.svg', 'logo.png', 'logo.jpg', 'logo.svg'] as $path) {
            $full = storage_path('app/public/'.$path);
            if (is_file($full)) {
                return $full;
            }
        }

        return $this->ensureCityLogo();
    }

    public function ensureCityLogo(): string
    {
        $relative = 'certificates/logo.svg';
        $full = storage_path('app/public/'.$relative);

        if (! is_file($full)) {
            File::ensureDirectoryExists(dirname($full));
            File::put($full, $this->generateCitySvgLogo());
        }

        return $full;
    }

    public function cityLogoDataUri(): ?string
    {
        $path = $this->cityLogoPath();

        return $path ? $this->fileToDataUri($path) : null;
    }

    public function barangayLogoPath(LocBarangay $barangay): ?string
    {
        if ($barangay->logo_path) {
            $full = storage_path('app/public/'.$barangay->logo_path);
            if (is_file($full)) {
                return $full;
            }
        }

        $slug = BarangayAccount::slug($barangay->name);

        foreach (['png', 'jpg', 'jpeg', 'svg'] as $ext) {
            $full = storage_path('app/public/barangay-logos/'.$slug.'.'.$ext);
            if (is_file($full)) {
                return $full;
            }
        }

        return null;
    }

    public function barangayLogoDataUri(LocBarangay $barangay): ?string
    {
        $path = $this->barangayLogoPath($barangay);

        return $path ? $this->fileToDataUri($path) : null;
    }

    public function ensureBarangayLogo(LocBarangay $barangay): string
    {
        $existing = $this->barangayLogoPath($barangay);
        if ($existing) {
            return $existing;
        }

        $slug = BarangayAccount::slug($barangay->name);
        $relative = 'barangay-logos/'.$slug.'.svg';
        $full = storage_path('app/public/'.$relative);

        if (! is_file($full)) {
            File::ensureDirectoryExists(dirname($full));
            File::put($full, $this->generateSvgLogo($barangay->name));
        }

        if ($barangay->logo_path !== $relative) {
            $barangay->update(['logo_path' => $relative]);
        }

        return $full;
    }

    public function generateAllLogos(): void
    {
        File::ensureDirectoryExists(storage_path('app/public/certificates'));
        File::ensureDirectoryExists(storage_path('app/public/barangay-logos'));

        $this->ensureCityLogo();

        LocBarangay::query()->orderBy('name')->each(function (LocBarangay $barangay) {
            $this->ensureBarangayLogo($barangay);
        });
    }

    private function generateCitySvgLogo(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200">
  <circle cx="100" cy="100" r="96" fill="#fef9c3" stroke="#ca8a04" stroke-width="4"/>
  <circle cx="100" cy="100" r="78" fill="none" stroke="#eab308" stroke-width="2"/>
  <text x="100" y="88" text-anchor="middle" font-family="Arial, sans-serif" font-size="22" font-weight="700" fill="#854d0e">CITY</text>
  <text x="100" y="114" text-anchor="middle" font-family="Arial, sans-serif" font-size="26" font-weight="700" fill="#713f12">BAGO</text>
  <text x="100" y="138" text-anchor="middle" font-family="Arial, sans-serif" font-size="9" font-weight="600" fill="#334155">NEGROS OCCIDENTAL</text>
</svg>
SVG;
    }

    private function generateSvgLogo(string $barangayName): string
    {
        $initials = collect(explode(' ', preg_replace('/[^A-Za-z0-9 ]/', '', $barangayName) ?? ''))
            ->filter()
            ->take(2)
            ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
            ->implode('');

        $label = htmlspecialchars(strtoupper($barangayName), ENT_QUOTES, 'UTF-8');
        $initials = htmlspecialchars($initials ?: 'BG', ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200">
  <circle cx="100" cy="100" r="96" fill="#f8fafc" stroke="#15803d" stroke-width="4"/>
  <circle cx="100" cy="100" r="78" fill="none" stroke="#16a34a" stroke-width="2"/>
  <text x="100" y="92" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="700" fill="#14532d">{$initials}</text>
  <text x="100" y="128" text-anchor="middle" font-family="Arial, sans-serif" font-size="11" font-weight="600" fill="#166534">BRGY</text>
  <text x="100" y="148" text-anchor="middle" font-family="Arial, sans-serif" font-size="9" fill="#334155">{$label}</text>
</svg>
SVG;
    }

    private function fileToDataUri(string $path): string
    {
        $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'svg' => 'image/svg+xml',
            'jpg', 'jpeg' => 'image/jpeg',
            default => 'image/png',
        };

        return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($path));
    }
}
