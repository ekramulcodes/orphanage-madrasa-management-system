<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\CmsFaqResource\Pages;
use App\Models\CmsFaq;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CmsFaqResource extends BaseMadrasaResource
{
    protected static ?string $model = CmsFaq::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?int $navigationSort = 70;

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
        return app()->getLocale() === 'bn' ? 'সাধারণ জিজ্ঞাসা (FAQ)' : 'FAQs';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('category')->options([
                'general' => 'General',
                'admission' => 'Admission',
                'zakat' => 'Zakat & Donations',
                'sponsorship' => 'Child Protection & Sponsorship',
            ])->default('general')->required(),
            TextInput::make('sort_order')->numeric()->default(0),
            TextInput::make('question_bn')->required()->columnSpanFull(),
            TextInput::make('question_en')->required()->columnSpanFull(),
            Textarea::make('answer_bn')->rows(3)->required()->columnSpanFull(),
            Textarea::make('answer_en')->rows(3)->required()->columnSpanFull(),
            Toggle::make('is_published')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('category')->badge(),
                TextColumn::make('question_bn')->searchable()->limit(50),
                TextColumn::make('question_en')->searchable()->limit(50),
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
            'index' => Pages\ManageCmsFaqs::route('/'),
        ];
    }
}
