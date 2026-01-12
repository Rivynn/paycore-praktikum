<?php

namespace App\Observers;

use App\Models\User;
use App\Support\CacheKeys;
use Illuminate\Support\Facades\Cache;

class UserObserver
{

    protected function clearUsersCache(): void
    {
        Cache::forget(CacheKeys::USERS_ALL);
    }
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        $this->clearUsersCache();
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        $this->clearUsersCache();
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        $this->clearUsersCache();
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        $this->clearUsersCache();
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        $this->clearUsersCache();
    }
}
