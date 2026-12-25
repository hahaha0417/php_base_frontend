<?php

namespace App\Jobs;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class QueueLockDemo implements ShouldQueue, ShouldBeUnique
{
    use Queueable;

    public int $uniqueFor = 300;

    public function __construct(public string $id, int $lockSeconds = 300)
    {
        $this->uniqueFor = $lockSeconds;
    }

    public function uniqueId(): string { return 'queue-lock-demo'; }

    public function uniqueVia(): Repository { return Cache::store('redis'); }

    public function handle(): void {}
}
