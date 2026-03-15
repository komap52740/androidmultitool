<?php

namespace App\Models;

use App\Enums\ProductPeriod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'screenshots',
        'duration_6_hours',
        'price_6_hours',
        'duration_24_hours',
        'price_24_hours',
        'duration_7_days',
        'price_7_days',
        'duration_30_days',
        'price_30_days',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'screenshots' => 'array',
            'duration_6_hours' => 'integer',
            'duration_24_hours' => 'integer',
            'duration_7_days' => 'integer',
            'duration_30_days' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $product): void {
            if (blank($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function priceForPeriod(ProductPeriod|string $period): int
    {
        $period = is_string($period) ? ProductPeriod::from($period) : $period;

        return (int) $this->getAttribute($period->priceColumn());
    }

    public function durationForPeriod(ProductPeriod|string $period): int
    {
        $period = is_string($period) ? ProductPeriod::from($period) : $period;

        return max(1, (int) ($this->getAttribute($period->durationColumn()) ?: $period->durationInHours()));
    }

    public function labelForPeriod(ProductPeriod|string $period): string
    {
        return ProductPeriod::formatDurationLabel($this->durationForPeriod($period));
    }

    public function periodOptions(): array
    {
        return collect(ProductPeriod::cases())
            ->mapWithKeys(fn (ProductPeriod $period): array => [
                $period->value => $this->labelForPeriod($period),
            ])
            ->all();
    }

    public function periodPrices(): array
    {
        return collect(ProductPeriod::cases())
            ->mapWithKeys(fn (ProductPeriod $period): array => [
                $period->value => [
                    'label' => $this->labelForPeriod($period),
                    'duration_hours' => $this->durationForPeriod($period),
                    'price' => $this->priceForPeriod($period),
                ],
            ])
            ->all();
    }

    public function screenshotUrls(): array
    {
        return collect($this->screenshots ?? [])
            ->map(function (string $path): string {
                if (Str::startsWith($path, ['http://', 'https://'])) {
                    return $path;
                }

                if (Str::startsWith($path, 'products/')) {
                    return asset($path);
                }

                return Storage::url($path);
            })
            ->all();
    }

    public function primaryScreenshotUrl(): string
    {
        return $this->screenshotUrls()[0] ?? asset('products/fallback.svg');
    }
}
