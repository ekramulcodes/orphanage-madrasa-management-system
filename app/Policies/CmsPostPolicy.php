<?php

declare(strict_types=1);

namespace App\Policies;

class CmsPostPolicy extends BaseMadrasaPolicy
{
    protected function moduleKey(): string
    {
        return 'cms';
    }
}
