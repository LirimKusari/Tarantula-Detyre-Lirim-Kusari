<?php

namespace App\Repositories\CourseRepository;

use App\Models\Course;
use App\Repositories\BaseRepository\BaseRepository;

/**
 * @extends BaseRepository<Course>
 */
class CourseRepository extends BaseRepository implements CourseRepositoryInterface{
    public function __construct(Course $model){
        parent::__construct($model);
    }

    public function getAvailableForEnrollment(int $studentId): Collection{
        return $this->model->whereDoesntHave('enrollments', fn($q) => $q->where('user_id', $studentId))
            ->where(function ($q){
                $q->whereNull('enrollment_deadline')->orWhere('enrollment_deadline', '>', now());
            })
            ->with('professor')
            ->get();
    }

    public function getByProfessorId(int $professorId): Collection{
        return $this->model->where('professor_id', $professorId)
            ->withCount(['enrollments', 'assignments'])
            ->get();
    }

    public function findWithAssignments(int $id): ?Course{
        return $this->model->with('assignments')->find($id);
    }

    public function findWithEnrollments(int $id): ?Course{
        return $this->model->with(['enrollments.user', 'assignments'])->find($id);
    }
}
