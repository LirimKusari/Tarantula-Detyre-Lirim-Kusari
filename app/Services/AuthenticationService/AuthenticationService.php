<?php

namespace App\Services\AuthenticationService;

use App\Data\Auth\AuthResponseData;
use App\Data\Auth\ForgotPasswordData;
use App\Data\Auth\LoginData;
use App\Data\Auth\RegisterData;
use App\Data\Auth\ResetPasswordData;
use App\Models\User;
use App\Repositories\UserRepository\UserRepositoryInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AuthenticationService implements AuthenticationServiceInterface{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ){}

    public function register(RegisterData $data): AuthResponseData{
        $createUserArray = [
            'name'     => $data->name,
            'email'    => $data->email,
            'password' => Hash::make($data->password),
            'role'     => $data->role ?? \App\Enums\UserRole::Student,
        ];

        try{
            DB::beginTransaction();

            $user = $this->userRepository->create($createUserArray);
            $user->sendEmailVerificationNotification();

            $claims = [
                'userId' => $user->id,
                'role'   => $user->role->value,
            ];

            $tokenString = $this->userRepository->createPersonalAccessToken($user->id, $claims);

            DB::commit();
        } catch(\Exception $e){
            DB::rollBack();

            throw new AuthenticationException("Failed to create user, error: " . $e->getMessage());
        }

        return new AuthResponseData(user: $user, token: $tokenString,);
    }

    public function login(LoginData $data): AuthResponseData{
        $user = $this->userRepository->findBy('email', $data->email);

        if(!$user || !Hash::check($data->password, $user->password)){
            throw new AuthenticationException("The provided credentials are incorrect");
        }

        if(!$user->hasVerifiedEmail()){
            throw new AuthenticationException("Please verify your email address before logging in.");
        }

        $claims = [
            'userId' => $user->id,
            'role'   => $user->role->value,
        ];

        $tokenString = $this->userRepository->createPersonalAccessToken($user->id, $claims);

        if(!$tokenString){
            throw new AuthenticationException("failed to generate auth token");
        }

        return new AuthResponseData(user: $user, token: $tokenString,);
    }

    public function logout(int $userId): void{
        $this->userRepository->logout($userId);
    }

    public function getUser(int $userId): ?User{
        return $this->userRepository->find($userId);
    }

    public function forgotPassword(ForgotPasswordData $data): void{
        $status = Password::sendResetLink(['email' => $data->email]);

        if($status === Password::INVALID_USER){
            throw new AuthenticationException("We can't find a user with that email address.");
        }

        if($status !== Password::RESET_LINK_SENT){
            throw new AuthenticationException("Unable to send password reset link.");
        }
    }

    public function resetPassword(ResetPasswordData $data): void{
        $status = Password::reset(
            [
                'email'                 => $data->email,
                'password'              => $data->password,
                'password_confirmation' => $data->passwordConfirmation,
                'token'                 => $data->token,
            ],
            function(User $user, string $password){
                $user->forceFill(['password' => Hash::make($password)])->save();
            }
        );

        if($status === Password::INVALID_TOKEN){
            throw new AuthenticationException("This password reset token is invalid or has expired.");
        }

        if($status === Password::INVALID_USER){
            throw new AuthenticationException("We can't find a user with that email address.");
        }

        if($status !== Password::PASSWORD_RESET){
            throw new AuthenticationException("Unable to reset password.");
        }
    }

    public function resendVerificationEmail(int $userId): void{
        $user = $this->userRepository->find($userId);

        if(!$user){
            throw new AuthenticationException("User not found.");
        }

        if($user->hasVerifiedEmail()){
            throw new AuthenticationException("Email is already verified.");
        }

        $user->sendEmailVerificationNotification();
    }

    public function verifyEmail(int $userId, string $hash): bool{
        $user = $this->userRepository->find($userId);

        if(!$user){
            return false;
        }

        if($user->hasVerifiedEmail()){
            return true;
        }

        if(!hash_equals((string) $userId, (string) $user->getKey())){
            return false;
        }

        if(!hash_equals((string) $hash, sha1($user->getEmailForVerification()))){
            return false;
        }

        $user->markEmailAsVerified();

        return true;
    }
}
