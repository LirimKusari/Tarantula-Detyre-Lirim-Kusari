<?php

namespace App\Data\Notification;

use App\Enums\NotificationType;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Data;

class CreateNotificationData extends Data{
    public function __construct(
        public int $userId,
        #[Required]
        public int $courseId,
        #[Required]
        public NotificationType $type,
        #[Required, StringType, Max(255)]
        public string $title,
        public ?string $body = null,
        public ?array $data = null,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            userId: (int) $request->get('userId'),
            courseId: (int) $request->input('courseId'),
            type: NotificationType::from((int) $request->input('type')),
            title: $request->input('title'),
            body: $request->input('body'),
            data: $request->input('data'),
        );
    }
}
