<?php

declare(strict_types=1);

namespace App\Filament\Resources\CmsDownloadResource\Pages;

use App\Filament\Resources\CmsDownloadResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCmsDownloads extends ManageRecords
{
    protected static string $resource = CmsDownloadResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
