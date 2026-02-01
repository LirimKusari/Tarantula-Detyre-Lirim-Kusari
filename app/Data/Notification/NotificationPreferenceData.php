<?php

namespace App\Data\Notification;

use App\Enums\NotificationType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

class NotificationPreferenceData extends Data{
    public function __construct(
        public int $userId,
        #[Required]
        public NotificationType $type,
        public bool $email = true,
        public bool $inApp = true,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            userId: (int) $request->get('userId'),
            type: NotificationType::from((int) $request->input('type')),
            email: (bool) ($request->input('email') ?? true),
            inApp: (bool) ($request->input('inApp') ?? true),
        );
    }
}
