<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Account;
use App\Mail\OrderAccessGrantedMail;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrderFulfillmentService
{
    public function __construct(
        protected AccountAllocator $accountAllocator,
    ) {}

    public function confirmPayment(Order $order, ?Account $selectedAccount = null): Order
    {
        $fulfilledOrder = DB::transaction(function () use ($order, $selectedAccount): Order {
            /** @var Order $order */
            $order = Order::query()
                ->with('product')
                ->lockForUpdate()
                ->findOrFail($order->id);

            if ($order->status === OrderStatus::Completed && $order->account_id) {
                return $order->loadMissing('account', 'product');
            }

            $account = $selectedAccount
                ? $this->accountAllocator->reserveSelectedForOrder($order, $selectedAccount)
                : $this->accountAllocator->reserveForOrder($order);

            $order->forceFill([
                'account_id' => $account->id,
                'status' => OrderStatus::Completed,
                'paid_at' => $order->paid_at ?? now(),
                'completed_at' => now(),
                'access_expires_at' => $account->expires_at,
                'payment_confirmed_by' => Auth::id(),
            ])->save();

            return $order->load('account', 'product');
        });

        Mail::to($fulfilledOrder->customer_email)->send(new OrderAccessGrantedMail($fulfilledOrder));

        return $fulfilledOrder;
    }
}
