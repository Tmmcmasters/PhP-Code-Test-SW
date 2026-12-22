<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use InvalidArgumentException;

class ShipDateParser
{
    private const DATE_PATTERN = '#Expected Ship Date:\s*(\d{2}/\d{2}/\d{2})\b#i';

    public function parse(string $comment): ?Carbon
    {
        if (! preg_match(self::DATE_PATTERN, $comment, $matches)) {
            return null;
        }

        $date = $matches[1];
        [$month, $day, $shortYear] = explode('/', $date);
        $year = 2000 + (int) $shortYear;

        if (! checkdate((int) $month, (int) $day, $year)) {
            throw new InvalidArgumentException("Invalid ship date: {$date}");
        }

        return Carbon::create($year, $month, $day);
    }
}
