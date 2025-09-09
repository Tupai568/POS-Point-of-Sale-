<?php

namespace App\Helpers;

class FormatHelper
{
    public static function rupiahSingkat($angka): string
    {
        if ($angka >= 1000000000) {
            return round($angka / 1000000000, 1) . 'M'; // Miliar
        } elseif ($angka >= 1000000) {
            return round($angka / 1000000, 1) . ' jt'; // Juta
        } elseif ($angka >= 1000) {
            return round($angka / 1000, 1) . ' rb'; // Ribu
        }

        return (string) $angka;
    }
}
