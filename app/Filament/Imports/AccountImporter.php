<?php

namespace App\Filament\Imports;

use App\Enums\AccountStatus;
use App\Models\Account;
use App\Models\Product;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Filament\Forms\Components\Select;

class AccountImporter extends Importer
{
    protected static ?string $model = Account::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('username')
                ->label('Логин')
                ->requiredMapping()
                ->rules(['required', 'max:255'])
                ->guess(['username', 'login']),
            ImportColumn::make('password')
                ->label('Пароль')
                ->requiredMapping()
                ->rules(['required', 'max:255'])
                ->guess(['password', 'pass']),
        ];
    }

    public function resolveRecord(): ?Account
    {
        if (blank($this->data['username'] ?? null)) {
            return new Account();
        }

        return Account::firstOrNew([
            'username' => $this->data['username'],
        ]);
    }

    public static function getOptionsFormComponents(): array
    {
        return [
            Select::make('product_id')
                ->label('Продукт')
                ->options(Product::query()->orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->required(),
        ];
    }

    protected function afterFill(): void
    {
        $this->record->product_id = (int) $this->options['product_id'];
        $this->record->status = AccountStatus::Available;
        $this->record->assigned_to_order_id = null;
        $this->record->expires_at = null;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Импорт аккаунтов завершён: успешно загружено ' . number_format($import->successful_rows) . ' записей.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' Ошибок: ' . number_format($failedRowsCount) . '.';
        }

        return $body;
    }
}
