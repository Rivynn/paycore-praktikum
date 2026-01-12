<?php

namespace App\Repositories;

use App\Repositories\Contract\BaseContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements Contract\BaseContract
{
    public function __construct(
        protected Model $model
    )
    {
    }


    /**
     * @inheritDoc
     */
    public function find(int $id): ?Model
    {
        return $this->model->find($id);
    }

    /**
     * @inheritDoc
     */
    public function findAll(): Collection
    {
        return $this->model->get();
    }

    /**
     * @inheritDoc
     */
    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    /**
     * @inheritDoc
     */
    public function update(int $id, array $data): int
    {
        return $this->model->findOrFail($id)->update($data);
    }

    /**
     * @inheritDoc
     */
    public function delete(int $id): bool
    {
        $user = $this->model->findOrFail($id);

        return (bool) $user->delete();
    }
}
