<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Support\RedisWithoutOverlapping;

class QueueReservationDemo implements ShouldQueue
{
    use Queueable;

    public int $tries = 0;

    public function __construct(public int $number) {}

    public function displayName(): string { return '10 分鐘保留測試 '.$this->number; }

    private static function overlapMiddleware(): RedisWithoutOverlapping
    {
        return (new RedisWithoutOverlapping(self::class))->shared()->releaseAfter(15)->expireAfter(720);
    }

    public static function overlapLockName(): string
    {
        return self::overlapMiddleware()->getLockKey(new self(0));
    }

    public function middleware(): array
    {
        return [self::overlapMiddleware()];
    }

    public function handle(): void { sleep(600); }
}
