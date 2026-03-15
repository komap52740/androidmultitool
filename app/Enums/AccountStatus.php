<?php

namespace App\Enums;

enum AccountStatus: string
{
    case Available = 'available';
    case Assigned = 'assigned';
    case Used = 'used';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Свободен',
            self::Assigned => 'Выдан',
            self::Used => 'Использован',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Available => 'success',
            self::Assigned => 'warning',
            self::Used => 'gray',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status): array => [$status->value => $status->label()])
            ->all();
    }
}
