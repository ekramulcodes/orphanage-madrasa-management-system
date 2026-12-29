<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\CmsGalleryAlbumResource\Pages;
use App\Models\CmsGalleryAlbum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CmsGalleryAlbumResource extends BaseMadrasaResource
{
    protected static ?string $model = CmsGalleryAlbum::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 50;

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
        return app()->getLocale() === 'bn' ? 'গ্যালারি অ্যালবাম' : 'Gallery Albums';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Album (Child Protection Enforced: No Orphan Faces Allowed)')
                ->columns(2)
                ->schema([
                    TextInput::make('slug')->required()->unique(ignoreRecord: true),
                    TextInput::make('sort_order')->numeric()->default(0),
                    TextInput::make('title_bn')->required(),
                    TextInput::make('title_en')->required(),
                    Textarea::make('description_bn')->rows(2),
                    Textarea::make('description_en')->rows(2),
                    Toggle::make('child_safe_verified')
                        ->label('Confirmed: Contains NO identifiable orphan faces or PII')
                        ->accepted()
                        ->default(true)
                        ->required(),
                    Toggle::make('is_published')->default(true),
                ]),
            Repeater::make('items')
                ->relationship()
                ->orderColumn('sort_order')
                ->columns(2)
                ->schema([
                    Select::make('media_type')->options(['image' => 'Image', 'video' => 'Video URL'])->default('image')->required(),
                    FileUpload::make('path_or_url')->disk('public')->directory('cms/gallery')->image(),
                    TextInput::make('caption_bn'),
                    TextInput::make('caption_en'),
                    Toggle::make('contains_children_faces')
                        ->label('Contains child face? (Auto-hidden from public site if checked)')
                        ->default(false),
                ])
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title_bn')->searchable(),
                TextColumn::make('title_en')->searchable(),
                TextColumn::make('items_count')->counts('items')->label('Items'),
                IconColumn::make('child_safe_verified')->boolean()->label('Child Safe'),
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
            'index' => Pages\ManageCmsGalleryAlbums::route('/'),
        ];
    }
}
