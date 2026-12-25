<?php

namespace App\Support;

use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\Cache;

class RedisWithoutOverlapping extends WithoutOverlapping
{
    protected string $store = 'redis';

    public function handle($job, $next)
    {
        $lock = Cache::store($this->store)->lock($this->getLockKey($job), $this->expiresAfter);

        if ($lock->get()) {
            try {
                $next($job);
            } finally {
                $lock->release();
            }
        } elseif ($this->releaseAfter !== null) {
            $job->release($this->releaseAfter);
        }
    }
}
