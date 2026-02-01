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
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Database\Eloquent\Collection;

interface AssignmentServiceInterface{
    public function list(ListAssignmentsData $data): Collection;

    public function show(ShowAssignmentData $data): Assignment;

    public function create(CreateAssignmentData $data): Assignment;

    public function update(UpdateAssignmentData $data): Assignment;

    public function delete(DeleteAssignmentData $data): void;

    public function listSubmissions(AssignmentSubmissionsData $data): Collection;

    public function submit(CreateSubmissionData $data): Submission;

    public function gradeSubmission(GradeSubmissionData $data): Submission;

    public function bulkGrade(BulkGradeData $data): array;
}
