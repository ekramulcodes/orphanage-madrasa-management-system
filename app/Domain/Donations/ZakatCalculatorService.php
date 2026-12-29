<?php

declare(strict_types=1);

namespace App\Domain\Donations;

use App\Models\ZakatNisabRate;
use App\Support\Money;

/**
 * Calculates Zakat strictly in integer paisa using admin-editable nisab rates.
 * Always surfaces the last-updated timestamp and a scholar confirmation notice.
 */
final class ZakatCalculatorService
{
    public const float GRAMS_PER_BHORI = 11.664;

    public function activeNisab(): ZakatNisabRate
    {
        $rate = ZakatNisabRate::query()
            ->where('is_active', true)
            ->orderByDesc('effective_at')
            ->first();

        if ($rate !== null) {
            return $rate;
        }

        // Safe fallback if table hasn't been seeded yet (BDT rates in paisa per gram)
        return new ZakatNisabRate([
            'gold_price_per_gram_paisa' => 1_200_000, // ৳12,000/g
            'silver_price_per_gram_paisa' => 18_500,  // ৳185/g
            'gold_nisab_grams' => 87.480,
            'silver_nisab_grams' => 612.360,
            'default_basis' => 'silver',
            'effective_at' => now(),
            'is_active' => true,
        ]);
    }

    /**
     * @param  array{
     *   gold_grams?: float,
     *   silver_grams?: float,
     *   cash_paisa?: int,
     *   bank_paisa?: int,
     *   business_goods_paisa?: int,
     *   receivables_paisa?: int,
     *   liabilities_paisa?: int,
     *   basis?: string
     * }  $input
     * @return array{
     *   gold_value_paisa: int,
     *   silver_value_paisa: int,
     *   total_assets_paisa: int,
     *   total_liabilities_paisa: int,
     *   net_zakatable_paisa: int,
     *   nisab_threshold_paisa: int,
     *   gold_nisab_paisa: int,
     *   silver_nisab_paisa: int,
     *   basis: string,
     *   is_zakat_payable: bool,
     *   zakat_due_paisa: int,
     *   rate: ZakatNisabRate
     * }
     */
    public function calculate(array $input, ?ZakatNisabRate $rate = null): array
    {
        $rate ??= $this->activeNisab();

        $goldGrams = max(0.0, (float) ($input['gold_grams'] ?? 0));
        $silverGrams = max(0.0, (float) ($input['silver_grams'] ?? 0));
        $cashPaisa = max(0, (int) ($input['cash_paisa'] ?? 0));
        $bankPaisa = max(0, (int) ($input['bank_paisa'] ?? 0));
        $businessGoodsPaisa = max(0, (int) ($input['business_goods_paisa'] ?? 0));
        $receivablesPaisa = max(0, (int) ($input['receivables_paisa'] ?? 0));
        $liabilitiesPaisa = max(0, (int) ($input['liabilities_paisa'] ?? 0));

        $goldValuePaisa = (int) round($goldGrams * $rate->gold_price_per_gram_paisa);
        $silverValuePaisa = (int) round($silverGrams * $rate->silver_price_per_gram_paisa);

        $totalAssetsPaisa = $goldValuePaisa
            + $silverValuePaisa
            + $cashPaisa
            + $bankPaisa
            + $businessGoodsPaisa
            + $receivablesPaisa;

        $netZakatablePaisa = max(0, $totalAssetsPaisa - $liabilitiesPaisa);

        $goldNisabPaisa = (int) round(((float) $rate->gold_nisab_grams) * $rate->gold_price_per_gram_paisa);
        $silverNisabPaisa = (int) round(((float) $rate->silver_nisab_grams) * $rate->silver_price_per_gram_paisa);

        $basis = in_array($input['basis'] ?? $rate->default_basis, ['gold', 'silver'], true)
            ? (string) ($input['basis'] ?? $rate->default_basis)
            : 'silver';

        $thresholdPaisa = $basis === 'gold' ? $goldNisabPaisa : $silverNisabPaisa;
        $isPayable = $netZakatablePaisa >= $thresholdPaisa && $thresholdPaisa > 0;
        // 2.5% = 1/40th of net zakatable wealth
        $zakatDuePaisa = $isPayable ? (int) round($netZakatablePaisa * 0.025) : 0;

        return [
            'gold_value_paisa' => $goldValuePaisa,
            'silver_value_paisa' => $silverValuePaisa,
            'total_assets_paisa' => $totalAssetsPaisa,
            'total_liabilities_paisa' => $liabilitiesPaisa,
            'net_zakatable_paisa' => $netZakatablePaisa,
            'nisab_threshold_paisa' => $thresholdPaisa,
            'gold_nisab_paisa' => $goldNisabPaisa,
            'silver_nisab_paisa' => $silverNisabPaisa,
            'basis' => $basis,
            'is_zakat_payable' => $isPayable,
            'zakat_due_paisa' => $zakatDuePaisa,
            'rate' => $rate,
        ];
    }

    public function formatPaisa(int $paisa, ?string $locale = null): string
    {
        return Money::fromPaisa($paisa)->format($locale);
    }
}
