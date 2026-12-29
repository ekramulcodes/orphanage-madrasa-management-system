<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\BanglaNumeral;
use App\Support\HijriDate;
use App\Support\Money;
use Carbon\Carbon;
use Tests\TestCase;

class MoneyAndHijriTest extends TestCase
{
    public function test_money_stores_integer_paisa_and_formats_bangla_and_english(): void
    {
        $money = Money::fromTaka('125000.50');

        $this->assertSame(12_500_050, $money->paisa);
        $this->assertSame('৳ 1,25,000.50', $money->format('en'));
        $this->assertSame('৳ ১,২৫,০০০.৫০', $money->format('bn'));
        $this->assertSame('One Lakh Twenty Five Thousand Taka and Fifty Paisa Only', $money->toEnglishWords());
        $this->assertSame('এক লক্ষ পঁচিশ হাজার টাকা পঞ্চাশ পয়সা মাত্র', $money->toBanglaWords());
    }

    public function test_money_accepts_bangla_digits_and_does_exact_integer_arithmetic(): void
    {
        $a = Money::fromTaka('৫০০০');
        $b = Money::fromTaka('2500.25');
        $sum = $a->add($b);

        $this->assertSame(750_025, $sum->paisa);
        $this->assertSame('পাঁচ হাজার টাকা মাত্র', $a->toBanglaWords());
    }

    public function test_hijri_date_supports_admin_adjustable_offset(): void
    {
        $date = Carbon::create(2026, 3, 15, 10, 0, 0, 'Asia/Dhaka');

        $base = HijriDate::fromGregorian($date, 0);
        $plusOne = HijriDate::fromGregorian($date, 1);
        $minusOne = HijriDate::fromGregorian($date, -1);

        $this->assertNotSame($base, $plusOne);
        $this->assertNotSame($base, $minusOne);
        $this->assertStringContainsString('হিজরি', HijriDate::format($date, 'bn', 0));
        $this->assertStringContainsString('AH', HijriDate::format($date, 'en', 0));
        $this->assertStringContainsString('هـ', HijriDate::format($date, 'ar', 0));
    }

    public function test_bangla_numeral_formats_dates(): void
    {
        $date = Carbon::create(2026, 12, 10, 10, 0, 0, 'Asia/Dhaka');
        $formatted = BanglaNumeral::formatDate($date, 'bn');

        $this->assertSame('১০ ডিসেম্বর ২০২৬', $formatted);
    }
}
