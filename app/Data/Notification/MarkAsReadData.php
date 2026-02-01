<?php

namespace App\Data\Notification;

use Spatie\LaravelData\Data;

class MarkAsReadData extends Data{
    public function __construct(
        public int $notificationId,
        public int $userId,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request, int $notificationId): self{
        return new self(
            notificationId: $notificationId,
            userId: (int) $request->get('userId'),
        );
    }
}
