<?php

namespace App\Services\AssignmentService;

use App\Data\Assignment\BulkGradeData;
use App\Data\Assignment\CreateAssignmentData;
use App\Data\Assignment\DeleteAssignmentData;
use App\Data\Assignment\GradeSubmissionData;
use App\Data\Assignment\ListAssignmentsData;
use App\Data\Assignment\AssignmentSubmissionsData;
use App\Data\Assignment\ShowAssignmentData;
use App\Data\Assignment\UpdateAssignmentData;
use App\Data\Submission\CreateSubmissionData;
use App\Enums\SubmissionStatus;
use App\Enums\UserRole;
use App\Models\Assignment;
use App\Models\Submission;
use App\Repositories\AssignmentRepository\AssignmentRepositoryInterface;
use App\Repositories\CourseEnrollmentRepository\CourseEnrollmentRepositoryInterface;
use App\Repositories\CourseRepository\CourseRepositoryInterface;
use App\Repositories\SubmissionRepository\SubmissionRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class AssignmentService implements AssignmentServiceInterface{
    public function __construct(
        private readonly AssignmentRepositoryInterface $assignmentRepository,
        private readonly SubmissionRepositoryInterface $submissionRepository,
        private readonly CourseRepositoryInterface $courseRepository,
        private readonly CourseEnrollmentRepositoryInterface $enrollmentRepository
    ){}

    public function list(ListAssignmentsData $data): Collection{
        $role = UserRole::tryFrom($data->role);

        if($data->courseId !== null){
            $course = $this->courseRepository->find($data->courseId);

            if(!$course){
                throw new ModelNotFoundException('Course not found.');
            }

            $canView = $course->professor_id === $data->userId
                || $role === UserRole::Admin
                || $role === UserRole::TA
                || $this->enrollmentRepository->findByCourseAndStudent($data->courseId, $data->userId) !== null;

            if(!$canView){
                throw new AuthorizationException('Not authorized to view assignments for this course.');
            }

            return $this->assignmentRepository->getByCourseId($data->courseId);
        }

        if(in_array($role, [UserRole::Professor, UserRole::TA, UserRole::Admin], true)){
            $courses = $this->courseRepository->getByProfessorId($data->userId);
            $courseIds = $courses->pluck('id')->toArray();

            return Assignment::whereIn('course_id', $courseIds)->with('course')->orderBy('deadline')->get();
        }

        return $this->assignmentRepository->getAssignmentsForStudent($data->userId);
    }

    public function show(ShowAssignmentData $data): Assignment{
        $assignment = $this->assignmentRepository->find($data->assignmentId);

        if(!$assignment){
            throw new ModelNotFoundException('Assignment not found.');
        }

        $role = UserRole::tryFrom($data->role);
        $canView = $assignment->course->professor_id === $data->userId
            || $role === UserRole::Admin
            || $role === UserRole::TA
            || $this->enrollmentRepository->findByCourseAndStudent($assignment->course_id, $data->userId) !== null;

        if(!$canView){
            throw new AuthorizationException('Not authorized to view this assignment.');
        }

        return $assignment->load('course');
    }

    public function create(CreateAssignmentData $data): Assignment{
        $course = $this->courseRepository->find($data->courseId);

        if(!$course){
            throw new ModelNotFoundException('Course not found.');
        }

        if($course->professor_id !== $data->userId){
            throw new AuthorizationException('Not authorized to create assignments for this course.');
        }

        return DB::transaction(function () use ($data){
            return $this->assignmentRepository->create([
                'title'       => $data->title,
                'description' => $data->description,
                'deadline'    => \Carbon\Carbon::parse($data->deadline),
                'rubric'      => $data->rubric,
                'course_id'   => $data->courseId,
            ]);
        });
    }

    public function update(UpdateAssignmentData $data): Assignment{
        $assignment = $this->assignmentRepository->find($data->assignmentId);

        if(!$assignment){
            throw new ModelNotFoundException('Assignment not found.');
        }

        if($assignment->course->professor_id !== $data->userId){
            throw new AuthorizationException('Not authorized to update this assignment.');
        }

        $attrs = array_filter([
            'title'       => $data->title,
            'description' => $data->description,
            'deadline'    => $data->deadline ? \Carbon\Carbon::parse($data->deadline) : null,
            'rubric'      => $data->rubric,
        ], fn($v) => $v !== null);

        return $this->assignmentRepository->update($assignment, $attrs);
    }

    public function delete(DeleteAssignmentData $data): void{
        $assignment = $this->assignmentRepository->find($data->assignmentId);

        if(!$assignment){
            throw new ModelNotFoundException('Assignment not found.');
        }

        if($assignment->course->professor_id !== $data->userId){
            throw new AuthorizationException('Not authorized to delete this assignment.');
        }

        $this->assignmentRepository->delete($assignment);
    }

    public function listSubmissions(AssignmentSubmissionsData $data): Collection{
        $assignment = $this->assignmentRepository->find($data->assignmentId);

        if(!$assignment){
            throw new ModelNotFoundException('Assignment not found.');
        }

        if($assignment->course->professor_id !== $data->userId){
            throw new AuthorizationException('Not authorized to view submissions for this assignment.');
        }

        return $this->submissionRepository->getByAssignmentId($data->assignmentId);
    }

    public function submit(CreateSubmissionData $data): Submission{
        $assignment = $this->assignmentRepository->find($data->assignmentId);

        if(!$assignment){
            throw new ModelNotFoundException('Assignment not found.');
        }

        $enrolled = $this->enrollmentRepository->findByCourseAndStudent($assignment->course_id, $data->userId);

        if(!$enrolled){
            throw new AuthorizationException('Not enrolled in this course.');
        }

        $existing = $this->submissionRepository->findByAssignmentAndStudent($data->assignmentId, $data->userId);

        $filePath = null;
        if($data->file){
            $filePath = $data->file->store("submissions/{$data->assignmentId}/{$data->userId}", 'local');
        }

        if($existing){
            $existing->update([
                'status'       => SubmissionStatus::Submitted,
                'file_path'    => $filePath ?? $existing->file_path,
                'submitted_at' => now(),
                'grade'        => null,
                'feedback'     => null,
                'graded_at'    => null,
            ]);
            return $existing->fresh();
        }

        return DB::transaction(function () use ($data, $filePath){
            return $this->submissionRepository->create([
                'assignment_id' => $data->assignmentId,
                'user_id'       => $data->userId,
                'status'        => SubmissionStatus::Submitted,
                'file_path'     => $filePath,
                'submitted_at'  => now(),
            ]);
        });
    }

    public function gradeSubmission(GradeSubmissionData $data): Submission{
        $submission = $this->submissionRepository->find($data->submissionId);

        if(!$submission){
            throw new ModelNotFoundException('Submission not found.');
        }

        if($submission->assignment->course->professor_id !== $data->userId){
            throw new AuthorizationException('Not authorized to grade this submission.');
        }

        $submission->update([
            'grade'     => $data->grade,
            'feedback'  => $data->feedback,
            'status'    => SubmissionStatus::Graded,
            'graded_at' => now(),
        ]);

        return $submission->fresh();
    }

    public function bulkGrade(BulkGradeData $data): array{
        $results = [];

        foreach($data->grades as $submissionId => $gradeInfo){
            try{
                $gradeData = new GradeSubmissionData(
                    submissionId: (int) $submissionId,
                    userId: $data->userId,
                    grade: (float) $gradeInfo['grade'],
                    feedback: $gradeInfo['feedback'] ?? null,
                );
                $this->gradeSubmission($gradeData);
                $results[$submissionId] = ['success' => true];
            } catch(\Throwable $e){
                $results[$submissionId] = ['error' => $e->getMessage()];
            }
        }

        return $results;
    }
}
