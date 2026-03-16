@php
    $recipient = $settings->payment_recipient_name ?: 'указан на странице заказа';
    $bank = $settings->payment_bank_name ?: 'указан на странице заказа';
    $card = $settings->payment_card_number ?: 'указана на странице заказа';
    $sbp = $settings->sbp_phone ?: 'если нужен, он будет на странице заказа';
@endphp

<x-mail::message>
# Заказ принят

Заказ **{{ $order->order_number }}** по программе **{{ $order->product->name }}** уже создан.

- Срок: **{{ $order->periodLabel() }}**
- Сумма к оплате: **{{ number_format($order->amount, 0, ',', ' ') }} RUB**
- Получатель: **{{ $recipient }}**
- Банк: **{{ $bank }}**
- Карта: **{{ $card }}**
- СБП: **{{ $sbp }}**

Оплатите заказ и загрузите чек на странице заказа.

<x-mail::button :url="route('orders.show', $order->public_id)">
Открыть страницу заказа
</x-mail::button>

На странице заказа будут реквизиты, сумма и форма для загрузки чека. Если что-то не получается, можно написать в Telegram **{{ $settings->telegram_contact ?: '@unlockrental' }}**.

После подтверждения оплаты логин и пароль появятся на странице заказа и придут на эту почту.

Спасибо,<br>
{{ config('app.name') }}
</x-mail::message>
