<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\CmsDownloadResource\Pages;
use App\Models\CmsDownload;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CmsDownloadResource extends BaseMadrasaResource
{
    protected static ?string $model = CmsDownload::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-down-tray';

    protected static ?int $navigationSort = 60;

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
        return app()->getLocale() === 'bn' ? 'ডাউনলোড ফাইলসমূহ' : 'Downloads';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Downloadable File')
                ->columns(2)
                ->schema([
                    Select::make('category')->options([
                        'prospectus' => 'Prospectus',
                        'syllabus' => 'Syllabus',
                        'form' => 'Admission Form',
                        'audit' => 'Audit Report',
                        'calendar' => 'Holiday Calendar',
                        'general' => 'General',
                    ])->required(),
                    Toggle::make('is_published')->default(true),
                    TextInput::make('title_bn')->required(),
                    TextInput::make('title_en')->required(),
                    Textarea::make('description_bn')->rows(2),
                    Textarea::make('description_en')->rows(2),
                    FileUpload::make('file_path')
                        ->disk('public')
                        ->directory('cms/downloads')
                        ->acceptedFileTypes(['application/pdf'])
                        ->required()
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category')->badge(),
                TextColumn::make('title_bn')->searchable(),
                TextColumn::make('title_en')->searchable(),
                TextColumn::make('download_count')->numeric()->sortable(),
                IconColumn::make('is_published')->boolean(),
            ])
            ->filters([
                SelectFilter::make('category')->options([
                    'prospectus' => 'Prospectus',
                    'syllabus' => 'Syllabus',
                    'form' => 'Admission Form',
                    'audit' => 'Audit Report',
                    'calendar' => 'Holiday Calendar',
                ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCmsDownloads::route('/'),
        ];
    }
}
