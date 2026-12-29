<?php

namespace App\Support;

use Carbon\CarbonImmutable;

class DhakaTime
{
    public const TZ = 'Asia/Dhaka';

    public static function now(): CarbonImmutable
    {
        return CarbonImmutable::now(self::TZ);
    }

    public static function todayDate(): string
    {
        return self::now()->toDateString();
    }
}
