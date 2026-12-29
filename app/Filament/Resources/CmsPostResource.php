<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\CmsPostResource\Pages;
use App\Models\CmsPost;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CmsPostResource extends BaseMadrasaResource
{
    protected static ?string $model = CmsPost::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';

    protected static ?int $navigationSort = 20;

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
        return app()->getLocale() === 'bn' ? 'নোটিশ / সংবাদ / অনুষ্ঠান' : 'Post (Notice / News / Event)';
    }

    public static function getPluralModelLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'নোটিশ, সংবাদ ও অনুষ্ঠান' : 'Notices, News & Events';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Post Details')
                ->columns(2)
                ->schema([
                    Select::make('type')
                        ->options([
                            CmsPost::TYPE_NOTICE => 'Notice (নোটিশ)',
                            CmsPost::TYPE_NEWS => 'News (সংবাদ)',
                            CmsPost::TYPE_EVENT => 'Event (অনুষ্ঠান)',
                        ])
                        ->required(),
                    TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(180),
                    TextInput::make('title_bn')->label('Title (Bangla)')->required()->maxLength(255),
                    TextInput::make('title_en')->label('Title (English)')->required()->maxLength(255),
                    Textarea::make('excerpt_bn')->label('Short Summary (Bangla)')->rows(2),
                    Textarea::make('excerpt_en')->label('Short Summary (English)')->rows(2),
                    RichEditor::make('body_bn')->label('Body (Bangla)')->required()->columnSpanFull(),
                    RichEditor::make('body_en')->label('Body (English)')->columnSpanFull(),
                    Textarea::make('body_ar')
                        ->label('Arabic Block (Optional RTL)')
                        ->rows(3)
                        ->extraInputAttributes(['dir' => 'rtl'])
                        ->columnSpanFull(),
                    DateTimePicker::make('published_at')->default(now()),
                    DateTimePicker::make('event_starts_at')->label('Event Starts At (Events Only)'),
                    TextInput::make('event_location_bn')->label('Event Location (Bangla)'),
                    TextInput::make('event_location_en')->label('Event Location (English)'),
                    FileUpload::make('attachment_path')
                        ->disk('public')
                        ->directory('cms/attachments')
                        ->acceptedFileTypes(['application/pdf']),
                    Toggle::make('is_pinned')->label('Pin to Top'),
                    Toggle::make('is_published')->label('Published')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('type')->badge()->color(static fn (string $state): string => match ($state) {
                    CmsPost::TYPE_NOTICE => 'warning',
                    CmsPost::TYPE_EVENT => 'info',
                    default => 'success',
                }),
                TextColumn::make('title_bn')->label('Title (BN)')->searchable()->limit(45),
                TextColumn::make('title_en')->label('Title (EN)')->searchable()->limit(40),
                IconColumn::make('is_pinned')->boolean()->label('Pinned'),
                IconColumn::make('is_published')->boolean()->label('Published'),
                TextColumn::make('published_at')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')->options([
                    CmsPost::TYPE_NOTICE => 'Notice',
                    CmsPost::TYPE_NEWS => 'News',
                    CmsPost::TYPE_EVENT => 'Event',
                ]),
                TernaryFilter::make('is_published'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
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
            'index' => Pages\ListCmsPosts::route('/'),
            'create' => Pages\CreateCmsPost::route('/create'),
            'edit' => Pages\EditCmsPost::route('/{record}/edit'),
        ];
    }
}
