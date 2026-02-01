<?php

namespace App\Services\GradebookService;

use App\Data\Gradebook\ExportGradebookData;
use App\Data\Gradebook\GradebookData;
use App\Models\Assignment;
use App\Models\Submission;
use App\Repositories\CourseRepository\CourseRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class GradebookService implements GradebookServiceInterface{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository
    ){}

    public function getGradebook(GradebookData $data): array{
        $course = $this->courseRepository->find($data->courseId);

        if(!$course){
            throw new ModelNotFoundException('Course not found.');
        }

        if($course->professor_id !== $data->userId){
            throw new AuthorizationException('Not authorized to view this gradebook.');
        }

        $assignments = Assignment::where('course_id', $data->courseId)->orderBy('deadline')->get();
        $enrollments = $course->enrollments()->with('user')->get();

        $gradebook = $this->buildGradebook($enrollments, $assignments);

        return [
            'course'      => $course,
            'assignments' => $assignments,
            'gradebook'   => $gradebook,
        ];
    }

    public function exportGradebook(ExportGradebookData $data): array{
        $course = $this->courseRepository->find($data->courseId);

        if(!$course){
            throw new ModelNotFoundException('Course not found.');
        }

        if($course->professor_id !== $data->userId){
            throw new AuthorizationException('Not authorized to export this gradebook.');
        }

        $assignments = Assignment::where('course_id', $data->courseId)->orderBy('deadline')->get();
        $enrollments = $course->enrollments()->with('user')->get();

        $headers = ['Student ID', 'Student Name', 'Email'];
        foreach($assignments as $a){
            $headers[] = $a->title;
        }
        $headers[] = 'Average';

        $rows = [];
        foreach($enrollments as $enrollment){
            $row = [$enrollment->user_id, $enrollment->user->name, $enrollment->user->email];
            $grades = [];
            foreach($assignments as $assignment){
                $submission = Submission::where('assignment_id', $assignment->id)
                    ->where('user_id', $enrollment->user_id)
                    ->first();
                $grade = $submission?->grade ?? '';
                $row[] = $grade;
                if($grade !== ''){
                    $grades[] = (float) $grade;
                }
            }
            $row[] = count($grades) > 0 ? round(array_sum($grades) / count($grades), 2) : '';
            $rows[] = $row;
        }

        return [
            'course'  => $course,
            'headers' => $headers,
            'rows'    => $rows,
        ];
    }

    private function buildGradebook($enrollments, $assignments): array{
        $gradebook = [];

        foreach($enrollments as $enrollment){
            $row = [
                'student_id'    => $enrollment->user_id,
                'student_name'  => $enrollment->user->name,
                'student_email' => $enrollment->user->email,
                'grades'        => [],
                'average'       => null,
            ];
            $grades = [];

            foreach($assignments as $assignment){
                $submission = Submission::where('assignment_id', $assignment->id)
                    ->where('user_id', $enrollment->user_id)
                    ->first();
                $grade = $submission?->grade ? (float) $submission->grade : null;
                $row['grades'][$assignment->id] = [
                    'assignment_title' => $assignment->title,
                    'grade'            => $grade,
                    'status'           => $submission?->status?->value ?? null,
                ];
                if($grade !== null){
                    $grades[] = $grade;
                }
            }

            $row['average'] = count($grades) > 0 ? round(array_sum($grades) / count($grades), 2) : null;
            $gradebook[] = $row;
        }

        return $gradebook;
    }
}
