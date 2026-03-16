<?php

namespace App\Enums;

use Illuminate\Support\Carbon;

enum DurationUnit: string
{
    case Hours = 'hours';
    case Days = 'days';
    case Months = 'months';

    public function label(): string
    {
        return match ($this) {
            self::Hours => 'Часы',
            self::Days => 'Дни',
            self::Months => 'Месяцы',
        };
    }

    public function format(int $value): string
    {
        return match ($this) {
            self::Hours => $value . ' ' . self::pluralize($value, 'час', 'часа', 'часов'),
            self::Days => $value . ' ' . self::pluralize($value, 'день', 'дня', 'дней'),
            self::Months => $value . ' ' . self::pluralize($value, 'месяц', 'месяца', 'месяцев'),
        };
    }

    public function addTo(Carbon $date, int $value): Carbon
    {
        return match ($this) {
            self::Hours => $date->copy()->addHours($value),
            self::Days => $date->copy()->addDays($value),
            self::Months => $date->copy()->addMonthsNoOverflow($value),
        };
    }

    public function estimatedHours(int $value): int
    {
        return match ($this) {
            self::Hours => $value,
            self::Days => $value * 24,
            self::Months => $value * 24 * 30,
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $unit): array => [$unit->value => $unit->label()])
            ->all();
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
