<x-mail::message>
# Заказ принят

Заказ **{{ $order->order_number }}** на продукт **{{ $order->product->name }}** успешно создан.

- Период аренды: **{{ $order->period->label() }}**
- Сумма к оплате: **{{ number_format($order->amount, 0, ',', ' ') }} RUB**
- Получатель: **{{ $settings->payment_recipient_name ?: 'укажите в админке' }}**
- Банк: **{{ $settings->payment_bank_name ?: 'укажите в админке' }}**
- Карта: **{{ $settings->payment_card_number ?: 'укажите в админке' }}**
- СБП: **{{ $settings->sbp_phone ?: 'не указан' }}**

Переведите деньги и пришлите чек в Telegram **{{ $settings->telegram_contact ?: '@unlockrental' }}**.

<x-mail::button :url="route('orders.show', $order->public_id)">
Открыть заказ
</x-mail::button>

После подтверждения оплаты мы автоматически выдадим логин и пароль на эту почту.

С уважением,<br>
{{ config('app.name') }}
</x-mail::message>
