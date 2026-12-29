<?php

declare(strict_types=1);

namespace App\Policies;

class CmsSliderPolicy extends BaseMadrasaPolicy
{
    protected function moduleKey(): string
    {
        return 'cms';
    }
}
