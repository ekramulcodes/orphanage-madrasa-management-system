<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\ZakatNisabRateResource\Pages;
use App\Models\ZakatNisabRate;
use App\Support\Money;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ZakatNisabRateResource extends BaseMadrasaResource
{
    protected static ?string $model = ZakatNisabRate::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calculator';

    protected static ?int $navigationSort = 30;

    public static function moduleKey(): string
    {
        return 'donations';
    }

    public static function getNavigationGroup(): ?string
    {
        return __('madrasa.nav.finance');
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'যাকাত নিসাব হার' : 'Zakat Nisab Rate';
    }

    public static function getPluralModelLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'যাকাত নিসাব হারসমূহ' : 'Zakat Nisab Rates';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(app()->getLocale() === 'bn' ? 'স্বর্ণ ও রূপার বাজারদর (পয়সায়)' : 'Gold & Silver Rates')
                ->columns(2)
                ->schema([
                    TextInput::make('gold_price_per_gram_paisa')
                        ->label('Gold Price / Gram (in Paisa, e.g. 1200000 = ৳12,000)')
                        ->numeric()
                        ->required(),
                    TextInput::make('silver_price_per_gram_paisa')
                        ->label('Silver Price / Gram (in Paisa, e.g. 18500 = ৳185)')
                        ->numeric()
                        ->required(),
                    TextInput::make('gold_nisab_grams')->numeric()->default(87.480)->required(),
                    TextInput::make('silver_nisab_grams')->numeric()->default(612.360)->required(),
                    Select::make('default_basis')
                        ->options(['silver' => 'Silver (Recommended)', 'gold' => 'Gold'])
                        ->default('silver')
                        ->required(),
                    DateTimePicker::make('effective_at')->default(now())->required(),
                    TextInput::make('source_note_bn')->label('Source Note (Bangla)'),
                    TextInput::make('source_note_en')->label('Source Note (English)'),
                    Toggle::make('is_active')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('effective_at', 'desc')
            ->columns([
                TextColumn::make('gold_price_per_gram_paisa')
                    ->label('Gold / g')
                    ->formatStateUsing(static fn (int $state): string => Money::fromPaisa($state)->format()),
                TextColumn::make('silver_price_per_gram_paisa')
                    ->label('Silver / g')
                    ->formatStateUsing(static fn (int $state): string => Money::fromPaisa($state)->format()),
                TextColumn::make('default_basis')->badge(),
                TextColumn::make('effective_at')->dateTime('d M Y H:i')->sortable(),
                IconColumn::make('is_active')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListZakatNisabRates::route('/'),
            'create' => Pages\CreateZakatNisabRate::route('/create'),
            'edit' => Pages\EditZakatNisabRate::route('/{record}/edit'),
        ];
    }
}
