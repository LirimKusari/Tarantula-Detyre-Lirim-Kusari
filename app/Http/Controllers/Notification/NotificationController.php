<?php

namespace App\Http\Controllers\Notification;

use App\Data\Notification\CreateNotificationData;
use App\Data\Notification\GetPreferencesData;
use App\Data\Notification\ListNotificationsData;
use App\Data\Notification\MarkAllAsReadData;
use App\Data\Notification\MarkAsReadData;
use App\Data\Notification\NotificationPreferenceData;
use App\Data\Notification\UnreadCountData;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseBuilder;
use App\Services\NotificationService\NotificationServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class NotificationController extends Controller{
    public function __construct(
        private readonly NotificationServiceInterface $notificationService,
        private readonly ResponseBuilder $response
    ){}

    public function index(Request $request): JsonResponse{
        try{
            $data = ListNotificationsData::fromRequest($request);
            $notifications = $this->notificationService->list($data);
            $unreadData = UnreadCountData::fromRequest($request);
            $unreadCount = $this->notificationService->unreadCount($unreadData);

            return $this->response->status(200, false, 'Notifications retrieved')
                ->data([
                    'notifications' => $notifications,
                    'unread_count'  => $unreadCount,
                ])->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function unreadCount(Request $request): JsonResponse{
        try{
            $data = UnreadCountData::fromRequest($request);
            $count = $this->notificationService->unreadCount($data);

            return $this->response->status(200, false, 'Unread count')
                ->data(['count' => $count])->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function markAsRead(int $id, Request $request): JsonResponse{
        try{
            $data = MarkAsReadData::fromRequest($request, $id);
            $ok = $this->notificationService->markAsRead($data);

            if(!$ok){
                return $this->response->status(404, true, 'Notification not found')->build();
            }

            return $this->response->status(200, false, 'Marked as read')->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function markAllAsRead(Request $request): JsonResponse{
        try{
            $data = MarkAllAsReadData::fromRequest($request);
            $count = $this->notificationService->markAllAsRead($data);

            return $this->response->status(200, false, "Marked {$count} as read")
                ->data(['count' => $count])->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function send(Request $request): JsonResponse{
        try{
            $data = CreateNotificationData::fromRequest($request);
            $notification = $this->notificationService->send($data);

            return $this->response->status(201, false, 'Notification sent')
                ->data($notification)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function preferences(Request $request): JsonResponse{
        try{
            $data = GetPreferencesData::fromRequest($request);
            $prefs = $this->notificationService->getPreferences($data);

            return $this->response->status(200, false, 'Preferences retrieved')
                ->data($prefs)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function updatePreference(Request $request): JsonResponse{
        try{
            $data = NotificationPreferenceData::fromRequest($request);
            $this->notificationService->updatePreference($data);

            return $this->response->status(200, false, 'Preference updated')->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }
}
