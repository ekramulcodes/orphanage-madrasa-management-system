<?php

declare(strict_types=1);

namespace App\Filament\Resources\ZakatNisabRateResource\Pages;

use App\Filament\Resources\ZakatNisabRateResource;
use Filament\Resources\Pages\CreateRecord;

class CreateZakatNisabRate extends CreateRecord
{
    protected static string $resource = ZakatNisabRateResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['updated_by'] = auth()->id();

        return $data;
    }
}
