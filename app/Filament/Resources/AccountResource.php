<?php

namespace App\Filament\Resources;

use App\Enums\AccountStatus;
use App\Filament\Resources\AccountResource\Pages;
use App\Models\Account;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AccountResource extends Resource
{
    protected static ?string $model = Account::class;

    protected static ?string $navigationIcon = 'heroicon-o-key';

    protected static ?string $navigationLabel = 'Аккаунты';

    protected static ?string $navigationGroup = 'Каталог';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'username';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Данные аккаунта')
                    ->schema([
                        Select::make('product_id')
                            ->label('Продукт')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('username')
                            ->label('Логин')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->label('Пароль')
                            ->required()
                            ->password()
                            ->revealable()
                            ->maxLength(255),
                        Select::make('status')
                            ->label('Статус')
                            ->options(AccountStatus::options())
                            ->required()
                            ->default(AccountStatus::Available->value),
                        TextInput::make('assigned_to_order_id')
                            ->label('ID заказа')
                            ->numeric()
                            ->helperText('Обычно заполняется автоматически при подтверждении оплаты.'),
                        DateTimePicker::make('expires_at')
                            ->label('Действует до')
                            ->seconds(false),
                    ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                InfolistSection::make('Просмотр аккаунта')
                    ->schema([
                        TextEntry::make('product.name')
                            ->label('Продукт'),
                        TextEntry::make('username')
                            ->label('Логин')
                            ->copyable(),
                        TextEntry::make('password')
                            ->label('Пароль')
                            ->copyable(),
                        TextEntry::make('status')
                            ->label('Статус')
                            ->badge()
                            ->formatStateUsing(fn ($state): string => $state instanceof AccountStatus ? $state->label() : AccountStatus::from($state)->label())
                            ->color(fn (Account $record): string => $record->status->color()),
                        TextEntry::make('assignedOrder.order_number')
                            ->label('Активный заказ')
                            ->placeholder('Нет'),
                        TextEntry::make('expires_at')
                            ->label('Срок действия')
                            ->dateTime('d.m.Y H:i')
                            ->placeholder('Не назначен'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('product.name')
                    ->label('Продукт')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('username')
                    ->label('Логин')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state instanceof AccountStatus ? $state->label() : AccountStatus::from($state)->label())
                    ->color(fn (Account $record): string => $record->status->color()),
                TextColumn::make('assignedOrder.order_number')
                    ->label('Заказ')
                    ->placeholder('Свободен'),
                TextColumn::make('expires_at')
                    ->label('Действует до')
                    ->dateTime('d.m.Y H:i')
                    ->placeholder('Не назначен'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Статус')
                    ->options(AccountStatus::options()),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAccounts::route('/'),
            'create' => Pages\CreateAccount::route('/create'),
            'view' => Pages\ViewAccount::route('/{record}'),
            'edit' => Pages\EditAccount::route('/{record}/edit'),
        ];
    }
}
