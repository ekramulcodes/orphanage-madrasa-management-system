<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\BranchResource\Pages;
use App\Models\Branch;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BranchResource extends BaseMadrasaResource
{
    protected static ?string $model = Branch::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?int $navigationSort = 10;

    public static function moduleKey(): string
    {
        return 'system';
    }

    public static function getNavigationGroup(): ?string
    {
        return __('madrasa.nav.system');
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'শাখা' : 'Branch';
    }

    public static function getPluralModelLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'শাখাসমূহ' : 'Branches';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(app()->getLocale() === 'bn' ? 'শাখার তথ্য' : 'Campus Details')
                ->columns(2)
                ->schema([
                    TextInput::make('code')->required()->maxLength(32)->unique(ignoreRecord: true),
                    TextInput::make('registration_no')->maxLength(100),
                    TextInput::make('name_bn')->label('Name (Bangla)')->required()->maxLength(255),
                    TextInput::make('name_en')->label('Name (English)')->required()->maxLength(255),
                    TextInput::make('address_bn')->label('Address (Bangla)')->maxLength(255),
                    TextInput::make('address_en')->label('Address (English)')->maxLength(255),
                    TextInput::make('phone')->tel()->maxLength(32),
                    TextInput::make('email')->email()->maxLength(255),
                    Toggle::make('is_main')->label('Main Campus'),
                    Toggle::make('is_active')->label('Active')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->searchable()->sortable()->badge(),
                TextColumn::make('name_bn')->label('Bangla Name')->searchable(),
                TextColumn::make('name_en')->label('English Name')->searchable(),
                TextColumn::make('phone'),
                IconColumn::make('is_main')->boolean()->label('Main'),
                IconColumn::make('is_active')->boolean()->label('Active'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBranches::route('/'),
            'create' => Pages\CreateBranch::route('/create'),
            'edit' => Pages\EditBranch::route('/{record}/edit'),
        ];
    }
}
