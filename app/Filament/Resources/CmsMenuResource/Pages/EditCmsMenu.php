<?php

declare(strict_types=1);

namespace App\Filament\Resources\CmsMenuResource\Pages;

use App\Filament\Resources\CmsMenuResource;
use Filament\Resources\Pages\EditRecord;

class EditCmsMenu extends EditRecord
{
    protected static string $resource = CmsMenuResource::class;
}
