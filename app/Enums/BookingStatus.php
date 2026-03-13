<?php

namespace App\Enums;

enum BookingStatus: string
{
    case WAITING_DP = 'Waiting DP';
    case DP_PAID = 'DP Paid';
    case EXPIRED = 'Expired';
    case CANCELLED = 'Cancelled';

    // Opsional: Helper untuk mendapatkan semua nilai jika dibutuhkan untuk validasi dropdown
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}