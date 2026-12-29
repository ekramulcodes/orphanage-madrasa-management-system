<?php

declare(strict_types=1);

namespace App\Filament\Resources\CmsGalleryAlbumResource\Pages;

use App\Filament\Resources\CmsGalleryAlbumResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCmsGalleryAlbums extends ManageRecords
{
    protected static string $resource = CmsGalleryAlbumResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
