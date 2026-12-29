<?php

declare(strict_types=1);

namespace App\Policies;

class CmsDownloadPolicy extends BaseMadrasaPolicy
{
    protected function moduleKey(): string
    {
        return 'cms';
    }
}
