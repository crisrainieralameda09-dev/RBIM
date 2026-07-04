<?php

namespace App\Support;

use Illuminate\Support\Str;

class BarangayAccount
{
    public static function slug(string $barangayName): string
    {
        return Str::slug($barangayName, '');
    }

    public static function adminUsername(string $barangayName): string
    {
        return self::slug($barangayName).'admin';
    }

    public static function residentUsername(string $barangayName): string
    {
        return 'resident.'.self::slug($barangayName);
    }

    public static function adminEmail(string $barangayName): string
    {
        return self::slug($barangayName).'@bago.gov.ph';
    }

    /** @return list<string> */
    public static function barangayNames(): array
    {
        return [
            'Abuanan', 'Alianza', 'Atipuluan', 'Bacong-Montilla', 'Bagroy', 'Balingasag',
            'Binubuhan', 'Busay', 'Calumangan', 'Caridad', 'Don Jorge L. Araneta', 'Dulao',
            'Ilijan', 'Lag-Asan', 'Ma-ao', 'Mailum', 'Malingin', 'Napoles', 'Pacol',
            'Poblacion', 'Sagasa', 'Tabunan', 'Taloc', 'Sampinit',
        ];
    }
}
