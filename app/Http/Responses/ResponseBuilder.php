<?php

namespace App\Http\Responses;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ResponseBuilder{
    private int          $statusCode;
    private bool         $error;
    private string|array $message;
    private mixed        $data;

    public function __construct(){
        $this->statusCode = 400;
        $this->error = false;
        $this->message = "";
        $this->data = null;
    }

    public function status(int $statusCode, bool $error, string|array $message): self{
        $this->statusCode = $statusCode;
        $this->error = $error;
        $this->message = $message;

        return $this;
    }

    public function data(mixed $data): self{
        $this->data = $data;

        return $this;
    }

    public function fromException(Throwable $exception): self{
        match (true) {
            $exception instanceof ValidationException => $this
                ->status(422, true, $exception->getMessage() ?: "Validation failed")
                ->data(["errors" => $exception->errors()]),

            $exception instanceof AuthenticationException => $this
                ->status(401, true, $exception->getMessage() ?: "Unauthorized"),

            $exception instanceof AuthorizationException => $this
                ->status(403, true, $exception->getMessage() ?: "Forbidden"),

            $exception instanceof ModelNotFoundException => $this
                ->status(404, true, $exception->getMessage() ?: "Resource not found"),

            $exception instanceof NotFoundHttpException => $this
                ->status(404, true, $exception->getMessage() ?: "Not found"),

            $exception instanceof HttpException => $this
                ->status($exception->getStatusCode(), true, $exception->getMessage() ?: "An error occurred"),

            default => $this
                ->status(500, true, $exception->getMessage() ?: "An unexpected error occurred"),
        };

        Log::error($this->message . " : " . $exception->getMessage());

        return $this;
    }

    public function build(): JsonResponse{
        $response = [
            "status" => [
                "code"      => $this->statusCode,
                "error"     => $this->error,
                "message"   => $this->message,
                "timestamp" => now()->format("Y-m-d H:i:s"),
            ],
        ];

        if($this->data !== null){
            $response["data"] = $this->data;
        }

        return response()->json($response, $this->statusCode);
    }

    public function getMessageObject(): array{
        $response = [
            "status" => [
                "code"    => $this->statusCode,
                "error"   => $this->error,
                "message" => $this->message,
            ],
        ];

        if($this->data !== null){
            $response["data"] = $this->data;
        }

        return $response;
    }
}
