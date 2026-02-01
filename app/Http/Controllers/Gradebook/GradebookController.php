<?php

namespace App\Http\Controllers\Gradebook;

use App\Data\Gradebook\ExportGradebookData;
use App\Data\Gradebook\GradebookData;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseBuilder;
use App\Services\GradebookService\GradebookServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class GradebookController extends Controller{
    public function __construct(
        private readonly GradebookServiceInterface $gradebookService,
        private readonly ResponseBuilder $response
    ){}

    public function index(Request $request): JsonResponse{
        try{
            $data = GradebookData::fromRequest($request);
            $result = $this->gradebookService->getGradebook($data);

            return $this->response->status(200, false, 'Gradebook retrieved')
                ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function export(Request $request): StreamedResponse|JsonResponse{
        try{
            $data = ExportGradebookData::fromRequest($request);

            if($data->format !== 'csv'){
                return $this->response->status(400, true, 'Unsupported format. Use format=csv')->build();
            }

            $result = $this->gradebookService->exportGradebook($data);

            return Response::streamDownload(function () use ($result){
                $handle = fopen('php://output', 'w');
                fputcsv($handle, $result['headers']);
                foreach($result['rows'] as $row){
                    fputcsv($handle, $row);
                }
                fclose($handle);
            }, "gradebook_{$result['course']->code}.csv", [
                'Content-Type' => 'text/csv',
            ]);
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }
}
