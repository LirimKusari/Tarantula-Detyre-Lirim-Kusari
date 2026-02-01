<?php

namespace App\Services\CourseService;

use App\Data\Course\AvailableCoursesData;
use App\Data\Course\CourseEnrollmentsData;
use App\Data\Course\CreateCourseData;
use App\Data\Course\DeleteCourseData;
use App\Data\Course\DropCourseData;
use App\Data\Course\EnrollCourseData;
use App\Data\Course\ListCoursesData;
use App\Data\Course\ShowCourseData;
use App\Data\Course\UpdateCourseData;
use App\Enums\UserRole;
use App\Models\Course;
use App\Repositories\CourseEnrollmentRepository\CourseEnrollmentRepositoryInterface;
use App\Repositories\CourseRepository\CourseRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class CourseService implements CourseServiceInterface{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository,
        private readonly CourseEnrollmentRepositoryInterface $enrollmentRepository
    ){}

    public function list(ListCoursesData $data): Collection{
        $role = UserRole::tryFrom($data->role);

        return match ($role){
            UserRole::Admin => $this->courseRepository->all(),
            UserRole::Professor, UserRole::TA => $this->courseRepository->getByProfessorId($data->userId),
            default => new Collection($this->enrollmentRepository->getByStudentId($data->userId)),
        };
    }

    public function show(ShowCourseData $data): Course{
        $course = $this->courseRepository->findWithAssignments($data->courseId);

        if(!$course){
            throw new ModelNotFoundException('Course not found.');
        }

        $enrolled = $this->enrollmentRepository->findByCourseAndStudent($data->courseId, $data->userId);
        $isProfessor = $course->professor_id === $data->userId;

        if(!$enrolled && !$isProfessor){
            throw new AuthorizationException('Not authorized to view this course.');
        }

        return $course;
    }

    public function create(CreateCourseData $data): Course{
        return DB::transaction(function () use ($data){
            return $this->courseRepository->create([
                'name'                => $data->name,
                'description'         => $data->description,
                'code'                => $data->code,
                'enrollment_deadline' => $data->enrollmentDeadline ? \Carbon\Carbon::parse($data->enrollmentDeadline) : null,
                'drop_deadline'       => $data->dropDeadline ? \Carbon\Carbon::parse($data->dropDeadline) : null,
                'professor_id'        => $data->userId,
            ]);
        });
    }

    public function update(UpdateCourseData $data): Course{
        $course = $this->courseRepository->find($data->courseId);

        if(!$course){
            throw new ModelNotFoundException('Course not found.');
        }

        if($course->professor_id !== $data->userId){
            throw new AuthorizationException('Not authorized to manage this course.');
        }

        $attrs = array_filter([
            'name'                => $data->name,
            'description'         => $data->description,
            'code'                => $data->code,
            'enrollment_deadline' => $data->enrollmentDeadline ? \Carbon\Carbon::parse($data->enrollmentDeadline) : null,
            'drop_deadline'       => $data->dropDeadline ? \Carbon\Carbon::parse($data->dropDeadline) : null,
        ], fn($v) => $v !== null);

        return $this->courseRepository->update($course, $attrs);
    }

    public function delete(DeleteCourseData $data): void{
        $course = $this->courseRepository->find($data->courseId);

        if(!$course){
            throw new ModelNotFoundException('Course not found.');
        }

        if($course->professor_id !== $data->userId){
            throw new AuthorizationException('Not authorized to manage this course.');
        }

        $this->courseRepository->delete($course);
    }

    public function available(AvailableCoursesData $data): Collection{
        return $this->courseRepository->getAvailableForEnrollment($data->userId);
    }

    public function enroll(EnrollCourseData $data): void{
        $course = $this->courseRepository->find($data->courseId);

        if(!$course){
            throw new ModelNotFoundException('Course not found.');
        }

        if($course->enrollment_deadline && $course->enrollment_deadline->isPast()){
            throw new AuthorizationException('Enrollment deadline has passed.');
        }

        if($this->enrollmentRepository->findByCourseAndStudent($data->courseId, $data->userId)){
            throw new AuthorizationException('Already enrolled in this course.');
        }

        $this->enrollmentRepository->create([
            'course_id'   => $data->courseId,
            'user_id'     => $data->userId,
            'enrolled_at' => now(),
        ]);
    }

    public function drop(DropCourseData $data): void{
        $course = $this->courseRepository->find($data->courseId);

        if(!$course){
            throw new ModelNotFoundException('Course not found.');
        }

        if($course->drop_deadline && $course->drop_deadline->isPast()){
            throw new AuthorizationException('Drop deadline has passed.');
        }

        $enrollment = $this->enrollmentRepository->findByCourseAndStudent($data->courseId, $data->userId);

        if(!$enrollment){
            throw new AuthorizationException('Not enrolled in this course.');
        }

        $this->enrollmentRepository->delete($enrollment);
    }

    public function enrollments(CourseEnrollmentsData $data): Course{
        $course = $this->courseRepository->findWithEnrollments($data->courseId);

        if(!$course){
            throw new ModelNotFoundException('Course not found.');
        }

        if($course->professor_id !== $data->userId){
            throw new AuthorizationException('Not authorized to view enrollments for this course.');
        }

        return $course;
    }
}
