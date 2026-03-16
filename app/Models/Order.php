<?php

namespace App\Models;

use App\Enums\DurationUnit;
use App\Enums\OrderStatus;
use App\Enums\ProductPeriod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'product_slot_id',
        'account_id',
        'payment_confirmed_by',
        'public_id',
        'order_number',
        'customer_name',
        'customer_email',
        'period',
        'period_label',
        'period_duration_value',
        'period_duration_unit',
        'period_duration_hours',
        'amount',
        'payment_receipt_path',
        'payment_receipt_uploaded_at',
        'status',
        'paid_at',
        'completed_at',
        'access_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'product_slot_id' => 'integer',
            'period_duration_value' => 'integer',
            'period_duration_unit' => DurationUnit::class,
            'period_duration_hours' => 'integer',
            'payment_receipt_uploaded_at' => 'datetime',
            'status' => OrderStatus::class,
            'paid_at' => 'datetime',
            'completed_at' => 'datetime',
            'access_expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $order): void {
            $order->public_id ??= (string) Str::ulid();
            $order->order_number ??= 'UR-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));
        });

        static::saving(function (self $order): void {
            if ($order->isDirty('payment_receipt_path')) {
                $order->payment_receipt_uploaded_at = filled($order->payment_receipt_path)
                    ? ($order->payment_receipt_uploaded_at ?? now())
                    : null;
            }

            $shouldRefreshSnapshot = filled($order->product_slot_id)
                && (
                    blank($order->period_label)
                    || blank($order->period_duration_value)
                    || blank($order->period_duration_unit)
                    || $order->isDirty('product_slot_id')
                );

            if (! $shouldRefreshSnapshot) {
                return;
            }

            $slot = $order->relationLoaded('productSlot')
                ? $order->productSlot
                : ProductSlot::query()->find($order->product_slot_id);

            if (! $slot) {
                return;
            }

            $order->product_id = $slot->product_id;
            $order->period = 'slot_' . $slot->id;
            $order->period_label = $slot->label();
            $order->period_duration_value = $slot->duration_value;
            $order->period_duration_unit = $slot->duration_unit;
            $order->period_duration_hours = $slot->estimatedHours();

            if (blank($order->amount) || $order->isDirty('product_slot_id')) {
                $order->amount = $slot->price;
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function productSlot(): BelongsTo
    {
        return $this->belongsTo(ProductSlot::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function paymentConfirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payment_confirmed_by');
    }

    public function periodLabel(): string
    {
        if (filled($this->period_label)) {
            return $this->period_label;
        }

        if ($this->relationLoaded('productSlot') && $this->productSlot) {
            return $this->productSlot->label();
        }

        if (filled($this->product_slot_id)) {
            return ProductSlot::query()->find($this->product_slot_id)?->label() ?? 'Не указан';
        }

        if ($legacyPeriod = ProductPeriod::tryFrom((string) $this->period)) {
            return $legacyPeriod->label();
        }

        return $this->period_label ?: 'Не указан';
    }

    public function periodDurationValue(): int
    {
        if (filled($this->period_duration_value)) {
            return (int) $this->period_duration_value;
        }

        if ($this->relationLoaded('productSlot') && $this->productSlot) {
            return $this->productSlot->duration_value;
        }

        return match ($this->periodDurationUnit()) {
            DurationUnit::Days => max(1, (int) round(($this->period_duration_hours ?: 24) / 24)),
            DurationUnit::Months => max(1, (int) round(($this->period_duration_hours ?: (24 * 30)) / (24 * 30))),
            DurationUnit::Hours => max(1, (int) ($this->period_duration_hours ?: 24)),
        };
    }

    public function periodDurationUnit(): DurationUnit
    {
        if ($this->period_duration_unit instanceof DurationUnit) {
            return $this->period_duration_unit;
        }

        if ($this->relationLoaded('productSlot') && $this->productSlot) {
            return $this->productSlot->duration_unit;
        }

        if ($legacyPeriod = ProductPeriod::tryFrom((string) $this->period)) {
            return match ($legacyPeriod) {
                ProductPeriod::Days7,
                ProductPeriod::Days30 => DurationUnit::Days,
                default => DurationUnit::Hours,
            };
        }

        $label = mb_strtolower((string) $this->period_label);

        if (str_contains($label, 'месяц')) {
            return DurationUnit::Months;
        }

        if (str_contains($label, 'дн')) {
            return DurationUnit::Days;
        }

        return DurationUnit::Hours;
    }

    public function periodDurationHours(): int
    {
        if (filled($this->period_duration_hours)) {
            return (int) $this->period_duration_hours;
        }

        if ($this->relationLoaded('productSlot') && $this->productSlot) {
            return $this->productSlot->estimatedHours();
        }

        if ($legacyPeriod = ProductPeriod::tryFrom((string) $this->period)) {
            return $legacyPeriod->durationInHours();
        }

        return $this->periodDurationUnit()->estimatedHours($this->periodDurationValue());
    }

    public function calculateAccessExpiresAt(?Carbon $from = null): Carbon
    {
        return $this->periodDurationUnit()->addTo($from ?? now(), $this->periodDurationValue());
    }

    public function hasPaymentReceipt(): bool
    {
        return filled($this->payment_receipt_path);
    }

    public function paymentReceiptUrl(): ?string
    {
        if (! $this->hasPaymentReceipt()) {
            return null;
        }

        return Storage::disk('public')->url($this->payment_receipt_path);
    }

    public function paymentReceiptFilename(): ?string
    {
        return $this->hasPaymentReceipt()
            ? basename((string) $this->payment_receipt_path)
            : null;
    }

    public function paymentReceiptIsImage(): bool
    {
        $extension = Str::lower(pathinfo((string) $this->payment_receipt_path, PATHINFO_EXTENSION));

        return in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true);
    }
}
