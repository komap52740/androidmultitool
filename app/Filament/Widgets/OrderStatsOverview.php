<?php

namespace App\Filament\Widgets;

use App\Enums\AccountStatus;
use App\Models\Account;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Активные аккаунты', Account::query()
                ->where('status', AccountStatus::Assigned)
                ->whereNotNull('expires_at')
                ->where('expires_at', '>', now())
                ->count())
                ->description('Выданы и ещё действуют')
                ->color('success'),
            Stat::make('Заказы сегодня', Order::query()
                ->whereDate('created_at', today())
                ->count())
                ->description('Новые заявки за текущий день')
                ->color('info'),
            Stat::make('Заказы за 7 дней', Order::query()
                ->where('created_at', '>=', now()->subDays(7))
                ->count())
                ->description('Спрос за последнюю неделю')
                ->color('warning'),
            Stat::make('Ожидают оплаты', Order::query()
                ->where('status', 'pending')
                ->count())
                ->description('Требуют проверки чека')
                ->color('danger'),
        ];
    }
}
