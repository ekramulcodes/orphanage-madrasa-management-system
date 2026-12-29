<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Hijri date converter using the tabular Islamic calendar with admin-adjustable moon-sighting offset (-2..+2 days).
 */
final class HijriDate
{
    /** @var array<int, string> */
    private const array MONTHS_EN = [
        1 => 'Muharram',
        2 => 'Safar',
        3 => 'Rabi al-Awwal',
        4 => 'Rabi al-Thani',
        5 => 'Jumada al-Ula',
        6 => 'Jumada al-Akhirah',
        7 => 'Rajab',
        8 => 'Shaban',
        9 => 'Ramadan',
        10 => 'Shawwal',
        11 => 'Dhul Qadah',
        12 => 'Dhul Hijjah',
    ];

    /** @var array<int, string> */
    private const array MONTHS_BN = [
        1 => 'মুহাররম',
        2 => 'সফর',
        3 => 'রবিউল আউয়াল',
        4 => 'রবিউস সানি',
        5 => 'জমাদিউল আউয়াল',
        6 => 'জমাদিউস সানি',
        7 => 'রজব',
        8 => 'শাবান',
        9 => 'রমজান',
        10 => 'শাওয়াল',
        11 => 'জিলকদ',
        12 => 'জিলহজ',
    ];

    /** @var array<int, string> */
    private const array MONTHS_AR = [
        1 => 'محرم',
        2 => 'صفر',
        3 => 'ربيع الأول',
        4 => 'ربيع الآخر',
        5 => 'جمادى الأولى',
        6 => 'جمادى الآخرة',
        7 => 'رجب',
        8 => 'شعبان',
        9 => 'رمضان',
        10 => 'شوال',
        11 => 'ذو القعدة',
        12 => 'ذو الحجة',
    ];

    /**
     * @return array{day: int, month: int, year: int}
     */
    public static function fromGregorian(?CarbonInterface $date = null, ?int $offsetDays = null): array
    {
        $tz = (string) config('app.timezone', 'Asia/Dhaka');
        $target = ($date ? $date->copy() : Carbon::now($tz))->timezone($tz);

        if ($offsetDays === null) {
            $offsetDays = (int) app(SettingsManager::class)->get('general', 'hijri_date_offset', 0);
        }

        if ($offsetDays !== 0) {
            $target = $target->addDays($offsetDays);
        }

        $jd = self::gregorianToJulianDay($target->year, $target->month, $target->day);

        return self::julianDayToHijri($jd);
    }

    public static function format(?CarbonInterface $date = null, ?string $locale = null, ?int $offsetDays = null): string
    {
        $locale ??= app()->getLocale();
        $hijri = self::fromGregorian($date, $offsetDays);

        if ($locale === 'ar') {
            $month = self::MONTHS_AR[$hijri['month']] ?? '';

            return "{$hijri['day']} {$month} {$hijri['year']} هـ";
        }

        if ($locale === 'bn') {
            $day = BanglaNumeral::toBangla($hijri['day']);
            $month = self::MONTHS_BN[$hijri['month']] ?? '';
            $year = BanglaNumeral::toBangla($hijri['year']);

            return "{$day} {$month} {$year} হিজরি";
        }

        $month = self::MONTHS_EN[$hijri['month']] ?? '';

        return "{$hijri['day']} {$month} {$hijri['year']} AH";
    }

    private static function gregorianToJulianDay(int $year, int $month, int $day): int
    {
        $a = intdiv(14 - $month, 12);
        $y = $year + 4800 - $a;
        $m = $month + 12 * $a - 3;

        return $day
            + intdiv(153 * $m + 2, 5)
            + 365 * $y
            + intdiv($y, 4)
            - intdiv($y, 100)
            + intdiv($y, 400)
            - 32045;
    }

    /**
     * @return array{day: int, month: int, year: int}
     */
    private static function julianDayToHijri(int $jd): array
    {
        $l = $jd - 1948440 + 10632;
        $n = intdiv($l - 1, 10631);
        $l = $l - 10631 * $n + 354;
        $j = (intdiv(10985 - $l, 5316)) * (intdiv(50 * $l, 17719))
            + (intdiv($l, 5670)) * (intdiv(43 * $l, 15238));
        $l = $l
            - (intdiv(30 - $j, 15)) * (intdiv(17719 * $j, 50))
            - (intdiv($j, 16)) * (intdiv(15238 * $j, 43))
            + 29;
        $month = intdiv(24 * $l, 709);
        $day = $l - intdiv(709 * $month, 24);
        $year = 30 * $n + $j - 30;

        return [
            'day' => $day,
            'month' => $month,
            'year' => $year,
        ];
    }
}
