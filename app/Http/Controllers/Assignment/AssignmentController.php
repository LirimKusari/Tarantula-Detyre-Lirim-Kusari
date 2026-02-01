<?php

namespace App\Http\Controllers\Assignment;

use App\Data\Assignment\BulkGradeData;
use App\Data\Assignment\CreateAssignmentData;
use App\Data\Assignment\DeleteAssignmentData;
use App\Data\Assignment\GradeSubmissionData;
use App\Data\Assignment\ListAssignmentsData;
use App\Data\Assignment\AssignmentSubmissionsData;
use App\Data\Assignment\ShowAssignmentData;
use App\Data\Assignment\UpdateAssignmentData;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseBuilder;
use App\Services\AssignmentService\AssignmentServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class AssignmentController extends Controller{
    public function __construct(
        private readonly AssignmentServiceInterface $assignmentService,
        private readonly ResponseBuilder $response
    ){}

    public function index(Request $request): JsonResponse{
        try{
            $data = ListAssignmentsData::fromRequest($request);
            $assignments = $this->assignmentService->list($data);

            return $this->response->status(200, false, 'Assignments retrieved')
                ->data($assignments)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function store(Request $request): JsonResponse{
        try{
            $data = CreateAssignmentData::fromRequest($request);
            $assignment = $this->assignmentService->create($data);

            return $this->response->status(201, false, 'Assignment created')
                ->data($assignment)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function show(int $assignment, Request $request): JsonResponse{
        try{
            $data = ShowAssignmentData::fromRequest($request, $assignment);
            $result = $this->assignmentService->show($data);

            return $this->response->status(200, false, 'Assignment retrieved')
                ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function update(int $assignment, Request $request): JsonResponse{
        try{
            $data = UpdateAssignmentData::fromRequest($request, $assignment);
            $result = $this->assignmentService->update($data);

            return $this->response->status(200, false, 'Assignment updated')
                ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function destroy(int $assignment, Request $request): JsonResponse{
        try{
            $data = DeleteAssignmentData::fromRequest($request, $assignment);
            $this->assignmentService->delete($data);

            return $this->response->status(200, false, 'Assignment deleted')
                ->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function submissions(int $assignment, Request $request): JsonResponse{
        try{
            $data = AssignmentSubmissionsData::fromRequest($request, $assignment);
            $submissions = $this->assignmentService->listSubmissions($data);

            return $this->response->status(200, false, 'Submissions retrieved')
                ->data($submissions)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function gradeSubmission(int $submission, Request $request): JsonResponse{
        try{
            $data = GradeSubmissionData::fromRequest($request, $submission);
            $result = $this->assignmentService->gradeSubmission($data);

            return $this->response->status(200, false, 'Submission graded')
                ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function bulkGrade(Request $request): JsonResponse{
        try{
            $data = BulkGradeData::fromRequest($request);
            $results = $this->assignmentService->bulkGrade($data);

            return $this->response->status(200, false, 'Bulk grading completed')
                ->data($results)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }
}
