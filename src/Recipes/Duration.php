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

        // NaN, negative and absurdly large numbers are no duration; they are left for validate() to report.
        if (! is_numeric($value) || is_nan((float) $value) || $value < 0 || (float) $value * $unit > self::LIMIT) {
            // PHP 8.5 warns when NaN is cast to a string.
            return is_float($value) && is_nan($value) ? 'NAN' : (string) $value;
        }

        [$hours, $minutes, $seconds] = self::split((float) $value * $unit);

        return self::format(0, 0, 0, $hours, $minutes, $seconds);
    }

    /**
     * DateInterval::createFromDateString() keeps the sign of each part, as in "1 minute -30 seconds". Mixed signs are
     * added up; days count as 24 hours. Months and years have no fixed length, so mixed signs that reach them are kept
     * for validate() to report.
     */
    private static function fromInterval(DateInterval $interval): string
    {
        $sign = $interval->invert === 1 ? -1 : 1;
        [$years, $months, $days] = [$interval->y, $interval->m, $interval->d];
        [$hours, $minutes, $seconds] = [$interval->h, $interval->i, $interval->s + round($interval->f, 3)];

        if (min($years, $months, $days, $hours, $minutes, $seconds) < 0) {
            $time = $hours * 3600 + $minutes * 60 + $seconds;

            if (max($years, $months, $days) <= 0 && $time <= 0) {
                [$sign, $years, $months, $days, $time] = [-$sign, -$years, -$months, -$days, -$time];
            } elseif ($years === 0 && $months === 0) {
                $time += $days * 86400;
                $days = 0;

                if ($time < 0) {
                    [$sign, $time] = [-$sign, -$time];
                }
            }

            if ($time >= 0) {
                [$hours, $minutes, $seconds] = self::split($time);
            }
        }

        return ($sign < 0 ? '-' : '') . self::format($years, $months, $days, $hours, $minutes, $seconds);
    }

    /**
     * @return array{int, int, float} hours, minutes and seconds
     */
    private static function split(int|float $total): array
    {
        $total = round((float) $total, 3);

        return [(int) floor($total / 3600), (int) floor(fmod($total, 3600) / 60), round(fmod($total, 60), 3)];
    }

    private static function format(int $years, int $months, int $days, int $hours, int $minutes, int|float $seconds): string
    {
        $date = ($years !== 0 ? $years . 'Y' : '') . ($months !== 0 ? $months . 'M' : '') . ($days !== 0 ? $days . 'D' : '');
        // "PT1H0M5S": minutes between hours and seconds are written even when zero.
        $time = ($hours !== 0 ? $hours . 'H' : '')
            . ($minutes !== 0 || ($hours !== 0 && $seconds != 0) ? $minutes . 'M' : '')
            . ($seconds != 0 ? $seconds . 'S' : '');

        if ($date === '' && $time === '') {
            return 'PT0S';
        }

        return 'P' . $date . ($time === '' ? '' : 'T' . $time);
    }
}
