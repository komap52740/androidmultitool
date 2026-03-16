<?php

namespace App\Filament\Resources;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Filament\Resources\OrderResource\Pages;
use App\Models\Account;
use App\Models\Order;
use App\Models\Product;
use App\Services\AccountAllocator;
use App\Services\OrderFulfillmentService;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use RuntimeException;
use Throwable;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationLabel = 'Заказы';

    protected static ?string $navigationGroup = 'Продажи';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'order_number';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('order_number')
                    ->label('Номер заказа')
                    ->disabled()
                    ->dehydrated(false)
                    ->visibleOn('edit'),
                Select::make('product_id')
                    ->label('Продукт')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->required()
                    ->afterStateUpdated(function ($state, Set $set): void {
                        $set('product_slot_id', null);
                        $set('amount', null);
                    }),
                TextInput::make('customer_name')
                    ->label('Имя клиента')
                    ->required()
                    ->maxLength(255),
                TextInput::make('customer_email')
                    ->label('Email клиента')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Select::make('product_slot_id')
                    ->label('Слот аренды')
                    ->options(function (Get $get): array {
                        $product = Product::query()
                            ->with('slots')
                            ->find($get('product_id'));

                        return $product?->orderedSlots()
                            ->mapWithKeys(fn ($slot): array => [$slot->id => $slot->displayName()])
                            ->all() ?? [];
                    })
                    ->disabled(fn (Get $get): bool => blank($get('product_id')))
                    ->live()
                    ->required()
                    ->afterStateUpdated(function ($state, Set $set, Get $get): void {
                        if (blank($state) || blank($get('product_id'))) {
                            return;
                        }

                        $product = Product::query()
                            ->with('slots')
                            ->find($get('product_id'));

                        $slot = $product?->orderedSlots()->firstWhere('id', (int) $state);

                        if ($slot) {
                            $set('amount', $slot->price);
                        }
                    }),
                Placeholder::make('period_duration_preview')
                    ->label('Срок доступа')
                    ->content(function (Get $get, ?Order $record): string {
                        if (filled($get('product_id')) && filled($get('product_slot_id'))) {
                            $product = Product::query()
                                ->with('slots')
                                ->find($get('product_id'));

                            $slot = $product?->orderedSlots()->firstWhere('id', (int) $get('product_slot_id'));

                            if ($slot) {
                                return $slot->label();
                            }
                        }

                        return $record?->periodLabel() ?? 'Выберите продукт и слот';
                    }),
                TextInput::make('amount')
                    ->label('Сумма')
                    ->numeric()
                    ->required()
                    ->prefix('RUB'),
                Select::make('status')
                    ->label('Статус')
                    ->options(OrderStatus::options())
                    ->required()
                    ->default(OrderStatus::Pending->value),
                Placeholder::make('issued_account')
                    ->label('Выданный аккаунт')
                    ->content(fn (?Order $record): string => $record?->account?->username ?? 'Не выдан')
                    ->visibleOn('edit'),
                Placeholder::make('payment_receipt_preview')
                    ->label('Чек от клиента')
                    ->content(function (?Order $record): HtmlString|string {
                        if (! $record?->hasPaymentReceipt()) {
                            return 'Чек ещё не загружен';
                        }

                        $url = e($record->paymentReceiptUrl());
                        $filename = e($record->paymentReceiptFilename() ?? 'receipt');
                        $uploadedAt = e($record->payment_receipt_uploaded_at?->format('d.m.Y H:i') ?? 'только что');

                        if ($record->paymentReceiptIsImage()) {
                            return new HtmlString(
                                "<div class='space-y-3'>"
                                . "<p class='text-sm text-gray-500'>Загружен: {$uploadedAt}</p>"
                                . "<a href='{$url}' target='_blank' class='text-primary-600 underline'>Открыть чек</a>"
                                . "<img src='{$url}' alt='Чек {$filename}' class='max-h-80 rounded-xl border border-gray-200'>"
                                . '</div>'
                            );
                        }

                        return new HtmlString(
                            "<div class='space-y-3'>"
                            . "<p class='text-sm text-gray-500'>Загружен: {$uploadedAt}</p>"
                            . "<a href='{$url}' target='_blank' class='text-primary-600 underline'>Открыть файл {$filename}</a>"
                            . '</div>'
                        );
                    })
                    ->visibleOn('edit')
                    ->columnSpanFull(),
                DateTimePicker::make('paid_at')
                    ->label('Оплачен в')
                    ->seconds(false),
                DateTimePicker::make('completed_at')
                    ->label('Завершён в')
                    ->seconds(false),
                DateTimePicker::make('access_expires_at')
                    ->label('Доступ до')
                    ->seconds(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label('Номер')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('product.name')
                    ->label('Продукт')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label('Клиент')
                    ->searchable(),
                TextColumn::make('customer_email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('payment_receipt_uploaded_at')
                    ->label('Чек')
                    ->state(fn (Order $record): string => $record->hasPaymentReceipt() ? 'Загружен' : 'Не загружен')
                    ->badge()
                    ->color(fn (Order $record): string => $record->hasPaymentReceipt() ? 'success' : 'gray'),
                TextColumn::make('period_label')
                    ->label('Срок')
                    ->state(fn (Order $record): string => $record->periodLabel()),
                TextColumn::make('amount')
                    ->label('Сумма')
                    ->formatStateUsing(fn (int $state): string => number_format($state, 0, ',', ' ') . ' RUB')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state instanceof OrderStatus ? $state->label() : OrderStatus::from($state)->label())
                    ->color(fn (Order $record): string => $record->status->color()),
                TextColumn::make('account.username')
                    ->label('Аккаунт')
                    ->placeholder('Не выдан'),
                TextColumn::make('created_at')
                    ->label('Создан')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Статус')
                    ->options(OrderStatus::options()),
            ])
            ->actions([
                Tables\Actions\Action::make('viewReceipt')
                    ->label('Открыть чек')
                    ->icon('heroicon-o-paper-clip')
                    ->visible(fn (Order $record): bool => $record->hasPaymentReceipt())
                    ->url(fn (Order $record): string => $record->paymentReceiptUrl() ?? '#', shouldOpenInNewTab: true),
                Tables\Actions\Action::make('confirmPayment')
                    ->label('Подтвердить оплату')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn (Order $record): bool => $record->status !== OrderStatus::Completed)
                    ->requiresConfirmation()
                    ->fillForm([
                        'assignment_mode' => 'auto',
                    ])
                    ->form([
                        Select::make('assignment_mode')
                            ->label('Выдача аккаунта')
                            ->options([
                                'auto' => 'Автоматически выбрать свободный',
                                'manual' => 'Выбрать вручную из базы',
                            ])
                            ->default('auto')
                            ->live()
                            ->required(),
                        Select::make('account_id')
                            ->label('Аккаунт из базы')
                            ->helperText('В списке только свободные аккаунты выбранного товара.')
                            ->options(fn (?Order $record): array => $record ? static::availableAccountOptions($record) : [])
                            ->searchable()
                            ->preload()
                            ->visible(fn (Get $get): bool => $get('assignment_mode') === 'manual')
                            ->required(fn (Get $get): bool => $get('assignment_mode') === 'manual'),
                    ])
                    ->action(function (Order $record, array $data, OrderFulfillmentService $service): void {
                        try {
                            $selectedAccount = filled($data['account_id'] ?? null)
                                ? Account::query()->find($data['account_id'])
                                : null;

                            if (($data['assignment_mode'] ?? 'auto') === 'manual' && ! $selectedAccount) {
                                throw new RuntimeException('Выбранный аккаунт не найден.');
                            }

                            $service->confirmPayment($record, $selectedAccount);

                            Notification::make()
                                ->title('Оплата подтверждена')
                                ->body(
                                    ($data['assignment_mode'] ?? 'auto') === 'manual'
                                        ? 'Аккаунт назначен вручную и письмо отправлено клиенту.'
                                        : 'Свободный аккаунт назначен автоматически и письмо отправлено клиенту.'
                                )
                                ->success()
                                ->send();
                        } catch (Throwable $exception) {
                            Notification::make()
                                ->title('Не удалось подтвердить оплату')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Order::query()
            ->where('status', OrderStatus::Pending)
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    protected static function availableAccountOptions(Order $record): array
    {
        if (blank($record->product_id)) {
            return [];
        }

        $record->loadMissing('product');

        if ($record->product) {
            app(AccountAllocator::class)->releaseExpiredAccountsFor($record->product);
        }

        return Account::query()
            ->where('product_id', $record->product_id)
            ->where('status', AccountStatus::Available)
            ->orderBy('id')
            ->get()
            ->mapWithKeys(fn (Account $account): array => [$account->id => $account->username])
            ->all();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
