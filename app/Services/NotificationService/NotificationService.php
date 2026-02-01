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
use App\Models\NotificationPreference;
use App\Repositories\CourseEnrollmentRepository\CourseEnrollmentRepositoryInterface;
use App\Repositories\CourseRepository\CourseRepositoryInterface;
use App\Repositories\NotificationRepository\NotificationRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class NotificationService implements NotificationServiceInterface{
    public function __construct(
        private readonly NotificationRepositoryInterface $notificationRepository,
        private readonly CourseEnrollmentRepositoryInterface $enrollmentRepository,
        private readonly CourseRepositoryInterface $courseRepository
    ){}

    public function list(ListNotificationsData $data): LengthAwarePaginator{
        return $this->notificationRepository->getByUserId($data->userId, $data->perPage);
    }

    public function unreadCount(UnreadCountData $data): int{
        return $this->notificationRepository->getUnreadCount($data->userId);
    }

    public function markAsRead(MarkAsReadData $data): bool{
        return $this->notificationRepository->markAsRead($data->notificationId, $data->userId);
    }

    public function markAllAsRead(MarkAllAsReadData $data): int{
        return $this->notificationRepository->markAllAsRead($data->userId);
    }

    public function send(CreateNotificationData $data): Notification{
        $course = $this->courseRepository->find($data->courseId);

        if(!$course){
            throw new ModelNotFoundException('Course not found.');
        }

        if($course->professor_id !== $data->userId){
            throw new AuthorizationException('Not authorized to send notifications for this course.');
        }

        $studentIds = $this->enrollmentRepository->getEnrolledStudentIds($data->courseId);

        return DB::transaction(function () use ($data, $studentIds){
            $notification = null;
            foreach($studentIds as $userId){
                $n = $this->notificationRepository->create([
                    'user_id'   => $userId,
                    'course_id' => $data->courseId,
                    'type'      => $data->type,
                    'title'     => $data->title,
                    'body'      => $data->body,
                    'data'      => $data->data,
                ]);
                $notification ??= $n;
            }

            if(!$notification){
                throw new \RuntimeException('No students enrolled in this course to notify.');
            }

            return $notification;
        });
    }

    public function getPreferences(GetPreferencesData $data): array{
        return NotificationPreference::where('user_id', $data->userId)->get()->keyBy('type')->toArray();
    }

    public function updatePreference(NotificationPreferenceData $data): void{
        NotificationPreference::updateOrCreate(
            ['user_id' => $data->userId, 'type' => $data->type],
            ['email' => $data->email, 'in_app' => $data->inApp]
        );
    }
}
