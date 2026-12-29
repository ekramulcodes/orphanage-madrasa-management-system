<?php

declare(strict_types=1);

namespace App\Filament\Resources\CmsSliderResource\Pages;

use App\Filament\Resources\CmsSliderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCmsSliders extends ManageRecords
{
    protected static string $resource = CmsSliderResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
