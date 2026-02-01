<?php

namespace App\Services\DashboardService;

use App\Data\Dashboard\ProfessorDashboardData;
use App\Data\Dashboard\StudentDashboardData;
use App\Models\Course;
use App\Repositories\AssignmentRepository\AssignmentRepositoryInterface;
use App\Repositories\SubmissionRepository\SubmissionRepositoryInterface;

class DashboardService implements DashboardServiceInterface{
    public function __construct(
        private readonly AssignmentRepositoryInterface $assignmentRepository,
        private readonly SubmissionRepositoryInterface $submissionRepository
    ){}

    public function studentDashboard(StudentDashboardData $data): array{
        $assignments = $this->assignmentRepository->getAssignmentsForStudent($data->userId);
        $submissions = $this->submissionRepository->getByStudentId($data->userId);

        $upcomingDeadlines = $assignments
            ->filter(fn($a) => $a->deadline->isFuture())
            ->sortBy('deadline')
            ->take(5)
            ->values();

        $totalAssignments = $assignments->count();
        $gradedCount = $submissions->whereNotNull('grade')->count();
        $completionRate = $totalAssignments > 0 ? round($gradedCount / $totalAssignments * 100, 1) : 0;

        $grades = $submissions->whereNotNull('grade')->pluck('grade')->map(fn($g) => (float) $g);
        $averageGrade = $grades->isNotEmpty() ? round($grades->avg(), 2) : null;

        return [
            'upcoming_deadlines' => $upcomingDeadlines,
            'completion_rate'    => $completionRate,
            'average_grade'      => $averageGrade,
            'total_assignments'  => $totalAssignments,
            'graded_count'       => $gradedCount,
        ];
    }

    public function professorDashboard(ProfessorDashboardData $data): array{
        $courses = Course::where('professor_id', $data->userId)
            ->withCount(['enrollments', 'assignments'])
            ->get();

        return [
            'courses'        => $courses,
            'total_courses'  => $courses->count(),
            'total_students' => $courses->sum('enrollments_count'),
        ];
    }
}
