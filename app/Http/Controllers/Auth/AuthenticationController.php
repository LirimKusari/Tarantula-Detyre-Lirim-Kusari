<?php

namespace App\Http\Controllers\Auth;

use App\Data\Auth\ForgotPasswordData;
use App\Data\Auth\LoginData;
use App\Data\Auth\RegisterData;
use App\Data\Auth\ResetPasswordData;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseBuilder;
use App\Services\AuthenticationService\AuthenticationServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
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

    public function forgotPassword(ForgotPasswordData $data): JsonResponse{
        try{
            $this->authenticationService->forgotPassword($data);

            return $this->response->status(200, false, 'Password reset link sent to your email')
                ->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function resetPassword(ResetPasswordData $data): JsonResponse{
        try{
            $this->authenticationService->resetPassword($data);

            return $this->response->status(200, false, 'Password reset successfully')
                ->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function resendVerificationEmail(Request $request): JsonResponse{
        $userId = $request->get("userId");

        try{
            $this->authenticationService->resendVerificationEmail($userId);

            return $this->response->status(200, false, 'Verification email sent')
                ->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function verifyEmail(Request $request): JsonResponse{
        $request->validate([
            'id'   => 'required|integer',
            'hash' => 'required|string',
        ]);

        $userId = (int) $request->input('id');
        $hash   = $request->input('hash');

        if(!URL::hasValidSignature($request)){
            return $this->response->status(403, true, 'Invalid or expired verification link')
                ->build();
        }

        try{
            $verified = $this->authenticationService->verifyEmail($userId, $hash);

            if(!$verified){
                return $this->response->status(400, true, 'Unable to verify email')
                    ->build();
            }

            return $this->response->status(200, false, 'Email verified successfully')
                ->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }
}
