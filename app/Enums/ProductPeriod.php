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
        return self::formatDurationLabel($this->durationInHours());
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

    public function durationColumn(): string
    {
        return match ($this) {
            self::Hours6 => 'duration_6_hours',
            self::Hours24 => 'duration_24_hours',
            self::Days7 => 'duration_7_days',
            self::Days30 => 'duration_30_days',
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

    public function addToNow(?int $hours = null): Carbon
    {
        return now()->addHours($hours ?? $this->durationInHours());
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $period): array => [$period->value => $period->label()])
            ->all();
    }

    public static function formatDurationLabel(int $hours): string
    {
        if ($hours >= 48 && $hours % 24 === 0) {
            $days = (int) ($hours / 24);

            return $days . ' ' . self::pluralize($days, 'день', 'дня', 'дней');
        }

        return $hours . ' ' . self::pluralize($hours, 'час', 'часа', 'часов');
    }

    protected static function pluralize(int $value, string $one, string $few, string $many): string
    {
        $mod100 = $value % 100;
        $mod10 = $value % 10;

        if ($mod100 >= 11 && $mod100 <= 14) {
            return $many;
        }

        return match (true) {
            $mod10 === 1 => $one,
            $mod10 >= 2 && $mod10 <= 4 => $few,
            default => $many,
        };
    }
}
