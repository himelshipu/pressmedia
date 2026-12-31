<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonImmutable;
use DateTimeInterface;

/**
 * Dates as Bangla readers write them: Gregorian and the Bangladeshi calendar.
 */
class BanglaDate
{
    private const DIGITS = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

    private const MONTHS = [
        'জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন',
        'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর',
    ];

    private const WEEKDAYS = ['রবিবার', 'সোমবার', 'মঙ্গলবার', 'বুধবার', 'বৃহস্পতিবার', 'শুক্রবার', 'শনিবার'];

    private const BONGABDO_MONTHS = [
        'বৈশাখ', 'জ্যৈষ্ঠ', 'আষাঢ়', 'শ্রাবণ', 'ভাদ্র', 'আশ্বিন',
        'কার্তিক', 'অগ্রহায়ণ', 'পৌষ', 'মাঘ', 'ফাল্গুন', 'চৈত্র',
    ];

    public static function digits(int|string $value): string
    {
        return str_replace(['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'], self::DIGITS, (string) $value);
    }

    /** ৩১ ডিসেম্বর ২০২৬ */
    public static function date(DateTimeInterface $date): string
    {
        $date = self::local($date);

        return self::digits($date->day).' '.self::MONTHS[$date->month - 1].' '.self::digits($date->year);
    }

    /** ১০:১৫ */
    public static function time(DateTimeInterface $date): string
    {
        return self::digits(self::local($date)->format('H:i'));
    }

    /** ৩১ ডিসেম্বর ২০২৬, ১০:১৫ */
    public static function dateTime(DateTimeInterface $date): string
    {
        return self::date($date).', '.self::digits(self::local($date)->format('H:i'));
    }

    /** বৃহস্পতিবার, ৩১ ডিসেম্বর ২০২৬ */
    public static function full(DateTimeInterface $date): string
    {
        return self::WEEKDAYS[self::local($date)->dayOfWeek].', '.self::date($date);
    }

    /**
     * The Bangladeshi calendar as revised in 2019: the year starts on 14 April,
     * the first six months have 31 days, the rest 30, and Falgun has 29 (30 in
     * a leap year). ১৬ পৌষ ১৪৩৩
     */
    public static function bongabdo(DateTimeInterface $date): string
    {
        $day = self::local($date)->startOfDay();
        $newYear = $day->setDate($day->year, 4, 14);

        if ($day->lt($newYear)) {
            $newYear = $newYear->subYear();
        }

        $remaining = (int) $newYear->diffInDays($day);
        $falgun = $newYear->addYear()->isLeapYear() ? 30 : 29;
        $lengths = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, $falgun, 30];

        for ($month = 0; $remaining >= $lengths[$month]; $month++) {
            $remaining -= $lengths[$month];
        }

        return self::digits($remaining + 1).' '.self::BONGABDO_MONTHS[$month].' '.self::digits($newYear->year - 593);
    }

    /**
     * "২৫ মিনিট আগে" for the last day, the date after that.
     */
    public static function ago(DateTimeInterface $date): string
    {
        $minutes = (int) self::local($date)->diffInMinutes(CarbonImmutable::now());

        return match (true) {
            $minutes < 1 => 'এইমাত্র',
            $minutes < 60 => self::digits($minutes).' মিনিট আগে',
            $minutes < 1440 => self::digits(intdiv($minutes, 60)).' ঘণ্টা আগে',
            default => self::date($date),
        };
    }

    private static function local(DateTimeInterface $date): CarbonImmutable
    {
        return CarbonImmutable::instance($date)->setTimezone((string) config('app.timezone'));
    }
}
