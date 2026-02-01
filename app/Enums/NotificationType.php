<?php

namespace App\Enums;

<<<<<<< Updated upstream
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

=======
enum NotificationType: int{
    case Announcement       = 1;
    case AssignmentReminder = 2;
    case GradeFeedback      = 3;
    case Deadline           = 4;

    public function label(): string{
        return match ($this) {
            self::Announcement => 'Announcement',
            self::AssignmentReminder => 'Assignment Reminder',
            self::GradeFeedback => 'Grade Feedback',
            self::Deadline => 'Deadline',
        };
    }
}
>>>>>>> Stashed changes
