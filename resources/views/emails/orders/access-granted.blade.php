<x-mail::message>
# Доступ открыт

Оплата по заказу **{{ $order->order_number }}** подтверждена. Ниже данные для входа:

- Продукт: **{{ $order->product->name }}**
- Логин: **{{ $order->account?->username }}**
- Пароль: **{{ $order->account?->password }}**
- Доступ до: **{{ $order->access_expires_at?->format('d.m.Y H:i') }}**

Если что-то не работает или нужен повторный доступ, напишите в Telegram **{{ $settings->telegram_contact ?: '@unlockrental' }}**.

<x-mail::button :url="route('orders.show', $order->public_id)">
Открыть заказ
</x-mail::button>

Хорошей работы,<br>
{{ config('app.name') }}
</x-mail::message>
