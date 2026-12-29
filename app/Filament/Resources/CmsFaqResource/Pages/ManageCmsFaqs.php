<?php

declare(strict_types=1);

namespace App\Filament\Resources\CmsFaqResource\Pages;

use App\Filament\Resources\CmsFaqResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCmsFaqs extends ManageRecords
{
    protected static string $resource = CmsFaqResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
