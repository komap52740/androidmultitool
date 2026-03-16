<?php

namespace App\Filament\Resources;

use App\Enums\DurationUnit;
use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Продукты';

    protected static ?string $navigationGroup = 'Каталог';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Основная информация')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Название')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', Str::slug((string) $state))),
                                TextInput::make('slug')
                                    ->label('SEO URL')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true),
                            ]),
                        Textarea::make('short_description')
                            ->label('Краткое описание')
                            ->rows(3)
                            ->maxLength(500),
                        RichEditor::make('description')
                            ->label('Полное описание')
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('editor-attachments')
                            ->columnSpanFull(),
                        FileUpload::make('screenshots')
                            ->label('Скриншоты')
                            ->multiple()
                            ->reorderable()
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('screenshots')
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label('Активен')
                            ->default(true),
                    ]),
                Section::make('Слоты аренды')
                    ->description('Можно добавлять любое количество слотов. Срок указывается в часах, днях или месяцах.')
                    ->schema([
                        Repeater::make('slots')
                            ->relationship()
                            ->label('Слоты')
                            ->addActionLabel('Добавить слот')
                            ->reorderableWithButtons()
                            ->orderColumn('sort_order')
                            ->collapsible()
                            ->defaultItems(0)
                            ->minItems(1)
                            ->itemLabel(function (array $state): ?string {
                                $value = (int) ($state['duration_value'] ?? 0);
                                $unit = filled($state['duration_unit'] ?? null)
                                    ? DurationUnit::tryFrom((string) $state['duration_unit'])
                                    : null;
                                $price = (int) ($state['price'] ?? 0);

                                if (! $value || ! $unit) {
                                    return 'Новый слот';
                                }

                                return $unit->format($value) . ' · ' . number_format($price, 0, ',', ' ') . ' RUB';
                            })
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextInput::make('duration_value')
                                            ->label('Срок')
                                            ->numeric()
                                            ->integer()
                                            ->minValue(1)
                                            ->required()
                                            ->helperText('Например: 6 часов, 7 дней или 1 месяц'),
                                        Select::make('duration_unit')
                                            ->label('Единица')
                                            ->options(DurationUnit::options())
                                            ->default(DurationUnit::Hours->value)
                                            ->required(),
                                        TextInput::make('price')
                                            ->label('Цена')
                                            ->numeric()
                                            ->integer()
                                            ->minValue(1)
                                            ->prefix('RUB')
                                            ->required(),
                                    ]),
                            ]),
                        TextInput::make('sort_order')
                            ->label('Порядок сортировки')
                            ->numeric()
                            ->default(0),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label('URL')
                    ->copyable()
                    ->toggleable(),
                TextColumn::make('lowest_price')
                    ->label('Цена от')
                    ->state(fn (Product $record): int => $record->lowestPrice())
                    ->formatStateUsing(fn (int $state): string => number_format($state, 0, ',', ' ') . ' RUB'),
                TextColumn::make('slots_count')
                    ->label('Слотов')
                    ->counts('slots'),
                TextColumn::make('accounts_count')
                    ->label('Аккаунтов')
                    ->counts('accounts'),
                TextColumn::make('orders_count')
                    ->label('Заказов')
                    ->counts('orders'),
                IconColumn::make('is_active')
                    ->label('Активен')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Активность'),
            ])
            ->actions([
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
