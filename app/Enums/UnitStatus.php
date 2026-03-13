<?php

namespace App\Enums;

enum UnitStatus: string
{
    case AVAILABLE = 'Available';
    case BOOKED = 'Booked';
    case FINAL_BOOKED = 'Final Booked';

    // Opsional: Helper untuk mendapatkan semua nilai jika dibutuhkan untuk validasi dropdown
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}