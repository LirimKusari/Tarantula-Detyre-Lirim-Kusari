<?php

namespace App\Services\AdminService;

use App\Data\Admin\BulkDropData;
use App\Data\Admin\BulkEnrollData;
use App\Data\Admin\ChangeRoleData;
use App\Data\Admin\CourseAnalyticsData;
use App\Data\Admin\ListUsersData;
use App\Data\Admin\UpdateUserData;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use App\Models\User;
use App\Repositories\CourseEnrollmentRepository\CourseEnrollmentRepositoryInterface;
use App\Repositories\CourseRepository\CourseRepositoryInterface;
use App\Repositories\UserRepository\UserRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminService implements AdminServiceInterface{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly CourseRepositoryInterface $courseRepository,
        private readonly CourseEnrollmentRepositoryInterface $enrollmentRepository
    ){}

    public function listUsers(ListUsersData $data): LengthAwarePaginator{
        return $this->userRepository->paginate($data->perPage);
    }

    public function updateUser(UpdateUserData $data): User{
        $user = $this->userRepository->find($data->userId);

        if(!$user){
            throw new ModelNotFoundException('User not found.');
        }

        $attrs = array_filter([
            'name'  => $data->name,
            'email' => $data->email,
        ], fn($v) => $v !== null);

        return $this->userRepository->update($user, $attrs);
    }

    public function changeRole(ChangeRoleData $data): User{
        $user = $this->userRepository->find($data->userId);

        if(!$user){
            throw new ModelNotFoundException('User not found.');
        }

        return $this->userRepository->update($user, ['role' => $data->role]);
    }

    public function bulkEnroll(BulkEnrollData $data): int{
        $course = $this->courseRepository->find($data->courseId);

        if(!$course){
            throw new ModelNotFoundException('Course not found.');
        }

        if($course->enrollment_deadline && $course->enrollment_deadline->isPast()){
            throw new AuthorizationException('Enrollment deadline has passed.');
        }

        $count = 0;
        foreach($data->studentIds as $studentId){
            $exists = $this->enrollmentRepository->findByCourseAndStudent($data->courseId, $studentId);
            if(!$exists){
                $this->enrollmentRepository->create([
                    'course_id'   => $data->courseId,
                    'user_id'     => $studentId,
                    'enrolled_at' => now(),
                ]);
                $count++;
            }
        }

        return $count;
    }

    public function bulkDrop(BulkDropData $data): int{
        $count = 0;

        foreach($data->studentIds as $studentId){
            $enrollment = $this->enrollmentRepository->findByCourseAndStudent($data->courseId, $studentId);
            if($enrollment){
                $this->enrollmentRepository->delete($enrollment);
                $count++;
            }
        }

        return $count;
    }

    public function courseAnalytics(CourseAnalyticsData $data): array{
        $course = Course::withCount('enrollments')->find($data->courseId);

        if(!$course){
            throw new ModelNotFoundException('Course not found.');
        }

        $assignmentIds = Assignment::where('course_id', $data->courseId)->pluck('id');
        $assignmentCount = $assignmentIds->count();
        $submissionCount = Submission::whereIn('assignment_id', $assignmentIds)->count();
        $gradedCount = Submission::whereIn('assignment_id', $assignmentIds)->whereNotNull('grade')->count();
        $enrollmentCount = $course->enrollments_count ?? 0;
        $maxSubmissions = $assignmentCount * max(1, $enrollmentCount);
        $completionRate = $maxSubmissions > 0 ? round($gradedCount / $maxSubmissions * 100, 2) : 0;

        return [
            'course_id'        => $data->courseId,
            'enrollment_count' => $enrollmentCount,
            'assignment_count' => $assignmentCount,
            'submission_count' => $submissionCount,
            'graded_count'     => $gradedCount,
            'completion_rate'  => $completionRate,
        ];
    }

    public function systemAnalytics(): array{
        return [
            'users'       => User::count(),
            'courses'     => Course::count(),
            'assignments' => Assignment::count(),
            'submissions' => Submission::count(),
        ];
    }
}
