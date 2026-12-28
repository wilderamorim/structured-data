<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateInterval;

/**
 * ISO 8601 durations such as "PT1H30M". A text that is not a number is kept as it is, for validate() to check.
 *
 * @internal
 */
final class Duration
{
    /** Seconds beyond which a float no longer counts them one by one. */
    private const LIMIT = 1.0e15;

    public static function fromSeconds(DateInterval|int|float|string|null $value): ?string
    {
        return self::from($value, 1);
    }

    public static function fromMinutes(DateInterval|int|float|string|null $value): ?string
    {
        return self::from($value, 60);
    }

    private static function from(DateInterval|int|float|string|null $value, int $unit): ?string
    {
        if ($value instanceof DateInterval) {
            return self::fromInterval($value);
        }

        if ($value === null || $value === '') {
            return null;
        }

        // Negative and absurdly large numbers are no duration; they are left for validate() to report.
        if (! is_numeric($value) || $value < 0 || (float) $value * $unit > self::LIMIT) {
            return (string) $value;
        }

        $total = round((float) $value * $unit, 3);
        $hours = (int) floor($total / 3600);
        $minutes = (int) floor(fmod($total, 3600) / 60);
        $seconds = round(fmod($total, 60), 3);

        return self::format(0, 0, 0, $hours, $minutes, $seconds);
    }

    private static function fromInterval(DateInterval $interval): string
    {
        $seconds = $interval->s + round($interval->f, 3);
        $duration = self::format($interval->y, $interval->m, $interval->d, $interval->h, $interval->i, $seconds);

        return ($interval->invert === 1 ? '-' : '') . $duration;
    }

    private static function format(int $years, int $months, int $days, int $hours, int $minutes, int|float $seconds): string
    {
        $date = ($years !== 0 ? $years . 'Y' : '') . ($months !== 0 ? $months . 'M' : '') . ($days !== 0 ? $days . 'D' : '');
        // "PT1H0M5S": minutes between hours and seconds are written even when zero.
        $time = ($hours !== 0 ? $hours . 'H' : '')
            . ($minutes !== 0 || ($hours !== 0 && $seconds > 0) ? $minutes . 'M' : '')
            . ($seconds > 0 ? $seconds . 'S' : '');

        if ($date === '' && $time === '') {
            return 'PT0S';
        }

        return 'P' . $date . ($time === '' ? '' : 'T' . $time);
    }
}
