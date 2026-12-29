<?php

declare(strict_types=1);

namespace App\Filament\Resources\CmsMenuResource\Pages;

use App\Filament\Resources\CmsMenuResource;
use Filament\Resources\Pages\ListRecords;

class ListCmsMenus extends ListRecords
{
    protected static string $resource = CmsMenuResource::class;
}
