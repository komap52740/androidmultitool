<?php

namespace App\Enums;

use Illuminate\Support\Carbon;

enum ProductPeriod: string
{
    case Hours6 = '6_hours';
    case Hours24 = '24_hours';
    case Days7 = '7_days';
    case Days30 = '30_days';

    public function label(): string
    {
        return match ($this) {
            self::Hours6 => '6 часов',
            self::Hours24 => '24 часа',
            self::Days7 => '7 дней',
            self::Days30 => '30 дней',
        };
    }

    public function durationInHours(): int
    {
        return match ($this) {
            self::Hours6 => 6,
            self::Hours24 => 24,
            self::Days7 => 24 * 7,
            self::Days30 => 24 * 30,
        };
    }

    public function priceColumn(): string
    {
        return match ($this) {
            self::Hours6 => 'price_6_hours',
            self::Hours24 => 'price_24_hours',
            self::Days7 => 'price_7_days',
            self::Days30 => 'price_30_days',
        };
    }

    public function addToNow(): Carbon
    {
        return now()->addHours($this->durationInHours());
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $period): array => [$period->value => $period->label()])
            ->all();
    }
}
