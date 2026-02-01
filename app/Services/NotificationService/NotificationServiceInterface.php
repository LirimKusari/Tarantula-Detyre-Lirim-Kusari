<?php

namespace App\Services\NotificationService;

use App\Data\Notification\CreateNotificationData;
use App\Data\Notification\GetPreferencesData;
use App\Data\Notification\ListNotificationsData;
use App\Data\Notification\MarkAllAsReadData;
use App\Data\Notification\MarkAsReadData;
use App\Data\Notification\NotificationPreferenceData;
use App\Data\Notification\UnreadCountData;
use App\Models\Notification;
use Illuminate\Pagination\LengthAwarePaginator;

interface NotificationServiceInterface{
    public function list(ListNotificationsData $data): LengthAwarePaginator;

    public function unreadCount(UnreadCountData $data): int;

    public function markAsRead(MarkAsReadData $data): bool;

    public function markAllAsRead(MarkAllAsReadData $data): int;

    public function send(CreateNotificationData $data): Notification;

    public function getPreferences(GetPreferencesData $data): array;

    public function updatePreference(NotificationPreferenceData $data): void;
}
