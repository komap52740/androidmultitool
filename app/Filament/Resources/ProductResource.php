<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms\Set;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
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
                                    ->afterStateUpdated(fn (?string $state, Set $set) => $set('slug', Str::slug((string) $state))),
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
                Section::make('Тарифы и сроки')
                    ->description('Для каждого варианта можно отдельно задать длительность в часах и цену. Например: 6, 24, 168 или 720 часов.')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                Grid::make(1)
                                    ->schema([
                                        TextInput::make('duration_6_hours')
                                            ->label('Вариант 1, часов')
                                            ->numeric()
                                            ->integer()
                                            ->minValue(1)
                                            ->required()
                                            ->suffix('ч'),
                                        TextInput::make('price_6_hours')
                                            ->label('Цена 1')
                                            ->numeric()
                                            ->required()
                                            ->prefix('RUB'),
                                    ]),
                                Grid::make(1)
                                    ->schema([
                                        TextInput::make('duration_24_hours')
                                            ->label('Вариант 2, часов')
                                            ->numeric()
                                            ->integer()
                                            ->minValue(1)
                                            ->required()
                                            ->suffix('ч'),
                                        TextInput::make('price_24_hours')
                                            ->label('Цена 2')
                                            ->numeric()
                                            ->required()
                                            ->prefix('RUB'),
                                    ]),
                                Grid::make(1)
                                    ->schema([
                                        TextInput::make('duration_7_days')
                                            ->label('Вариант 3, часов')
                                            ->numeric()
                                            ->integer()
                                            ->minValue(1)
                                            ->required()
                                            ->suffix('ч'),
                                        TextInput::make('price_7_days')
                                            ->label('Цена 3')
                                            ->numeric()
                                            ->required()
                                            ->prefix('RUB'),
                                    ]),
                                Grid::make(1)
                                    ->schema([
                                        TextInput::make('duration_30_days')
                                            ->label('Вариант 4, часов')
                                            ->numeric()
                                            ->integer()
                                            ->minValue(1)
                                            ->required()
                                            ->suffix('ч'),
                                        TextInput::make('price_30_days')
                                            ->label('Цена 4')
                                            ->numeric()
                                            ->required()
                                            ->prefix('RUB'),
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
                TextColumn::make('price_24_hours')
                    ->label('Цена 2')
                    ->formatStateUsing(fn (int $state): string => number_format($state, 0, ',', ' ') . ' RUB')
                    ->sortable(),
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
