<?php

namespace App\Providers;

use App\Repositories\Contract\PositionContract;
use App\Repositories\Contract\UserContract;
use App\Repositories\PositionRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryBindingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserContract::class, UserRepository::class);
        $this->app->bind(PositionContract::class, PositionRepository::class);
    }

    public function boot(): void
    {
    }
}
