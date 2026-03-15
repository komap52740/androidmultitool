<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\ProductPeriod;
use App\Mail\OrderCreatedMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Services\TelegramNotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function create(Product $product, Request $request): View
    {
        abort_unless($product->is_active, 404);

        return view('orders.create', [
            'product' => $product,
            'selectedPeriod' => $request->string('period')->toString(),
            'settings' => Setting::current(),
        ]);
    }

    public function store(
        Product $product,
        Request $request,
        TelegramNotificationService $telegramNotificationService,
    ): RedirectResponse {
        abort_unless($product->is_active, 404);

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'period' => ['required', Rule::in(array_column(ProductPeriod::cases(), 'value'))],
        ], attributes: [
            'customer_name' => 'имя',
            'customer_email' => 'email',
            'period' => 'период',
        ]);

        $period = ProductPeriod::from($validated['period']);

        $order = Order::query()->create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'period' => $period,
            'period_label' => $product->labelForPeriod($period),
            'period_duration_hours' => $product->durationForPeriod($period),
            'amount' => $product->priceForPeriod($period),
            'status' => OrderStatus::Pending,
        ]);

        $order->load('product');

        Mail::to($order->customer_email)->send(new OrderCreatedMail($order));
        $telegramNotificationService->sendNewOrderNotification($order);

        return redirect()
            ->route('orders.show', $order->public_id)
            ->with('status', 'Заказ создан. Оплатите его по реквизитам ниже и отправьте чек в Telegram.');
    }

    public function show(Order $order): View
    {
        return view('orders.show', [
            'order' => $order->load(['product', 'account']),
            'settings' => Setting::current(),
        ]);
    }
}
