<?php

namespace App\Providers;

use App\Repositories\Contract\UserContract;
use App\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryBindingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserContract::class, UserRepository::class);
    }

    public function boot(): void
    {
    }
}
