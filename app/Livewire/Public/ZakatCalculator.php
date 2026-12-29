<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Domain\Donations\ZakatCalculatorService;
use App\Support\BanglaNumeral;
use App\Support\Money;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class ZakatCalculator extends Component
{
    public string $basis = 'silver';

    public string $gold_grams = '0';

    public string $silver_grams = '0';

    public string $cash_taka = '0';

    public string $bank_taka = '0';

    public string $business_goods_taka = '0';

    public string $receivables_taka = '0';

    public string $liabilities_taka = '0';

    public function mount(ZakatCalculatorService $calculator): void
    {
        $this->basis = $calculator->activeNisab()->default_basis;
    }

    public function resetCalculator(ZakatCalculatorService $calculator): void
    {
        $this->basis = $calculator->activeNisab()->default_basis;
        $this->gold_grams = '0';
        $this->silver_grams = '0';
        $this->cash_taka = '0';
        $this->bank_taka = '0';
        $this->business_goods_taka = '0';
        $this->receivables_taka = '0';
        $this->liabilities_taka = '0';
    }

    public function render(ZakatCalculatorService $calculator): View
    {
        $result = $calculator->calculate([
            'basis' => $this->basis,
            'gold_grams' => $this->parseFloat($this->gold_grams),
            'silver_grams' => $this->parseFloat($this->silver_grams),
            'cash_paisa' => $this->parseTakaToPaisa($this->cash_taka),
            'bank_paisa' => $this->parseTakaToPaisa($this->bank_taka),
            'business_goods_paisa' => $this->parseTakaToPaisa($this->business_goods_taka),
            'receivables_paisa' => $this->parseTakaToPaisa($this->receivables_taka),
            'liabilities_paisa' => $this->parseTakaToPaisa($this->liabilities_taka),
        ]);

        return view('livewire.public.zakat-calculator', [
            'result' => $result,
            'zakatDueMoney' => Money::fromPaisa($result['zakat_due_paisa']),
            'netWealthMoney' => Money::fromPaisa($result['net_zakatable_paisa']),
            'totalAssetsMoney' => Money::fromPaisa($result['total_assets_paisa']),
            'totalLiabilitiesMoney' => Money::fromPaisa($result['total_liabilities_paisa']),
            'goldNisabMoney' => Money::fromPaisa($result['gold_nisab_paisa']),
            'silverNisabMoney' => Money::fromPaisa($result['silver_nisab_paisa']),
            'goldRateMoney' => Money::fromPaisa($result['rate']->gold_price_per_gram_paisa),
            'silverRateMoney' => Money::fromPaisa($result['rate']->silver_price_per_gram_paisa),
        ]);
    }

    private function parseFloat(string $value): float
    {
        $clean = str_replace([',', ' '], '', BanglaNumeral::toEnglish($value));

        return is_numeric($clean) ? max(0.0, (float) $clean) : 0.0;
    }

    private function parseTakaToPaisa(string $value): int
    {
        $clean = str_replace([',', ' '], '', BanglaNumeral::toEnglish($value));

        return is_numeric($clean) ? max(0, (int) round(((float) $clean) * 100)) : 0;
    }
}
