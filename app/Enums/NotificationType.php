<?php

namespace App\Enums;

enum NotificationType: string{
    case Created       = 'created';
    case Assigned      = 'assigned';
    case StatusChanged = 'status_changed';

    public function label(): string{
        return match ($this) {
            self::Created => 'Created',
            self::Assigned => 'Assigned',
            self::StatusChanged => 'Status Changed',
        };
    }
}

