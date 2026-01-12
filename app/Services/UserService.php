<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contract\UserContract;
use App\Support\CacheKeys;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

final class UserService
{
    public function __construct(
        protected UserContract $userRepository
    ){}

    /**
     * @return Collection
     */
    public function getAll(): Collection
    {
        $cacheDuration = now()->addMinutes(10);

        return  Cache::remember(
            CacheKeys::USERS_ALL,
            $cacheDuration,
            fn () => $this->userRepository->findAll()
        );
    }

    /**
     * @throws \Throwable
     */
    public function create(array $data = []): User
    {
        return DB::transaction(function () use ($data) {
            $data['password'] = Hash::make($data['password']);

            return $this->userRepository->create($data);
        });
    }

    /**
     * @throws \Throwable
     */
    public function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            return $this->userRepository->update($id, $data);
        });
    }

    /**
     * @throws \Throwable
     */
    public function delete (int $id)
    {
        return DB::transaction(function () use ($id) {
           return $this->userRepository->delete($id);
        });
    }
}
