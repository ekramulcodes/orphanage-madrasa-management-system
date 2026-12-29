<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\CmsSliderResource\Pages;
use App\Models\CmsSlider;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CmsSliderResource extends BaseMadrasaResource
{
    protected static ?string $model = CmsSlider::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static ?int $navigationSort = 30;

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
        return app()->getLocale() === 'bn' ? 'হিরো স্লাইডার' : 'Hero Sliders';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Hero Slide')
                ->columns(2)
                ->schema([
                    TextInput::make('arabic_ayah')
                        ->label('Arabic Ayah / Hadith (Optional RTL)')
                        ->extraInputAttributes(['dir' => 'rtl'])
                        ->columnSpanFull(),
                    TextInput::make('title_bn')->required()->maxLength(255),
                    TextInput::make('title_en')->required()->maxLength(255),
                    Textarea::make('subtitle_bn')->rows(2),
                    Textarea::make('subtitle_en')->rows(2),
                    TextInput::make('cta_label_bn')->maxLength(100),
                    TextInput::make('cta_label_en')->maxLength(100),
                    TextInput::make('cta_url')->maxLength(255),
                    TextInput::make('secondary_cta_label_bn')->maxLength(100),
                    TextInput::make('secondary_cta_label_en')->maxLength(100),
                    TextInput::make('secondary_cta_url')->maxLength(255),
                    TextInput::make('sort_order')->numeric()->default(0),
                    Toggle::make('is_active')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('sort_order')->sortable(),
                TextColumn::make('title_bn')->searchable()->limit(45),
                TextColumn::make('title_en')->searchable()->limit(45),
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
            'index' => Pages\ManageCmsSliders::route('/'),
        ];
    }
}
