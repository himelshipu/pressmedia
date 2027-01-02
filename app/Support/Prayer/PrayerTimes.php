<?php

declare(strict_types=1);

namespace App\Support\Prayer;

use Carbon\CarbonImmutable;
use DateTimeInterface;

/**
 * Prayer times worked out from the sun's position, without any outside service:
 * Karachi method (Fajr and Isha at 18° below the horizon) and Hanafi Asr.
 * Published timetables add a few minutes of caution, so expect small differences.
 */
class PrayerTimes
{
    public const DEFAULT_CITY = 'dhaka';

    /** Length of an object's shadow, in its own heights, that starts Asr. */
    private const ASR_SHADOW = 2;

    /**
     * @return array<string, CarbonImmutable> fajr, sunrise, dhuhr, asr, maghrib, isha
     */
    public static function at(DateTimeInterface $date, float $latitude, float $longitude): array
    {
        $noon = CarbonImmutable::instance($date)->setTimezone((string) config('app.timezone'))->setTime(12, 0);
        $sun = date_sun_info($noon->getTimestamp(), $latitude, $longitude);

        $time = fn (int|float $timestamp): CarbonImmutable => CarbonImmutable::createFromTimestamp((int) round($timestamp / 60) * 60, $noon->getTimezone());

        return [
            'fajr' => $time((int) $sun['astronomical_twilight_begin']),
            'sunrise' => $time((int) $sun['sunrise']),
            'dhuhr' => $time((int) $sun['transit']),
            'asr' => $time((int) $sun['transit'] + self::asrHours((int) $sun['transit'], $latitude) * 3600),
            'maghrib' => $time((int) $sun['sunset']),
            'isha' => $time((int) $sun['astronomical_twilight_end']),
        ];
    }

    /**
     * The city the newsroom chose.
     */
    public static function city(): string
    {
        $city = setting('prayer_city');

        return is_string($city) && config("pressmedia.prayer.cities.{$city}") ? $city : self::DEFAULT_CITY;
    }

    /**
     * @return array<string, CarbonImmutable>
     */
    public static function today(): array
    {
        /** @var array{float, float} $position */
        $position = config('pressmedia.prayer.cities.'.self::city());

        return self::at(now(), ...$position);
    }

    /**
     * Hours after solar noon at which the shadow reaches its Asr length.
     */
    private static function asrHours(int $noon, float $latitude): float
    {
        // Days since 1 January 2000, noon UTC, and the sun's declination then.
        $days = $noon / 86400 + 2440587.5 - 2451545.0;
        $anomaly = deg2rad(357.529 + 0.98560028 * $days);
        $longitude = deg2rad(280.459 + 0.98564736 * $days + 1.915 * sin($anomaly) + 0.020 * sin(2 * $anomaly));
        $declination = asin(sin(deg2rad(23.439 - 0.00000036 * $days)) * sin($longitude));

        $latitude = deg2rad($latitude);
        $altitude = atan(1 / (self::ASR_SHADOW + tan(abs($latitude - $declination))));

        return rad2deg(acos((sin($altitude) - sin($latitude) * sin($declination)) / (cos($latitude) * cos($declination)))) / 15;
    }
}
