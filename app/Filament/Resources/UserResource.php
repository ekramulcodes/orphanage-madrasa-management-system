<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UserResource extends BaseMadrasaResource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 20;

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
        return app()->getLocale() === 'bn' ? 'ব্যবহারকারী' : 'User';
    }

    public static function getPluralModelLabel(): string
    {
        return app()->getLocale() === 'bn' ? 'ব্যবহারকারী ও ভূমিকা' : 'Users & Roles';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(app()->getLocale() === 'bn' ? 'ব্যবহারকারীর তথ্য' : 'User Account')
                ->columns(2)
                ->schema([
                    TextInput::make('name')->required()->maxLength(255),
                    TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
                    TextInput::make('phone')->tel()->maxLength(32),
                    Select::make('branch_id')
                        ->relationship('branch', 'name_en')
                        ->searchable()
                        ->preload(),
                    Select::make('roles')
                        ->relationship('roles', 'name')
                        ->multiple()
                        ->preload()
                        ->searchable()
                        ->required(),
                    Select::make('locale')
                        ->options(['bn' => 'বাংলা', 'en' => 'English'])
                        ->default('bn')
                        ->required(),
                    TextInput::make('password')
                        ->password()
                        ->revealable()
                        ->dehydrated(static fn (?string $state): bool => filled($state))
                        ->required(static fn (string $operation): bool => $operation === 'create')
                        ->minLength(8),
                    Toggle::make('can_view_all_branches')->label('Can Access All Branches'),
                    Toggle::make('is_active')->label('Active')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('roles.name')->badge()->color('success'),
                TextColumn::make('branch.name_en')->label('Branch'),
                IconColumn::make('two_factor_active')
                    ->label('2FA')
                    ->state(static fn (User $record): bool => $record->hasTwoFactorEnabled())
                    ->boolean(),
                IconColumn::make('is_active')->boolean()->label('Active'),
            ])
            ->filters([
                SelectFilter::make('branch_id')->relationship('branch', 'name_en')->label('Branch'),
                SelectFilter::make('roles')->relationship('roles', 'name')->label('Role'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
