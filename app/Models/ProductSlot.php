<?php

namespace App\Models;

use App\Enums\DurationUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class ProductSlot extends Model
{
    /** @use HasFactory<\Database\Factories\ProductSlotFactory> */
    use HasFactory;

    protected $fillable = [
        'product_id',
        'duration_value',
        'duration_unit',
        'price',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'duration_value' => 'integer',
            'duration_unit' => DurationUnit::class,
            'price' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function label(): string
    {
        return $this->duration_unit->format($this->duration_value);
    }

    public function displayName(): string
    {
        return $this->label() . ' · ' . number_format($this->price, 0, ',', ' ') . ' RUB';
    }

    public function expiresAt(?Carbon $from = null): Carbon
    {
        return $this->duration_unit->addTo($from ?? now(), $this->duration_value);
    }

    public function estimatedHours(): int
    {
        return $this->duration_unit->estimatedHours($this->duration_value);
    }
}
