<?php

namespace App\Services\AuthenticationService;

use App\Data\Auth\AuthResponseData;
use App\Data\Auth\LoginData;
use App\Data\Auth\RegisterData;
use App\Models\User;
use App\Repositories\UserRepository\UserRepositoryInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthenticationService implements AuthenticationServiceInterface{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ){}

    public function register(RegisterData $data): AuthResponseData{
        $createUserArray = [
            'name'     => $data->name,
            'email'    => $data->email,
            'password' => Hash::make($data->password),
            'role'     => $data->role,
        ];

        try{
            DB::beginTransaction();

            $user = $this->userRepository->create($createUserArray);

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

        return new AuthResponseData(
            user: $user,
            token: $tokenString,
        );
    }

    public function login(LoginData $data): AuthResponseData{
        $user = $this->userRepository->findBy('email', $data->email);

        if(!$user || !Hash::check($data->password, $user->password)){
            throw new AuthenticationException("The provided credentials are incorrect");
        }

        $claims = [
            'userId' => $user->id,
            'role'   => $user->role->value,
        ];

        $tokenString = $this->userRepository->createPersonalAccessToken($user->id, $claims);

        if(!$tokenString){
            throw new AuthenticationException("failed to generate auth token");
        }

        return new AuthResponseData(
            user: $user,
            token: $tokenString,
        );
    }

    public function logout(int $userId): void{
        $this->userRepository->logout($userId);
    }

    public function getUser(int $userId): ?User{
        return $this->userRepository->find($userId);
    }
}
