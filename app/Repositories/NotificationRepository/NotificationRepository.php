<?php

namespace App\Repositories\NotificationRepository;

use App\Models\Notification;
use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @extends BaseRepository<Notification>
 */
class NotificationRepository extends BaseRepository implements NotificationRepositoryInterface{
    public function __construct(Notification $model){
        parent::__construct($model);
    }

    public function getByUserId(int $userId, int $perPage = 20): LengthAwarePaginator{
        return $this->model->where('user_id', $userId)
            ->with('course')
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function getUnreadCount(int $userId): int{
        return $this->model->where('user_id', $userId)->whereNull('read_at')->count();
    }

    public function markAsRead(int $id, int $userId): bool{
        $notification = $this->model->where('id', $id)->where('user_id', $userId)->first();

        if(!$notification){
            return false;
        }

        $notification->update(['read_at' => now()]);

        return true;
    }

    public function markAllAsRead(int $userId): int{
        return $this->model->where('user_id', $userId)->whereNull('read_at')->update(['read_at' => now()]);
    }
}
