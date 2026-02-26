<?php

namespace App\Services;

use App\Enums\Interval;

class PeriodService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function addInterval($date, $period, $interval)
    {
        return match ($interval) {
            Interval::DAY   => $date->copy()->addDays($period),
            Interval::MONTH => $date->copy()->addMonths($period),
            Interval::YEAR  => $date->copy()->addYears($period),
        };
    }
}
