<?php

namespace App\Repositories\AssignmentRepository;

use App\Models\Assignment;
use App\Repositories\BaseRepository\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepositoryInterface<Assignment>
 */
interface AssignmentRepositoryInterface extends BaseRepositoryInterface{
    public function getByCourseId(int $courseId): Collection;

    public function findWithSubmissions(int $id): ?Assignment;

    public function getAssignmentsForStudent(int $studentId): Collection;
}
