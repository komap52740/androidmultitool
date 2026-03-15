<?php

namespace App\Models;

use App\Enums\AccountStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    /** @use HasFactory<\Database\Factories\AccountFactory> */
    use HasFactory;

    protected $fillable = [
        'product_id',
        'username',
        'password',
        'status',
        'assigned_to_order_id',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'encrypted',
            'status' => AccountStatus::class,
            'expires_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function assignedOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'assigned_to_order_id');
    }

    public function historicalOrders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isActive(): bool
    {
        return $this->status === AccountStatus::Assigned
            && filled($this->expires_at)
            && $this->expires_at->isFuture();
    }
}
