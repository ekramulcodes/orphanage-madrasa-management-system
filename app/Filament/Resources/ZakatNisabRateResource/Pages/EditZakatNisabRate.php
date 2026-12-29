<?php

declare(strict_types=1);

namespace App\Filament\Resources\ZakatNisabRateResource\Pages;

use App\Filament\Resources\ZakatNisabRateResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditZakatNisabRate extends EditRecord
{
    protected static string $resource = ZakatNisabRateResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = auth()->id();

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
