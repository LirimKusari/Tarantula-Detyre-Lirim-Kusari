<?php

namespace App\Enums;

enum SubmissionStatus: int{
    case Submitted    = 1;
    case UnderReview  = 2;
    case Graded       = 3;
    case NeedsRevision = 4;

    public function label(): string{
        return match ($this) {
            self::Submitted => 'Submitted',
            self::UnderReview => 'Under Review',
            self::Graded => 'Graded',
            self::NeedsRevision => 'Needs Revision',
        };
    }
}
