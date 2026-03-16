<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Mail\OrderCreatedMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSlot;
use App\Models\Setting;
use App\Services\TelegramNotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function create(Product $product, Request $request): View
    {
        abort_unless($product->is_active, 404);

        return view('orders.create', [
            'product' => $product->load('slots'),
            'selectedSlotId' => $request->integer('slot') ?: null,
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
            'product_slot_id' => [
                'required',
                'integer',
                Rule::exists('product_slots', 'id')->where(fn ($query) => $query->where('product_id', $product->id)),
            ],
        ], attributes: [
            'customer_name' => 'имя',
            'customer_email' => 'email',
            'product_slot_id' => 'слот аренды',
        ]);

        /** @var ProductSlot $slot */
        $slot = $product->slots()
            ->whereKey($validated['product_slot_id'])
            ->firstOrFail();

        $order = Order::query()->create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'product_slot_id' => $slot->id,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'period' => 'slot_' . $slot->id,
            'period_label' => $slot->label(),
            'period_duration_value' => $slot->duration_value,
            'period_duration_unit' => $slot->duration_unit,
            'period_duration_hours' => $slot->estimatedHours(),
            'amount' => $slot->price,
            'status' => OrderStatus::Pending,
        ]);

        $order->load(['product', 'productSlot']);

        Mail::to($order->customer_email)->send(new OrderCreatedMail($order));
        $telegramNotificationService->sendNewOrderNotification($order);

        return redirect()
            ->route('orders.show', $order->public_id)
            ->with('status', 'Заказ создан. Оплатите его по реквизитам ниже и загрузите чек на странице заказа.');
    }

    public function uploadReceipt(
        Order $order,
        Request $request,
        TelegramNotificationService $telegramNotificationService,
    ): RedirectResponse {
        $validated = $request->validate([
            'payment_receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ], attributes: [
            'payment_receipt' => 'чек',
        ]);

        if (filled($order->payment_receipt_path)) {
            Storage::disk('public')->delete($order->payment_receipt_path);
        }

        $path = $validated['payment_receipt']->store('payment-receipts', 'public');

        $order->forceFill([
            'payment_receipt_path' => $path,
            'payment_receipt_uploaded_at' => now(),
        ])->save();

        $telegramNotificationService->sendReceiptUploadedNotification($order->fresh(['product']));

        return redirect()
            ->route('orders.show', $order->public_id)
            ->with('status', 'Чек загружен. Теперь можно дождаться подтверждения оплаты.');
    }

    public function show(Order $order): View
    {
        return view('orders.show', [
            'order' => $order->load(['product', 'productSlot', 'account']),
            'settings' => Setting::current(),
        ]);
    }
}
