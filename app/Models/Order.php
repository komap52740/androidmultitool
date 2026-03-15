<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\ProductPeriod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'account_id',
        'payment_confirmed_by',
        'public_id',
        'order_number',
        'customer_name',
        'customer_email',
        'period',
        'period_label',
        'period_duration_hours',
        'amount',
        'status',
        'paid_at',
        'completed_at',
        'access_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'period' => ProductPeriod::class,
            'period_duration_hours' => 'integer',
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
            $shouldRefreshSnapshot = blank($order->period_label)
                || blank($order->period_duration_hours)
                || $order->isDirty(['product_id', 'period']);

            if (! $shouldRefreshSnapshot || blank($order->product_id) || blank($order->period)) {
                return;
            }

            $product = $order->relationLoaded('product')
                ? $order->product
                : Product::query()->find($order->product_id);

            if (! $product) {
                return;
            }

            $period = $order->period instanceof ProductPeriod
                ? $order->period
                : ProductPeriod::from((string) $order->period);

            $order->period_label = $product->labelForPeriod($period);
            $order->period_duration_hours = $product->durationForPeriod($period);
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

        if ($this->relationLoaded('product') && $this->product) {
            return $this->product->labelForPeriod($this->period);
        }

        return $this->period->label();
    }

    public function periodDurationHours(): int
    {
        if (filled($this->period_duration_hours)) {
            return (int) $this->period_duration_hours;
        }

        if ($this->relationLoaded('product') && $this->product) {
            return $this->product->durationForPeriod($this->period);
        }

        return $this->period->durationInHours();
    }
}
