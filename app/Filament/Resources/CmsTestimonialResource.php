<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\CmsTestimonialResource\Pages;
use App\Models\CmsTestimonial;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CmsTestimonialResource extends BaseMadrasaResource
{
    protected static ?string $model = CmsTestimonial::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

    protected static ?int $navigationSort = 80;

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
        return app()->getLocale() === 'bn' ? 'শুভাকাঙ্ক্ষীদের মতামত' : 'Testimonials';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('author_name_bn')->required(),
            TextInput::make('author_name_en')->required(),
            TextInput::make('author_role_bn'),
            TextInput::make('author_role_en'),
            Textarea::make('quote_bn')->rows(3)->required()->columnSpanFull(),
            Textarea::make('quote_en')->rows(3)->required()->columnSpanFull(),
            TextInput::make('sort_order')->numeric()->default(0),
            Toggle::make('is_published')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('author_name_bn')->searchable(),
                TextColumn::make('author_role_bn'),
                TextColumn::make('quote_bn')->limit(50),
                IconColumn::make('is_published')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCmsTestimonials::route('/'),
        ];
    }
}
