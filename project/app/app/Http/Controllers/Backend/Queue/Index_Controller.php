<?php

namespace App\Http\Controllers\Backend\Queue;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Cache\RedisStore;
use App\Support\RedisQueueLockMonitor;
use App\Jobs\QueueReservationDemo;
use App\Jobs\DatabaseReservationDemo;
use App\Support\DatabaseQueueLockMonitor;

class Index_Controller extends \hahaha\base_ontroller
{
    private const RECENT_LIMIT = 30;

    public function Monitor()
    {
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \stdClass;
        $parameter->page->title = 'hahaha官網 - 後台 - 佇列監視器';
        $parameter->is_static = false;
        return view('backend.queue.monitor', ['parameter' => $parameter]);
    }

    public function LockMonitor()
    {
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \stdClass;
        $parameter->page->title = 'hahaha官網 - 後台 - Job佇列鎖監視';
        $parameter->is_static = false;
        return view('backend.queue.lock', ['parameter' => $parameter]);
    }

    private function jobName(?string $payload): string
    {
        $decoded = json_decode($payload ?? '', true);
        $name = is_array($decoded) ? ($decoded['displayName'] ?? $decoded['job'] ?? null) : null;
        return is_string($name) && $name !== '' ? $name : '未命名工作';
    }

    private function lockDetails(?string $payload): array
    {
        $decoded = json_decode($payload ?? '', true);
        if (($decoded['data']['commandName'] ?? null) === DatabaseReservationDemo::class) {
            $name = DatabaseReservationDemo::overlapLockName();
            try {
                return ['lock_name' => $name, 'lock_store' => 'database'] + app(DatabaseQueueLockMonitor::class)->snapshot();
            } catch (\Throwable $error) {
                report($error);
                return ['lock_name' => $name, 'lock_store' => 'database', 'locked' => null, 'lock_token' => null];
            }
        }
        if (($decoded['data']['commandName'] ?? null) === QueueReservationDemo::class) {
            $name = QueueReservationDemo::overlapLockName();
            try {
                $token = app(RedisQueueLockMonitor::class)->tokenFor($name);
                return ['lock_name' => $name, 'locked' => $token !== null, 'lock_token' => $token];
            } catch (\Throwable $error) {
                report($error);
                return ['lock_name' => $name, 'locked' => null, 'lock_token' => null];
            }
        }
        $hidden = $decoded['illuminate:log:context']['hidden'] ?? [];
        $decode = static function ($value) {
            if (!is_string($value) || !preg_match('/^s:\d+:".*";$/s', $value)) return null;
            $result = @unserialize($value, ['allowed_classes' => false]);
            return is_string($result) ? $result : null;
        };
        $name = $decode($hidden['laravel_unique_job_key'] ?? null);
        if ($name === null) return ['lock_name' => null, 'locked' => null];
        try {
            $storeName = $decode($hidden['laravel_unique_job_cache_store'] ?? null);
            $store = Cache::store($storeName)->getStore();
            $locked = $store instanceof RedisStore ? (bool) $store->lockConnection()->exists($store->getPrefix().$name) : null;
            $token = $locked && ($storeName ?? config('cache.default')) === 'redis' ? app(RedisQueueLockMonitor::class)->tokenFor($name) : null;
        } catch (\Throwable $error) {
            report($error);
            $locked = null;
            $token = null;
        }
        return ['lock_name' => $name, 'locked' => $locked, 'lock_token' => $token];
    }

    private function filterQueue(Builder $query, string $queue): void
    {
        if ($queue !== '') {
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $queue);
            $query->whereRaw("LOWER(queue) LIKE ? ESCAPE '!'", ['%'.mb_strtolower($escaped).'%']);
        }
    }

    public function LockMonitorData(Request $request, RedisQueueLockMonitor $monitor, DatabaseQueueLockMonitor $databaseMonitor)
    {
        $filters = $request->validate(['name' => 'nullable|string|max:200', 'lock' => 'nullable|in:all,locked,unlocked']);
        $messages = [];
        try {
            $result = $monitor->list(trim($filters['name'] ?? ''), $filters['lock'] ?? 'all');
        } catch (\Throwable $error) {
            report($error);
            $result = ['connection' => config('cache.stores.redis.lock_connection', 'default'), 'server_time_ms' => (int) (microtime(true) * 1000), 'timezone' => config('app.timezone', 'UTC'), 'items' => [], 'truncated' => false];
            $messages[] = '無法連線 Redis 或讀取鎖，請檢查 Redis 連線與權限。';
        }
        if (($filters['lock'] ?? 'all') !== 'unlocked') {
            try {
                $name = DatabaseReservationDemo::overlapLockName();
                $snapshot = $databaseMonitor->snapshot();
                if ($snapshot['locked'] && (trim($filters['name'] ?? '') === '' || mb_stripos($name, trim($filters['name'])) !== false)) {
                    $expiry = $snapshot['expires_unix_ms'];
                    array_unshift($result['items'], ['name' => $name, 'store' => 'database', 'locked' => true, 'expires_unix_ms' => $expiry, 'expires_at' => Carbon::createFromTimestampMs($expiry, $result['timezone'])->format('Y-m-d H:i:s'), 'token' => $snapshot['lock_token']]);
                    if (count($result['items']) > self::RECENT_LIMIT) { array_pop($result['items']); $result['truncated'] = true; }
                }
            } catch (\Throwable $error) { report($error); $messages[] = '無法讀取資料庫快取鎖。'; }
        } else $messages[] = '鎖到期或解鎖後無法列出未上鎖的項目。';
        $result['message'] = $messages ? implode(' ', $messages) : null;
        return response()->json($result)->header('Cache-Control', 'no-store');
    }

    public function UnlockCacheLock(Request $request, RedisQueueLockMonitor $monitor)
    {
        $data = $request->validate(['token' => 'required|string|max:8192']);
        try {
            return $monitor->release($data['token'])
                ? response()->json(['message' => 'Redis 快取鎖已解除。'])
                : response()->json(['message' => '鎖已逾時、解除、更新或被重新取得，請重新整理。'], 409);
        } catch (\Throwable $error) {
            report($error);
            return response()->json(['message' => '無法連線 Redis 或解除鎖，請檢查 Redis 連線與權限。'], 503);
        }
    }

    public function UnlockDatabaseLock(Request $request, DatabaseQueueLockMonitor $monitor)
    {
        $data = $request->validate(['token' => 'required|string|max:8192']);
        try {
            return $monitor->release($data['token'])
                ? response()->json(['message' => '資料庫快取鎖已解除。'])
                : response()->json(['message' => '鎖已逾時、解除、更新或被重新取得，請重新整理。'], 409);
        } catch (\Throwable $error) {
            report($error);
            return response()->json(['message' => '無法讀取或解除資料庫快取鎖。'], 503);
        }
    }

    public function MonitorData(Request $request)
    {
        $filters = $request->validate(['name' => 'nullable|string|max:200', 'queue' => 'nullable|string|max:200', 'page' => 'nullable|integer|min:1|max:100000']);
        $page = (int) ($filters['page'] ?? 1);
        $nameFilter = trim($filters['name'] ?? '');
        $queueFilter = trim($filters['queue'] ?? '');
        $connection = config('queue.default');
        $queueConfig = is_string($connection) && $connection !== '' ? config('queue.connections.'.$connection) : null;
        $driver = is_array($queueConfig) ? ($queueConfig['driver'] ?? null) : null;
        $counts = ['waiting' => null, 'delayed' => null, 'reserved' => null, 'failed' => null];
        $items = [];
        $messages = [];
        $now = time();
        $timezone = config('app.timezone', 'UTC');

        if (!$connection || !$driver) {
            $messages[] = '佇列連線尚未設定，無法查詢等待中的工作。';
        } elseif ($driver !== 'database') {
            $messages[] = '目前佇列驅動為 '.$driver.'，此頁尚不支援查詢該驅動的等待中工作。';
        } else {
            try {
                $db = DB::connection($queueConfig['connection'] ?? null);
                $table = $queueConfig['table'] ?? 'jobs';
                $query = $db->table($table);
                $this->filterQueue($query, $queueFilter);
                if ($nameFilter === '') {
                    $counts['waiting'] = (clone $query)->whereNull('reserved_at')->where('available_at', '<=', $now)->count();
                    $counts['delayed'] = (clone $query)->whereNull('reserved_at')->where('available_at', '>', $now)->count();
                    $counts['reserved'] = (clone $query)->whereNotNull('reserved_at')->count();
                } else {
                    $counts['waiting'] = $counts['delayed'] = $counts['reserved'] = 0;
                }
                $retryAfter = max(1, (int) ($queueConfig['retry_after'] ?? 90));
                $jobsQuery = (clone $query)->orderByDesc('id')->select(['id', 'queue', 'payload', 'attempts', 'reserved_at', 'available_at', 'created_at']);
                $jobs = $jobsQuery->cursor();
                foreach ($jobs as $job) {
                    $jobName = $this->jobName($job->payload);
                    if ($nameFilter !== '' && mb_stripos($jobName, $nameFilter) === false) continue;
                    $jobRetryAfter = in_array($job->queue, ['reservation-demo', 'reservation-db-demo'], true) ? (int) config('queue.connections.database_reservation_demo.retry_after', 720) : $retryAfter;
                    $status = $job->reserved_at !== null ? ((int) $job->reserved_at <= $now - $jobRetryAfter ? '保留逾時，可重試' : '已保留') : ((int) $job->available_at > $now ? '延遲' : '等待中');
                    if ($nameFilter !== '') $counts[$job->reserved_at !== null ? 'reserved' : ((int) $job->available_at > $now ? 'delayed' : 'waiting')]++;
                    $items[] = ['id' => (string) $job->id, 'name' => $jobName, 'queue' => $job->queue, 'status' => $status, 'attempts' => (int) $job->attempts, 'time' => Carbon::createFromTimestamp((int) $job->created_at, $timezone)->format('Y-m-d H:i:s'), 'sort_time' => (int) $job->created_at, 'payload' => $job->payload];
                }
            } catch (\Throwable $error) {
                report($error);
                $counts['waiting'] = $counts['delayed'] = $counts['reserved'] = null;
                $items = [];
                $messages[] = '無法讀取佇列資料，請檢查資料庫連線與工作資料表。';
            }
        }

        $failedDriver = config('queue.failed.driver');
        if (!in_array($failedDriver, ['database', 'database-uuids'], true)) {
            $messages[] = '目前的失敗工作儲存方式不支援此監視器。';
        } else {
            try {
                $db = DB::connection(config('queue.failed.database'));
                $query = $db->table(config('queue.failed.table', 'failed_jobs'));
                $this->filterQueue($query, $queueFilter);
                $counts['failed'] = $nameFilter === '' ? (clone $query)->count() : 0;
                $failedQuery = (clone $query)->orderByDesc('id')->select(['id', 'queue', 'payload', 'failed_at']);
                $failedJobs = $failedQuery->cursor();
                foreach ($failedJobs as $job) {
                    $jobName = $this->jobName($job->payload);
                    if ($nameFilter !== '' && mb_stripos($jobName, $nameFilter) === false) continue;
                    if ($nameFilter !== '') $counts['failed']++;
                    $date = Carbon::parse($job->failed_at, $timezone);
                    $items[] = ['id' => (string) $job->id, 'name' => $jobName, 'queue' => $job->queue, 'status' => '失敗', 'attempts' => null, 'time' => $date->format('Y-m-d H:i:s'), 'sort_time' => $date->getTimestamp(), 'payload' => $job->payload];
                }
            } catch (\Throwable $error) {
                report($error);
                $counts['failed'] = null;
                $messages[] = '無法讀取失敗工作，請檢查資料庫連線與失敗工作資料表。';
            }
        }

        usort($items, fn ($a, $b) => ($b['sort_time'] <=> $a['sort_time']) ?: strcmp($a['status'] === '失敗' ? 'failed' : 'job', $b['status'] === '失敗' ? 'failed' : 'job') ?: ((int) $b['id'] <=> (int) $a['id']));
        $total = count($items);
        $lastPage = max(1, (int) ceil($total / self::RECENT_LIMIT));
        $page = min($page, $lastPage);
        $items = array_slice($items, ($page - 1) * self::RECENT_LIMIT, self::RECENT_LIMIT);
        foreach ($items as &$item) {
            $item += $this->lockDetails($item['payload']);
            unset($item['sort_time'], $item['payload']);
        }
        unset($item);
        return response()->json(['connection' => $connection ?: null, 'driver' => $driver, 'timezone' => $timezone, 'counts' => $counts, 'items' => $items, 'messages' => $messages, 'pagination' => ['page' => $page, 'last_page' => $lastPage, 'total' => $total, 'per_page' => self::RECENT_LIMIT]])->header('Cache-Control', 'no-store');
    }
}
