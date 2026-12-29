<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonInterface;

final class BanglaNumeral
{
    private const array EN_DIGITS = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    private const array BN_DIGITS = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

    private const array BN_MONTHS = [
        1 => 'জানুয়ারি',
        2 => 'ফেব্রুয়ারি',
        3 => 'মার্চ',
        4 => 'এপ্রিল',
        5 => 'মে',
        6 => 'জুন',
        7 => 'জুলাই',
        8 => 'আগস্ট',
        9 => 'সেপ্টেম্বর',
        10 => 'অক্টোবর',
        11 => 'নভেম্বর',
        12 => 'ডিসেম্বর',
    ];

    private const array BN_WEEKDAYS = [
        0 => 'রবিবার',
        1 => 'সোমবার',
        2 => 'মঙ্গলবার',
        3 => 'বুধবার',
        4 => 'বৃহস্পতিবার',
        5 => 'শুক্রবার',
        6 => 'শনিবার',
    ];

    public static function toBangla(string|int|float $value): string
    {
        return str_replace(self::EN_DIGITS, self::BN_DIGITS, (string) $value);
    }

    public static function toEnglish(string|int|float $value): string
    {
        return str_replace(self::BN_DIGITS, self::EN_DIGITS, (string) $value);
    }

    public static function localize(string|int|float $value, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'bn' ? self::toBangla($value) : (string) $value;
    }

    public static function formatDate(CarbonInterface $date, ?string $locale = null, bool $includeWeekday = false): string
    {
        $locale ??= app()->getLocale();
        $dhaka = $date->copy()->timezone(config('app.timezone', 'Asia/Dhaka'));

        if ($locale !== 'bn') {
            return $includeWeekday
                ? $dhaka->format('l, d F Y')
                : $dhaka->format('d F Y');
        }

        $day = self::toBangla($dhaka->day);
        $month = self::BN_MONTHS[$dhaka->month] ?? $dhaka->format('F');
        $year = self::toBangla($dhaka->year);

        if ($includeWeekday) {
            $weekday = self::BN_WEEKDAYS[$dhaka->dayOfWeek] ?? '';

            return "{$weekday}, {$day} {$month} {$year}";
        }

        return "{$day} {$month} {$year}";
    }

    /**
     * Format an integer using South Asian / Bangladeshi grouping (12,34,567).
     */
    public static function formatSouthAsianNumber(int $number, ?string $locale = null): string
    {
        $negative = $number < 0;
        $str = (string) abs($number);

        if (strlen($str) <= 3) {
            $formatted = $str;
        } else {
            $lastThree = substr($str, -3);
            $rest = substr($str, 0, -3);
            $restGrouped = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest) ?? $rest;
            $formatted = $restGrouped.','.$lastThree;
        }

        if ($negative) {
            $formatted = '-'.$formatted;
        }

        return self::localize($formatted, $locale);
    }
}
