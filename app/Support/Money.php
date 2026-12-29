<?php

declare(strict_types=1);

namespace App\Support;

use InvalidArgumentException;

/**
 * Immutable monetary value object storing all amounts as integer paisa (1 BDT = 100 paisa).
 */
final readonly class Money
{
    /** @var array<int, string> */
    private const array BN_NUMBERS = [
        0 => 'শূন্য', 1 => 'এক', 2 => 'দুই', 3 => 'তিন', 4 => 'চার',
        5 => 'পাঁচ', 6 => 'ছয়', 7 => 'সাত', 8 => 'আট', 9 => 'নয়',
        10 => 'দশ', 11 => 'এগারো', 12 => 'বারো', 13 => 'তেরো', 14 => 'চৌদ্দ',
        15 => 'পনেরো', 16 => 'ষোলো', 17 => 'সতেরো', 18 => 'আঠারো', 19 => 'উনিশ',
        20 => 'বিশ', 21 => 'একুশ', 22 => 'বাইশ', 23 => 'তেইশ', 24 => 'চব্বিশ',
        25 => 'পঁচিশ', 26 => 'ছাব্বিশ', 27 => 'সাতাশ', 28 => 'আটাশ', 29 => 'ঊনত্রিশ',
        30 => 'ত্রিশ', 31 => 'একত্রিশ', 32 => 'বত্রিশ', 33 => 'তেত্রিশ', 34 => 'চৌত্রিশ',
        35 => 'পঁয়ত্রিশ', 36 => 'ছত্রিশ', 37 => 'সাঁইত্রিশ', 38 => 'আটত্রিশ', 39 => 'ঊনচল্লিশ',
        40 => 'চল্লিশ', 41 => 'একচল্লিশ', 42 => 'বিয়াল্লিশ', 43 => 'তেতাল্লিশ', 44 => 'চুয়াল্লিশ',
        45 => 'পঁয়তাল্লিশ', 46 => 'ছেচল্লিশ', 47 => 'সাতচল্লিশ', 48 => 'আটচল্লিশ', 49 => 'ঊনপঞ্চাশ',
        50 => 'পঞ্চাশ', 51 => 'একান্ন', 52 => 'বাহান্ন', 53 => 'তিপ্পান্ন', 54 => 'চুয়ান্ন',
        55 => 'পঞ্চান্ন', 56 => 'ছাপ্পান্ন', 57 => 'সাতান্ন', 58 => 'আটান্ন', 59 => 'ঊনষাট',
        60 => 'ষাট', 61 => 'একষট্টি', 62 => 'বাষট্টি', 63 => 'তেষট্টি', 64 => 'চৌষট্টি',
        65 => 'পঁয়ষট্টি', 66 => 'ছেষট্টি', 67 => 'সাতষট্টি', 68 => 'আটষট্টি', 69 => 'ঊনসত্তর',
        70 => 'সত্তর', 71 => 'একাত্তর', 72 => 'বাহাত্তর', 73 => 'তিয়াত্তর', 74 => 'চুয়াত্তর',
        75 => 'পঁচাত্তর', 76 => 'ছিয়াত্তর', 77 => 'সাতাত্তর', 78 => 'আটাত্তর', 79 => 'ঊনআশি',
        80 => 'আশি', 81 => 'একাশি', 82 => 'বিরাশি', 83 => 'তিরাশি', 84 => 'চুরাশি',
        85 => 'পঁচাশি', 86 => 'ছিয়াশি', 87 => 'সাতাশি', 88 => 'আটাশি', 89 => 'ঊননব্বই',
        90 => 'নব্বই', 91 => 'একানব্বই', 92 => 'বিরানব্বই', 93 => 'তিরানব্বই', 94 => 'চুরানব্বই',
        95 => 'পঁচানব্বই', 96 => 'ছিয়ানব্বই', 97 => 'সাতানব্বই', 98 => 'আটানব্বই', 99 => 'নিরানব্বই',
    ];

    /** @var array<int, string> */
    private const array EN_ONES = [
        0 => 'Zero', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
        5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
        15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen',
    ];

    /** @var array<int, string> */
    private const array EN_TENS = [
        2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
        6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety',
    ];

    public function __construct(public int $paisa) {}

    public static function fromPaisa(int $paisa): self
    {
        return new self($paisa);
    }

    public static function fromTaka(int|float|string $taka): self
    {
        $normalized = str_replace([',', ' '], '', BanglaNumeral::toEnglish((string) $taka));

        if (! is_numeric($normalized)) {
            throw new InvalidArgumentException("Invalid BDT amount: {$taka}");
        }

        return new self((int) round(((float) $normalized) * 100));
    }

    public static function zero(): self
    {
        return new self(0);
    }

    public function add(self $other): self
    {
        return new self($this->paisa + $other->paisa);
    }

    public function subtract(self $other): self
    {
        return new self($this->paisa - $other->paisa);
    }

    public function toTakaFloat(): float
    {
        return $this->paisa / 100;
    }

    public function format(?string $locale = null, bool $withSymbol = true, bool $showDecimals = true): string
    {
        $locale ??= app()->getLocale();
        $negative = $this->paisa < 0;
        $absPaisa = abs($this->paisa);
        $takaPart = intdiv($absPaisa, 100);
        $paisaPart = $absPaisa % 100;

        $formattedTaka = BanglaNumeral::formatSouthAsianNumber($takaPart, $locale);

        if ($showDecimals) {
            $decimalStr = str_pad((string) $paisaPart, 2, '0', STR_PAD_LEFT);
            $formatted = $formattedTaka.'.'.BanglaNumeral::localize($decimalStr, $locale);
        } else {
            $formatted = $formattedTaka;
        }

        $symbol = $withSymbol ? (string) config('madrasa.currency.symbol', '৳').' ' : '';

        return ($negative ? '-' : '').$symbol.$formatted;
    }

    public function toWords(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'bn' ? $this->toBanglaWords() : $this->toEnglishWords();
    }

    public function toBanglaWords(): string
    {
        $negative = $this->paisa < 0;
        $absPaisa = abs($this->paisa);
        $taka = intdiv($absPaisa, 100);
        $paisa = $absPaisa % 100;

        $takaWords = $taka === 0 ? self::BN_NUMBERS[0] : $this->integerToBanglaWords($taka);
        $result = $takaWords.' টাকা';

        if ($paisa > 0) {
            $result .= ' '.self::BN_NUMBERS[$paisa].' পয়সা';
        }

        return ($negative ? 'ঋণাত্মক ' : '').trim($result).' মাত্র';
    }

    public function toEnglishWords(): string
    {
        $negative = $this->paisa < 0;
        $absPaisa = abs($this->paisa);
        $taka = intdiv($absPaisa, 100);
        $paisa = $absPaisa % 100;

        $takaWords = $taka === 0 ? 'Zero' : $this->integerToEnglishWords($taka);
        $result = $takaWords.' Taka';

        if ($paisa > 0) {
            $result .= ' and '.$this->twoDigitEnglish($paisa).' Paisa';
        }

        return ($negative ? 'Minus ' : '').trim($result).' Only';
    }

    private function integerToBanglaWords(int $number): string
    {
        $parts = [];

        if ($number >= 10_000_000) {
            $crores = intdiv($number, 10_000_000);
            $parts[] = ($crores > 99 ? $this->integerToBanglaWords($crores) : self::BN_NUMBERS[$crores]).' কোটি';
            $number %= 10_000_000;
        }

        if ($number >= 100_000) {
            $lakhs = intdiv($number, 100_000);
            $parts[] = self::BN_NUMBERS[$lakhs].' লক্ষ';
            $number %= 100_000;
        }

        if ($number >= 1_000) {
            $thousands = intdiv($number, 1_000);
            $parts[] = self::BN_NUMBERS[$thousands].' হাজার';
            $number %= 1_000;
        }

        if ($number >= 100) {
            $hundreds = intdiv($number, 100);
            $parts[] = self::BN_NUMBERS[$hundreds].' শত';
            $number %= 100;
        }

        if ($number > 0) {
            $parts[] = self::BN_NUMBERS[$number];
        }

        return implode(' ', $parts);
    }

    private function integerToEnglishWords(int $number): string
    {
        $parts = [];

        if ($number >= 10_000_000) {
            $crores = intdiv($number, 10_000_000);
            $parts[] = ($crores > 99 ? $this->integerToEnglishWords($crores) : $this->twoDigitEnglish($crores)).' Crore';
            $number %= 10_000_000;
        }

        if ($number >= 100_000) {
            $lakhs = intdiv($number, 100_000);
            $parts[] = $this->twoDigitEnglish($lakhs).' Lakh';
            $number %= 100_000;
        }

        if ($number >= 1_000) {
            $thousands = intdiv($number, 1_000);
            $parts[] = $this->twoDigitEnglish($thousands).' Thousand';
            $number %= 1_000;
        }

        if ($number >= 100) {
            $hundreds = intdiv($number, 100);
            $parts[] = self::EN_ONES[$hundreds].' Hundred';
            $number %= 100;
        }

        if ($number > 0) {
            $parts[] = $this->twoDigitEnglish($number);
        }

        return implode(' ', $parts);
    }

    private function twoDigitEnglish(int $number): string
    {
        if ($number < 20) {
            return self::EN_ONES[$number];
        }

        $ten = intdiv($number, 10);
        $one = $number % 10;

        return $one > 0
            ? self::EN_TENS[$ten].' '.self::EN_ONES[$one]
            : self::EN_TENS[$ten];
    }
}
