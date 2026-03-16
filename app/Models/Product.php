<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function slots(): HasMany
    {
        return $this->hasMany(ProductSlot::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function orderedSlots(): Collection
    {
        return $this->relationLoaded('slots')
            ? $this->getRelation('slots')
            : $this->slots()->get();
    }

    public function slotOptions(): array
    {
        return $this->orderedSlots()
            ->mapWithKeys(fn (ProductSlot $slot): array => [$slot->id => $slot->label()])
            ->all();
    }

    public function firstSlot(): ?ProductSlot
    {
        return $this->orderedSlots()->first();
    }

    public function lowestPrice(): int
    {
        return (int) ($this->orderedSlots()->min('price') ?? 0);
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
