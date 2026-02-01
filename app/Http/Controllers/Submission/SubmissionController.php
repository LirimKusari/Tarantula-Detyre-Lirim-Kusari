<?php

namespace App\Http\Controllers\Submission;

use App\Data\Submission\CreateSubmissionData;
use App\Data\Submission\ListSubmissionsData;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseBuilder;
use App\Repositories\SubmissionRepository\SubmissionRepositoryInterface;
use App\Services\AssignmentService\AssignmentServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class SubmissionController extends Controller{
    public function __construct(
        private readonly AssignmentServiceInterface $assignmentService,
        private readonly SubmissionRepositoryInterface $submissionRepository,
        private readonly ResponseBuilder $response
    ){}

    public function index(Request $request): JsonResponse{
        try{
            $data = ListSubmissionsData::fromRequest($request);
            $submissions = $this->submissionRepository->getByStudentId($data->userId);

            return $this->response->status(200, false, 'Submissions retrieved')
                ->data($submissions)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function store(Request $request): JsonResponse{
        try{
            $data = CreateSubmissionData::fromRequest($request);
            $submission = $this->assignmentService->submit($data);

            return $this->response->status(201, false, 'Submission uploaded')
                ->data($submission)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }
}
