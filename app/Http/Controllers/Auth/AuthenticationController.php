<?php

namespace App\Http\Controllers\Auth;

use App\Data\Auth\LoginData;
use App\Data\Auth\RegisterData;
use App\Http\Controllers\Controller;
use App\Services\AuthenticationService\AuthenticationServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthenticationController extends Controller{
    public function __construct(
        private readonly AuthenticationServiceInterface $authenticationService
    ){}

    public function register(RegisterData $data): JsonResponse{
        try{
            $result = $this->authenticationService->register($data);
        } catch(\Exception $e){
        }

        return response()->json([
            'user'  => $result['user'],
            'token' => $result['token'],
        ], 201);
    }

    public function login(LoginData $data): JsonResponse{
        try{
            $result = $this->authenticationService->login($data);
        } catch(\Exception $e){
        }

        return response()->json([
            'user'  => $result['user'],
            'token' => $result['token'],
        ]);
    }

    public function logout(Request $request): JsonResponse{
        try{
            $this->authenticationService->logout($request->user());
        } catch(\Exception $e){
        }

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }

    public function user(Request $request): JsonResponse{
        $userId = $request->get("userId");

        try{
            $this->authenticationService->getUser($userId);
        } catch(\Exception $e){
        }

        return response()->json([
            'user' => $user,
        ]);
    }
}
