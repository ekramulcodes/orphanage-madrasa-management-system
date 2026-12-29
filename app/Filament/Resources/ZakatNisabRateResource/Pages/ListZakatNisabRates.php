<?php

declare(strict_types=1);

namespace App\Filament\Resources\ZakatNisabRateResource\Pages;

use App\Filament\Resources\ZakatNisabRateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListZakatNisabRates extends ListRecords
{
    protected static string $resource = ZakatNisabRateResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
