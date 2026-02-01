<?php

namespace App\Repositories\AssignmentRepository;

use App\Models\Assignment;
use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepository<Assignment>
 */
class AssignmentRepository extends BaseRepository implements AssignmentRepositoryInterface{
    public function __construct(Assignment $model){
        parent::__construct($model);
    }

    public function getByCourseId(int $courseId): Collection{
        return $this->model->where('course_id', $courseId)
            ->orderBy('deadline')
            ->get();
    }

    public function findWithSubmissions(int $id): ?Assignment{
        return $this->model->with('submissions.user')->find($id);
    }

    public function getAssignmentsForStudent(int $studentId): Collection{
        return $this->model->whereHas('course', fn($q) => $q->whereHas('enrollments', fn($eq) => $eq->where('user_id', $studentId)))
            ->with('course')
            ->orderBy('deadline')
            ->get();
    }
}
