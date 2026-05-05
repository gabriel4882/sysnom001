<?php

namespace App\Enums;

enum PayCycle: string
{
    case Semanal = 'semanal';
    case Quincenal = 'quincenal';
    case Mensual = 'mensual';

    public function label(): string
    {
        return match ($this) {
            self::Semanal => 'Semanal',
            self::Quincenal => 'Quincenal',
            self::Mensual => 'Mensual',
        };
    }

    public function periodDays(): int
    {
        return match ($this) {
            self::Semanal => 7,
            self::Quincenal => 15,
            self::Mensual => 30,
        };
    }

    public static function values(): array
    {
        return array_map(fn(self $cycle) => $cycle->value, self::cases());
    }
}
