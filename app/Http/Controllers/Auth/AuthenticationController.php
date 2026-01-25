<?php

namespace App\Http\Controllers\Auth;

use App\Data\Auth\LoginData;
use App\Data\Auth\RegisterData;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseBuilder;
use App\Services\AuthenticationService\AuthenticationServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class AuthenticationController extends Controller{
    public function __construct(
        private readonly AuthenticationServiceInterface $authenticationService,
        private readonly ResponseBuilder $response
    ){}

    public function register(RegisterData $data): JsonResponse{
        try{
            $result = $this->authenticationService->register($data);

            return $this->response->status(201, false, 'User registered successfully')
                                  ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function login(LoginData $data): JsonResponse{
        try{
            $result = $this->authenticationService->login($data);

            return $this->response->status(200, false, 'Login successful')
                                  ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function logout(Request $request): JsonResponse{
        $userId = $request->get("userId");

        try{
            $this->authenticationService->logout($userId);

            return $this->response->status(200, false, 'Logged out successfully')
                                  ->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function user(Request $request): JsonResponse{
        $userId = $request->get("userId");

        try{
            $user = $this->authenticationService->getUser($userId);

            if(!$user){
                return $this->response->status(404, true, 'User not found')
                                      ->build();
            }

            return $this->response->status(200, false, 'User retrieved successfully')
                                  ->data($user)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }
}
