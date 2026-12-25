<?php

namespace App\Support;

use App\Jobs\DatabaseReservationDemo;
use Illuminate\Cache\DatabaseStore;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class DatabaseQueueLockMonitor
{
    private function context(): array
    {
        $settings = config('cache.stores.database', []);
        $store = Cache::store('database')->getStore();
        if (!$store instanceof DatabaseStore) throw new \RuntimeException('資料庫快取儲存區未設定。');
        $connection = $settings['lock_connection'] ?? $settings['connection'] ?? config('database.default');
        $table = $settings['lock_table'] ?? 'cache_locks';
        $key = $store->getPrefix().DatabaseReservationDemo::overlapLockName();
        return [$connection, $table, $key];
    }

    public function snapshot(): array
    {
        [$connection, $table, $key] = $this->context();
        $row = DB::connection($connection)->table($table)->where('key', $key)->where('expiration', '>', time())->first();
        if (!$row) return ['locked' => false, 'lock_token' => null];
        return ['locked' => true, 'expires_unix_ms' => (int) $row->expiration * 1000, 'lock_token' => Crypt::encryptString(json_encode(['connection' => $connection, 'table' => $table, 'key' => $key, 'owner' => $row->owner, 'expiration' => (int) $row->expiration], JSON_THROW_ON_ERROR))];
    }

    public function release(string $token): bool
    {
        try { $snapshot = json_decode(Crypt::decryptString($token), true, 512, JSON_THROW_ON_ERROR); }
        catch (\Throwable $error) { return false; }
        [$connection, $table, $key] = $this->context();
        if (!is_array($snapshot) || ($snapshot['connection'] ?? null) !== $connection || ($snapshot['table'] ?? null) !== $table || ($snapshot['key'] ?? null) !== $key || !is_string($snapshot['owner'] ?? null) || !is_int($snapshot['expiration'] ?? null)) return false;
        return DB::connection($connection)->table($table)->where('key', $key)->where('owner', $snapshot['owner'])->where('expiration', $snapshot['expiration'])->where('expiration', '>', time())->delete() === 1;
    }
}
