<?php

namespace App\Services;

use App\Models\Position;
use App\Repositories\Contract\PositionContract;
use App\Support\CacheKeys;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

final class PositionService
{

    public function __construct(
        protected PositionContract $positionRepository
    )
    {}

    public function getAll(): Collection
    {
        $cacheDuration = now()->addMinutes(10);

        return  Cache::remember(
            CacheKeys::POSITIONS_ALL,
            $cacheDuration,
            fn () => $this->positionRepository->findAll()
        );
    }

    /**
     * @throws \Throwable
     */
    public function create(array $data = []): Position
    {
        return DB::transaction(function () use ($data) {
            return $this->positionRepository->create($data);
        });
    }

    /**
     * @throws \Throwable
     */
    public function update(int $id, array $data): int
    {
        return DB::transaction(function () use ($id, $data) {
            return $this->positionRepository->update($id, $data);
        });
    }

    /**
     * @throws \Throwable
     */
    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            return $this->positionRepository->delete($id);
        });
    }
}
