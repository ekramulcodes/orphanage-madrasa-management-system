<?php

declare(strict_types=1);

namespace App\Policies;

class ZakatNisabRatePolicy extends BaseMadrasaPolicy
{
    protected function moduleKey(): string
    {
        return 'donations';
    }
}
