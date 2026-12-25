<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Support\ScheduleCommandCatalog;
use App\Support\ScheduleTiming;
use App\Support\ScheduleRunHistory;
use Symfony\Component\Process\Process;
use App\Jobs\QueueMonitorDemo;
use App\Jobs\QueueLockDemo;
use App\Jobs\QueueReservationDemo;
use App\Jobs\DatabaseReservationDemo;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:queue-monitor-demo', function () {
    $queue = 'monitor-demo-'.Str::lower(Str::random(10));
    $failedQueue = $queue.'-failure';
    $connection = Queue::connection('database');
    $connection->push(new QueueMonitorDemo('等待中'), '', $queue);
    $connection->push(new QueueMonitorDemo('另一筆等待中'), '', $queue);
    $connection->later(now()->addHour(), new QueueMonitorDemo('延遲一小時'), '', $queue);
    $connection->push(new QueueMonitorDemo('模擬失敗', true), '', $failedQueue);
    $this->line('等待與延遲佇列：'.$queue);
    $this->line('失敗測試佇列：'.$failedQueue);
})->purpose('建立隔離的佇列監控示範工作');

Artisan::command('app:queue-lock-demo {--minutes=5 : 快取鎖有效分鐘數}', function () {
    $minutes = filter_var($this->option('minutes'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1440]]);
    if ($minutes === false) {
        $this->error('鎖定時間必須介於 1 至 1440 分鐘。');
        return 1;
    }
    $id = (string) Str::uuid();
    $pending = QueueLockDemo::dispatch($id, $minutes * 60)->onConnection('database')->onQueue('lock-demo');
    $job = $pending->getJob();
    unset($pending);
    if (empty($job->uniqueLockOwner)) {
        $this->warn('相同工作的快取鎖仍有效，未重複加入佇列。');
        return 1;
    }
    $this->info('已建立 '.$minutes.' 分鐘鎖定的測試工作：'.$id);
})->purpose('建立 Redis 快取鎖的測試工作');

Artisan::command('app:queue-reservation-demo', function () {
    for ($i = 1; $i <= 5; $i++) {
        QueueReservationDemo::dispatch($i)->onConnection('database_reservation_demo')->onQueue('reservation-demo');
    }
    $this->info('已建立 5 筆 10 分鐘保留測試工作，佇列：reservation-demo');
})->purpose('建立 Redis 互斥的長時間佇列測試工作');

Artisan::command('app:queue-db-reservation-demo', function () {
    for ($i = 1; $i <= 5; $i++) {
        DatabaseReservationDemo::dispatch($i)->onConnection('database_reservation_demo')->onQueue('reservation-db-demo');
    }
    $this->info('已建立 5 筆資料庫互斥測試工作，佇列：reservation-db-demo');
})->purpose('建立資料庫互斥的長時間佇列測試工作');

Artisan::command('app:queue-pagination-demo', function () {
    $queue = 'pagination-demo-'.Str::lower(Str::random(8));
    for ($i = 1; $i <= 100; $i++) {
        QueueMonitorDemo::dispatch('分頁測試 '.$i)->onConnection('database')->onQueue($queue);
    }
    $this->info('已建立 100 筆測試工作，佇列：'.$queue.'（無唯一鎖）');
})->purpose('建立佇列分頁測試資料');

$scheduleFile = base_path('setting/schedule_base.php');
$allowedCommands = config('schedule_base.allowed_commands', []);
foreach (is_file($scheduleFile) ? require $scheduleFile : [] as $item) {
    $command = $item['command'] ?? '';
    if (!($item['enabled'] ?? true) || ($item['locked'] ?? true) || !in_array($command, $allowedCommands, true)) continue;
    $catalog = ScheduleCommandCatalog::all();
    $parameters = $item['command_parameters'] ?? [];
    if (!is_array($parameters)) continue;
    $arguments = isset($catalog[$command]) ? ScheduleCommandCatalog::arguments($command, $parameters) : null;
    if ((isset($catalog[$command]) && $arguments === null) || (!isset($catalog[$command]) && $parameters)) continue;

    $makeEvent = function () use ($arguments, $item, $command) {
        $name = 'schedule-base-'.($item['id'] ?? md5($command));
        $event = $arguments !== null
            ? Schedule::call(function () use ($arguments) { (new Process($arguments, base_path(), timeout: 3600))->mustRun(); })
            : Schedule::exec($command);
        $event->name($name)->createMutexNameUsing($name)->withoutOverlapping();
        ScheduleRunHistory::attach($event, (string) ($item['id'] ?? md5($command)));
        return $event;
    };
    foreach (ScheduleTiming::expressions($item) as $expression) {
        $makeEvent()->cron($expression);
    }
}
