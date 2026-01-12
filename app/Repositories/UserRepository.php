<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\BaseRepository;
use App\Repositories\Contract\UserContract;

class UserRepository extends BaseRepository implements Contract\UserContract
{
    public function __construct(
        protected User $user
    )
    {
        parent::__construct($this->user);
    }
}
