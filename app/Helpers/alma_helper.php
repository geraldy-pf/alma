<?php

if (! function_exists('indo_date')) {
    /**
     * Format date into Indonesian human-readable string, e.g. "Senin, 20 Oktober 2025"
     */
    function indo_date(?string $datetime = null, bool $withDay = true, bool $shortMonth = false): string
    {
        $ts = $datetime ? strtotime($datetime) : time();
        if (! $ts) {
            $ts = time();
        }

        $days = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $monthsFull = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $monthsShort = [
            1  => 'Jan',
            2  => 'Feb',
            3  => 'Mar',
            4  => 'Apr',
            5  => 'Mei',
            6  => 'Jun',
            7  => 'Jul',
            8  => 'Agu',
            9  => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        $dayName = $days[(int) date('N', $ts)] ?? '';
        $dayNum  = date('j', $ts);
        $month   = $shortMonth ? ($monthsShort[(int) date('n', $ts)] ?? '') : ($monthsFull[(int) date('n', $ts)] ?? '');
        $year    = date('Y', $ts);

        return ($withDay ? $dayName . ', ' : '') . $dayNum . ' ' . $month . ' ' . $year;
    }
}

if (! function_exists('indo_time_ago')) {
    function indo_time_ago(?string $datetime): string
    {
        if (! $datetime) {
            return '-';
        }
        $ts = strtotime($datetime);
        if (! $ts) {
            return $datetime;
        }
        $today = date('Y-m-d');
        $d     = date('Y-m-d', $ts);
        if ($d === $today) {
            return 'Hari ini, ' . date('H.i', $ts);
        }
        if ($d === date('Y-m-d', strtotime('-1 day'))) {
            return 'Kemarin, ' . date('H.i', $ts);
        }
        return indo_date($datetime, false, true) . ', ' . date('H.i', $ts);
    }
}

if (! function_exists('alma_can')) {
    /**
     * Check permission flag from current session user
     */
    function alma_can(string $permission): bool
    {
        $user = session()->get('alma_user');
        if (! is_array($user)) {
            return false;
        }
        return ! empty($user['permissions'][$permission]);
    }
}

if (! function_exists('alma_user')) {
    function alma_user(): ?array
    {
        $u = session()->get('alma_user');
        return is_array($u) ? $u : null;
    }
}

if (! function_exists('format_decimal_id')) {
    function format_decimal_id(float|string|int $num, int $decimals = 4): string
    {
        return number_format((float) $num, $decimals, ',', '.');
    }
}
