<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class MalayDate
{
    private static array $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Mac', 4 => 'April',
        5 => 'Mei', 6 => 'Jun', 7 => 'Julai', 8 => 'Ogos',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Disember',
    ];

    public static function format(string|CarbonInterface $date): string
    {
        $date = $date instanceof CarbonInterface ? $date : Carbon::parse($date);

        return $date->format('d') . ' ' . self::$bulan[$date->month] . ' ' . $date->format('Y');
    }

    public static function bulan(int $month): string
    {
        return self::$bulan[$month] ?? '';
    }
}