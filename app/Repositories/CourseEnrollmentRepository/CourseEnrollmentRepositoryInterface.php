<?php

namespace App\Repositories\CourseEnrollmentRepository;

use App\Models\CourseEnrollment;
use App\Repositories\BaseRepository\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepositoryInterface<CourseEnrollment>
 */
interface CourseEnrollmentRepositoryInterface extends BaseRepositoryInterface{
    public function getByStudentId(int $studentId): Collection;

    public function findByCourseAndStudent(int $courseId, int $studentId): ?CourseEnrollment;

    public function getEnrolledStudentIds(int $courseId): array;
}
