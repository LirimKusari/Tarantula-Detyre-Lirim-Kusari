<?php

namespace App\Enums;

enum Status: int{
    case Open       = 0;
    case Assigned   = 1;
    case InProgress = 2;
    case Completed  = 3;
    case Cancelled  = 4;

    public function label(): string{
        return match ($this) {
            self::Open => 'Open',
            self::Assigned => 'Assigned',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }
}
