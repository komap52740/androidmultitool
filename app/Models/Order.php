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
}
