<?php

namespace App\Repositories\CourseEnrollmentRepository;

use App\Models\CourseEnrollment;
use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepository<CourseEnrollment>
 */
class CourseEnrollmentRepository extends BaseRepository implements CourseEnrollmentRepositoryInterface{
    public function __construct(CourseEnrollment $model){
        parent::__construct($model);
    }

    public function getByStudentId(int $studentId): Collection{
        return $this->model->where('user_id', $studentId)
            ->with('course.professor')
            ->orderByDesc('enrolled_at')
            ->get();
    }

    public function findByCourseAndStudent(int $courseId, int $studentId): ?CourseEnrollment{
        return $this->model->where('course_id', $courseId)
            ->where('user_id', $studentId)
            ->first();
    }

    public function getEnrolledStudentIds(int $courseId): array{
        return $this->model->where('course_id', $courseId)->pluck('user_id')->all();
    }
}
