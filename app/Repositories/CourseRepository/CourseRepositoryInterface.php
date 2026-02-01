<?php

namespace App\Repositories\CourseRepository;

use App\Models\Course;
use App\Repositories\BaseRepository\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepositoryInterface<Course>
 */
interface CourseRepositoryInterface extends BaseRepositoryInterface{
    public function getAvailableForEnrollment(int $studentId): Collection;

    public function getByProfessorId(int $professorId): Collection;

    public function findWithAssignments(int $id): ?Course;

    public function findWithEnrollments(int $id): ?Course;
}
