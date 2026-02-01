<?php

namespace App\Data\Notification;

use Spatie\LaravelData\Data;

class ListNotificationsData extends Data{
    public function __construct(
        public int $userId,
        public int $perPage = 20,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            userId: (int) $request->get('userId'),
            perPage: (int) ($request->query('per_page') ?? 20),
        );
    }
}
