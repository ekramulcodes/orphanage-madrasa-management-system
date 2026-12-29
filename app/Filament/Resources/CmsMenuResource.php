<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\CmsMenuResource\Pages;
use App\Models\CmsMenu;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CmsMenuResource extends BaseMadrasaResource
{
    protected static ?string $model = CmsMenu::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bars-3';

    protected static ?int $navigationSort = 40;

    public static function moduleKey(): string
    {
        return 'cms';
    }

    public static function getNavigationGroup(): ?string
    {
        return __('madrasa.nav.cms');
    }

    public static function getPluralModelLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'নেভিগেশন মেনু' : 'Navigation Menus';
    }

    public static function form(Schema $schema): Schema
    {
        $moduleOptions = collect((array) config('madrasa.modules', []))
            ->mapWithKeys(static fn (array $m, string $k): array => [$k => "{$m['code']} - {$m['name_en']}"])
            ->all();

        return $schema->components([
            Section::make('Menu')
                ->columns(2)
                ->schema([
                    TextInput::make('location')->required()->unique(ignoreRecord: true),
                    TextInput::make('name')->required(),
                ]),
            Repeater::make('items')
                ->relationship()
                ->orderColumn('sort_order')
                ->columns(3)
                ->schema([
                    TextInput::make('label_bn')->required(),
                    TextInput::make('label_en')->required(),
                    TextInput::make('url')->required(),
                    Select::make('module_key')->options($moduleOptions)->nullable()->label('Require Module'),
                    Toggle::make('is_active')->default(true),
                    Toggle::make('open_in_new_tab')->default(false),
                ])
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('location')->badge(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('items_count')->counts('items')->label('Items'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCmsMenus::route('/'),
            'edit' => Pages\EditCmsMenu::route('/{record}/edit'),
        ];
    }
}
