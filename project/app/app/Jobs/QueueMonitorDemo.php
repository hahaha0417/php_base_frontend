<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class QueueMonitorDemo implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $label, public bool $simulateFailure = false) {}

    public function displayName(): string
    {
        return '佇列監控測試：'.$this->label;
    }

    public function handle(): void
    {
        if ($this->simulateFailure) throw new \RuntimeException('這是佇列監控器的模擬失敗測試。');
    }
}
