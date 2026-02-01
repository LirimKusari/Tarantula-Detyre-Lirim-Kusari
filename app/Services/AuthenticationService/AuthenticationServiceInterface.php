<?php

namespace App\Services\AuthenticationService;

use App\Data\Auth\AuthResponseData;
use App\Data\Auth\ForgotPasswordData;
use App\Data\Auth\LoginData;
use App\Data\Auth\RegisterData;
use App\Data\Auth\ResetPasswordData;
use App\Models\User;

interface AuthenticationServiceInterface{
    /**
     * Register a new user.
     *
     * @param   RegisterData   $data
     *
     * @return AuthResponseData
     */
    public function register(RegisterData $data): AuthResponseData;

    /**
     * Login a user.
     *
     * @param   LoginData   $data
     *
     * @return AuthResponseData
     */
    public function login(LoginData $data): AuthResponseData;

    /**
     * Logout a user.
     *
     * @param   int   $userId
     *
     * @return void
     */
    public function logout(int $userId): void;

    /**
     * Get a user by ID.
     *
     * @param   int   $userId
     *
     * @return User|null
     */
    public function getUser(int $userId): ?User;

    /**
     * Send password reset link to user's email.
     *
     * @param ForgotPasswordData $data
     * @return void
     */
    public function forgotPassword(ForgotPasswordData $data): void;

    /**
     * Reset user password with token.
     *
     * @param ResetPasswordData $data
     * @return void
     */
    public function resetPassword(ResetPasswordData $data): void;

    /**
     * Resend email verification to user.
     *
     * @param int $userId
     * @return void
     */
    public function resendVerificationEmail(int $userId): void;

    /**
     * Verify user email with signed URL params.
     *
     * @param int $userId
     * @param string $hash
     * @return bool
     */
    public function verifyEmail(int $userId, string $hash): bool;
}
