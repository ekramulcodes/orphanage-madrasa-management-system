<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Donations\ZakatCalculatorService;
use App\Models\ZakatNisabRate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ZakatCalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculates_payable_zakat_in_integer_paisa_above_silver_nisab(): void
    {
        $rate = ZakatNisabRate::query()->create([
            'gold_price_per_gram_paisa' => 1_200_000, // ৳12,000/g
            'silver_price_per_gram_paisa' => 20_000,  // ৳200/g -> Silver Nisab ~ ৳122,472
            'gold_nisab_grams' => 87.480,
            'silver_nisab_grams' => 612.360,
            'default_basis' => 'silver',
            'effective_at' => now(),
            'is_active' => true,
        ]);

        $service = new ZakatCalculatorService();
        $result = $service->calculate([
            'basis' => 'silver',
            'cash_paisa' => 20_000_000,        // ৳200,000
            'business_goods_paisa' => 10_000_000, // ৳100,000
            'liabilities_paisa' => 10_000_000, // -৳100,000 -> Net ৳200,000
        ], $rate);

        $this->assertTrue($result['is_zakat_payable']);
        $this->assertSame(20_000_000, $result['net_zakatable_paisa']);
        $this->assertSame(500_000, $result['zakat_due_paisa']); // 2.5% of ৳200,000 = ৳5,000
    }

    public function test_returns_zero_when_net_wealth_below_nisab(): void
    {
        $rate = ZakatNisabRate::query()->create([
            'gold_price_per_gram_paisa' => 1_200_000,
            'silver_price_per_gram_paisa' => 20_000,
            'gold_nisab_grams' => 87.480,
            'silver_nisab_grams' => 612.360,
            'default_basis' => 'gold',
            'effective_at' => now(),
            'is_active' => true,
        ]);

        $service = new ZakatCalculatorService();
        $result = $service->calculate([
            'basis' => 'gold',
            'cash_paisa' => 50_000_000, // ৳500,000 < Gold Nisab (~৳10,49,760)
        ], $rate);

        $this->assertFalse($result['is_zakat_payable']);
        $this->assertSame(0, $result['zakat_due_paisa']);
    }
}
