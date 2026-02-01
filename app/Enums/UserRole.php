<?php

namespace App\Enums;

enum UserRole: int{
    case Student   = 0;
    case Professor = 1;
    case TA        = 2;
    case Admin     = 3;

    public function label(): string{
        return match ($this) {
            self::Student => 'Student',
            self::Professor => 'Professor',
            self::TA => 'Teaching Assistant',
            self::Admin => 'Admin',
        };
    }

    public function canManageCourses(): bool{
        return in_array($this, [self::Professor, self::Admin]);
    }

    public function canGrade(): bool{
        return in_array($this, [self::Professor, self::TA, self::Admin]);
    }

    public function canManageUsers(): bool{
        return $this === self::Admin;
    }
}
