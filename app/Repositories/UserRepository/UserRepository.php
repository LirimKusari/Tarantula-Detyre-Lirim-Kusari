<?php

namespace App\Repositories\UserRepository;

use App\Models\User;
use App\Repositories\BaseRepository\BaseRepository;

/**
 * @extends BaseRepository<User>
 */
class UserRepository extends BaseRepository implements UserRepositoryInterface{
    /**
     * @param User $model
     */
    public function __construct(User $model){
        parent::__construct($model);
    }
}
