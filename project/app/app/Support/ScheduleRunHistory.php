<?php

namespace App\Support;

use Illuminate\Console\Scheduling\Event;

class ScheduleRunHistory
{
    private static function path(string $id): string
    {
        return storage_path('app/schedule-monitor/'.hash('sha256', $id).'.json');
    }

    public static function last(string $id): ?array
    {
        $path = self::path($id);
        if (!is_file($path)) return null;
        $data = json_decode((string) @file_get_contents($path), true);
        return is_array($data) && in_array($data['status'] ?? null, ['success', 'failure'], true) ? $data : null;
    }

    public static function record(string $id, string $status): void
    {
        if (!in_array($status, ['success', 'failure'], true)) throw new \InvalidArgumentException('無效的執行狀態。');
        $path = self::path($id);
        $directory = dirname($path);
        if (!is_dir($directory) && !@mkdir($directory, 0775, true) && !is_dir($directory)) throw new \RuntimeException('無法建立排程紀錄目錄。');
        $temporary = tempnam($directory, 'run-');
        try {
            $contents = json_encode(['status' => $status, 'finished_at' => now()->toIso8601String()], JSON_THROW_ON_ERROR);
            if ($temporary === false || file_put_contents($temporary, $contents, LOCK_EX) === false || !rename($temporary, $path)) throw new \RuntimeException('無法儲存排程執行紀錄。');
        } finally {
            if ($temporary && is_file($temporary)) unlink($temporary);
        }
    }

    public static function attach(Event $event, string $id): void
    {
        $save = static function (string $status) use ($id): void {
            try { self::record($id, $status); } catch (\Throwable $error) { report($error); }
        };
        $event->onSuccess(static function () use ($save): void { $save('success'); });
        $event->onFailure(static function () use ($save): void { $save('failure'); });
    }
}
