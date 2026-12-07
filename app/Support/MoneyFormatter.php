<?php

namespace App\Support;

use Carbon\CarbonInterface;

class MoneyFormatter
{
    public static function rupiah(int|float $amount): string
    {
        $prefix = $amount < 0 ? '-Rp ' : 'Rp ';

        return $prefix . number_format(abs((int) round($amount)), 0, ',', '.');
    }

    public static function shortRupiah(int|float $amount): string
    {
        $abs = abs($amount);
        $prefix = $amount < 0 ? '-Rp ' : 'Rp ';

        if ($abs >= 1_000_000_000) {
            return $prefix . rtrim(rtrim(number_format($abs / 1_000_000_000, 1, ',', '.'), '0'), ',') . ' M';
        }

        if ($abs >= 1_000_000) {
            return $prefix . rtrim(rtrim(number_format($abs / 1_000_000, 1, ',', '.'), '0'), ',') . ' jt';
        }

        if ($abs >= 1_000) {
            return $prefix . rtrim(rtrim(number_format($abs / 1_000, 1, ',', '.'), '0'), ',') . ' rb';
        }

        return self::rupiah($amount);
    }

    public static function tanggal(CarbonInterface $date): string
    {
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        return $date->day . ' ' . $months[$date->month] . ' ' . $date->year;
    }

    public static function bulanTahun(CarbonInterface $date): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return $months[$date->month] . ' ' . $date->year;
    }
}
