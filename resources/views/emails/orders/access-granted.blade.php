<x-mail::message>
# Доступ активирован

Оплата по заказу **{{ $order->order_number }}** подтверждена. Ниже данные для входа:

- Продукт: **{{ $order->product->name }}**
- Логин: **{{ $order->account?->username }}**
- Пароль: **{{ $order->account?->password }}**
- Доступ активен до: **{{ $order->access_expires_at?->format('d.m.Y H:i') }}**

Используйте аккаунт только в рамках оплаченного периода. Если возникнут вопросы по доступу или потребуется перепроверка оплаты, напишите в Telegram **{{ $settings->telegram_contact ?: '@unlockrental' }}**.

<x-mail::button :url="route('orders.show', $order->public_id)">
Открыть заказ
</x-mail::button>

Спасибо,<br>
{{ config('app.name') }}
</x-mail::message>
