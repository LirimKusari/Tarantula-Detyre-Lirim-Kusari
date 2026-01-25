<?php

namespace App\Repositories\UserRepository;

use App\Models\User;
use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * @extends BaseRepository<User>
 */
class UserRepository extends BaseRepository implements UserRepositoryInterface{
    /**
     * @param   User   $model
     */
    public function __construct(User $model){
        parent::__construct($model);
    }

    public function logout(int $userId): ?bool{
        return $this->find($userId)?->currentAccessToken()?->delete();
    }

    public function createPersonalAccessToken(int $userId, array $claims): ?string{
        $user = $this->find($userId);

        if($user === null){
            throw new ModelNotFoundException("User not found");
        }

        $tokenModel = $user->createToken('auth-token');


        $tokenModel->accessToken->claims = $claims;
        $tokenModel->accessToken->save();

        return $tokenModel->plainTextToken;
    }
}
