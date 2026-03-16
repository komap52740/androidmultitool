<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Models\Account;
use App\Models\Order;
use App\Models\Product;
use RuntimeException;

class AccountAllocator
{
    public function releaseExpiredAccountsFor(?Product $product = null): int
    {
        $query = Account::query()
            ->where('status', AccountStatus::Assigned)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now());

        if ($product) {
            $query->where('product_id', $product->id);
        }

        return $query->update([
            'status' => AccountStatus::Available,
            'assigned_to_order_id' => null,
            'expires_at' => null,
            'updated_at' => now(),
        ]);
    }

    public function reserveForOrder(Order $order): Account
    {
        $this->releaseExpiredAccountsFor($order->product);

        $account = Account::query()
            ->where('product_id', $order->product_id)
            ->where('status', AccountStatus::Available)
            ->orderBy('id')
            ->lockForUpdate()
            ->first();

        if (! $account) {
            throw new RuntimeException('Для этого товара сейчас нет свободных аккаунтов.');
        }

        return $this->assignAccountToOrder($account, $order);
    }

    public function reserveSelectedForOrder(Order $order, Account $account): Account
    {
        $this->releaseExpiredAccountsFor($order->product);

        /** @var Account|null $account */
        $account = Account::query()
            ->whereKey($account->id)
            ->lockForUpdate()
            ->first();

        if (! $account) {
            throw new RuntimeException('Выбранный аккаунт не найден.');
        }

        if ($account->product_id !== $order->product_id) {
            throw new RuntimeException('Выбранный аккаунт не относится к этому товару.');
        }

        if ($account->status !== AccountStatus::Available) {
            throw new RuntimeException('Выбранный аккаунт сейчас недоступен.');
        }

        return $this->assignAccountToOrder($account, $order);
    }

    protected function assignAccountToOrder(Account $account, Order $order): Account
    {
        $account->forceFill([
            'status' => AccountStatus::Assigned,
            'assigned_to_order_id' => $order->id,
            'expires_at' => $order->calculateAccessExpiresAt(),
        ])->save();

        return $account;
    }
}
