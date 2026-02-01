<?php

namespace App\Repositories\NotificationRepository;

use App\Models\Notification;
use App\Repositories\BaseRepository\BaseRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @extends BaseRepositoryInterface<Notification>
 */
interface NotificationRepositoryInterface extends BaseRepositoryInterface{
    public function getByUserId(int $userId, int $perPage = 20): LengthAwarePaginator;

    public function getUnreadCount(int $userId): int;

    public function markAsRead(int $id, int $userId): bool;

    public function markAllAsRead(int $userId): int;
}
