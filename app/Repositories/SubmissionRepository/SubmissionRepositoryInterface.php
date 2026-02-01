<?php

namespace App\Repositories\SubmissionRepository;

use App\Models\Submission;
use App\Repositories\BaseRepository\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepositoryInterface<Submission>
 */
interface SubmissionRepositoryInterface extends BaseRepositoryInterface{
    public function findByAssignmentAndStudent(int $assignmentId, int $studentId): ?Submission;

    public function getByAssignmentId(int $assignmentId): Collection;

    public function getByStudentId(int $studentId): Collection;
}
