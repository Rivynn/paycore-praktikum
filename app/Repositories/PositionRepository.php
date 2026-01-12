<?php

namespace App\Repositories;

use App\Models\Position;
use App\Repositories\BaseRepository;
use App\Repositories\Contract\PositionContract;

class PositionRepository extends BaseRepository implements Contract\PositionContract
{
    public function __construct(
        protected Position $position
    )
    {
        parent::__construct($this->position);
    }
}
