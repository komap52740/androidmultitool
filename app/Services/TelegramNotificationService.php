<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Throwable;

class TelegramNotificationService
{
    public function sendNewOrderNotification(Order $order): void
    {
        $settings = Setting::current();

        if (blank($settings->admin_telegram_bot_token) || blank($settings->admin_telegram_chat_id)) {
            return;
        }

        $message = implode("\n", [
            'Новый заказ UnlockRental',
            "Заказ: {$order->order_number}",
            "Товар: {$order->product->name}",
            "Период: {$order->periodLabel()}",
            "Сумма: {$order->amount} RUB",
            "Клиент: {$order->customer_name} <{$order->customer_email}>",
        ]);

        try {
            Http::asForm()
                ->timeout(10)
                ->post("https://api.telegram.org/bot{$settings->admin_telegram_bot_token}/sendMessage", [
                    'chat_id' => $settings->admin_telegram_chat_id,
                    'text' => $message,
                ])
                ->throw();
        } catch (Throwable) {
            // Telegram-уведомление опционально, не блокируем заказ при ошибке.
        }
    }

    public function sendReceiptUploadedNotification(Order $order): void
    {
        $settings = Setting::current();

        if (blank($settings->admin_telegram_bot_token) || blank($settings->admin_telegram_chat_id)) {
            return;
        }

        $message = implode("\n", [
            'К заказу загружен чек',
            "Заказ: {$order->order_number}",
            "Товар: {$order->product->name}",
            "Клиент: {$order->customer_name} <{$order->customer_email}>",
            "Страница заказа: " . route('orders.show', $order->public_id),
        ]);

        try {
            Http::asForm()
                ->timeout(10)
                ->post("https://api.telegram.org/bot{$settings->admin_telegram_bot_token}/sendMessage", [
                    'chat_id' => $settings->admin_telegram_chat_id,
                    'text' => $message,
                ])
                ->throw();
        } catch (Throwable) {
            // Уведомление опционально.
        }
    }
}
