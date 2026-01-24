<?php

namespace App\Enums;

enum Priority: int{
    case Low    = 0;
    case Medium = 1;
    case High   = 2;

    public function label(): string{
        return match ($this) {
            self::Low => 'Low',
            self::Medium => 'Medium',
            self::High => 'High',
        };
    }
}
