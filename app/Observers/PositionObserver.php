<?php

namespace App\Observers;

use App\Models\Position;
use App\Support\CacheKeys;
use Illuminate\Support\Facades\Cache;

class PositionObserver
{
    protected function clearPositionCache(): void
    {
        Cache::forget(CacheKeys::POSITIONS_ALL);
    }
    /**
     * Handle the Position "created" event.
     */
    public function created(Position $position): void
    {
        $this->clearPositionCache();
    }

    /**
     * Handle the Position "updated" event.
     */
    public function updated(Position $position): void
    {
        $this->clearPositionCache();
    }

    /**
     * Handle the Position "deleted" event.
     */
    public function deleted(Position $position): void
    {
        $this->clearPositionCache();
    }

    /**
     * Handle the Position "restored" event.
     */
    public function restored(Position $position): void
    {
        $this->clearPositionCache();
    }

    /**
     * Handle the Position "force deleted" event.
     */
    public function forceDeleted(Position $position): void
    {
        $this->clearPositionCache();
    }
}
