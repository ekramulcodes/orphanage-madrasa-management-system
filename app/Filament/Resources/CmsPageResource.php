<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\CmsPageResource\Pages;
use App\Models\CmsPage;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CmsPageResource extends BaseMadrasaResource
{
    protected static ?string $model = CmsPage::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 10;

    public static function moduleKey(): string
    {
        return 'cms';
    }

    public static function getNavigationGroup(): ?string
    {
        return __('madrasa.nav.cms');
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'পৃষ্ঠা' : 'Page';
    }

    public static function getPluralModelLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'ওয়েব পেজসমূহ' : 'CMS Pages';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Page Metadata')
                ->columns(2)
                ->schema([
                    TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(150),
                    Toggle::make('is_published')->default(true),
                    TextInput::make('title_bn')->label('Title (Bangla)')->required()->maxLength(255),
                    TextInput::make('title_en')->label('Title (English)')->required()->maxLength(255),
                ]),
            Tabs::make('Content')
                ->tabs([
                    Tab::make('বাংলা (Bangla)')
                        ->schema([
                            RichEditor::make('body_bn')->label('Body (Bangla)')->columnSpanFull(),
                        ]),
                    Tab::make('English')
                        ->schema([
                            RichEditor::make('body_en')->label('Body (English)')->columnSpanFull(),
                        ]),
                    Tab::make('العربية (Arabic RTL)')
                        ->schema([
                            Textarea::make('body_ar')
                                ->label('Arabic Content (Optional RTL Block)')
                                ->rows(6)
                                ->extraInputAttributes(['dir' => 'rtl', 'class' => 'font-arabic text-right']),
                        ]),
                    Tab::make('SEO & Open Graph')
                        ->columns(2)
                        ->schema([
                            TextInput::make('meta_title_bn')->maxLength(160),
                            TextInput::make('meta_title_en')->maxLength(160),
                            Textarea::make('meta_description_bn')->rows(2),
                            Textarea::make('meta_description_en')->rows(2),
                        ]),
                ])
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('slug')->searchable()->sortable()->badge(),
                TextColumn::make('title_bn')->label('Bangla Title')->searchable(),
                TextColumn::make('title_en')->label('English Title')->searchable(),
                IconColumn::make('is_published')->boolean(),
                TextColumn::make('updated_at')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_published'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->hidden(static fn (CmsPage $record): bool => $record->is_system),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCmsPages::route('/'),
            'create' => Pages\CreateCmsPage::route('/create'),
            'edit' => Pages\EditCmsPage::route('/{record}/edit'),
        ];
    }
}
