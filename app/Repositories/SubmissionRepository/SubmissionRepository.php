<?php

namespace App\Repositories\SubmissionRepository;

use App\Models\Submission;
use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepository<Submission>
 */
class SubmissionRepository extends BaseRepository implements SubmissionRepositoryInterface{
    public function __construct(Submission $model){
        parent::__construct($model);
    }

    public function findByAssignmentAndStudent(int $assignmentId, int $studentId): ?Submission{
        return $this->model->where('assignment_id', $assignmentId)
            ->where('user_id', $studentId)
            ->first();
    }

    public function getByAssignmentId(int $assignmentId): Collection{
        return $this->model->where('assignment_id', $assignmentId)
            ->with('user')
            ->get();
    }

    public function getByStudentId(int $studentId): Collection{
        return $this->model->where('user_id', $studentId)
            ->with('assignment.course')
            ->orderByDesc('submitted_at')
            ->get();
    }
}
