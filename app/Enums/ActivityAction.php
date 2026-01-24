<?php

namespace App\Enums;

enum ActivityAction: int{
    case Created       = 0;
    case Assigned      = 1;
    case StatusChanged = 2;

    public function label(): string{
        return match ($this) {
            self::Created => 'Created',
            self::Assigned => 'Assigned',
            self::StatusChanged => 'Status Changed',
        };
    }
}
