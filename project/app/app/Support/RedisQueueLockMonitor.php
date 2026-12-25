<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Redis\RedisManager;
use Illuminate\Support\Facades\Crypt;
use Predis\ClientInterface;

class RedisQueueLockMonitor
{
    private const SNAPSHOT = <<<'LUA'
local kind = redis.call('TYPE', KEYS[1])
if type(kind) == 'table' then kind = kind.ok end
if kind ~= 'string' then return {false, -2} end
local owner = redis.call('GET', KEYS[1])
local ttl = redis.call('PTTL', KEYS[1])
if not owner or ttl == -2 then return {false, -2} end
local now = redis.call('TIME')
return {owner, ttl, now[1], now[2]}
LUA;

    private const RELEASE = <<<'LUA'
local owner = redis.call('GET', KEYS[1])
if not owner or owner ~= ARGV[1] then return 0 end
local ttl = redis.call('PTTL', KEYS[1])
if ARGV[2] == '-1' then
    if ttl ~= -1 then return 0 end
else
    if ttl < 0 then return 0 end
    local now = redis.call('TIME')
    local expires = tonumber(now[1]) * 1000 + math.floor(tonumber(now[2]) / 1000) + ttl
    if math.abs(expires - tonumber(ARGV[2])) > 10 then return 0 end
end
return redis.call('DEL', KEYS[1])
LUA;

    private function context(): array
    {
        $settings = config('cache.stores.redis', []);
        if (($settings['driver'] ?? null) !== 'redis') throw new \RuntimeException('Redis 快取儲存區尚未設定。');
        $connectionName = $settings['lock_connection'] ?? $settings['connection'] ?? 'default';
        $redisConfig = config('database.redis', []);
        if (!isset($redisConfig[$connectionName])) throw new \RuntimeException('尚未設定 Redis 鎖連線，或使用了不支援的叢集。');
        $manager = new RedisManager(app(), 'predis', $redisConfig);
        $client = $manager->connection($connectionName)->client();
        if (!$client instanceof ClientInterface) throw new \RuntimeException('不支援目前的 Redis 用戶端。');
        $connectionConfig = $redisConfig[$connectionName];
        $redisPrefix = $connectionConfig['prefix'] ?? ($connectionConfig['options']['prefix'] ?? $redisConfig['options']['prefix'] ?? '');
        $cachePrefix = $settings['prefix'] ?? config('cache.prefix', '');
        $fingerprint = hash('sha256', json_encode([$connectionName, $connectionConfig, $redisPrefix, $cachePrefix], JSON_THROW_ON_ERROR));
        return ['client' => $client, 'connection' => $connectionName, 'prefix' => (string) $redisPrefix.(string) $cachePrefix, 'fingerprint' => $fingerprint];
    }

    private function raw(ClientInterface $client, array $arguments): mixed
    {
        return $client->executeRaw(array_map('strval', $arguments));
    }

    public function tokenFor(string $name): ?string
    {
        $allowed = false;
        foreach (config('queue_lock_monitor.prefixes', []) as $prefix) {
            if (is_string($prefix) && $prefix !== '' && str_starts_with($name, $prefix)) { $allowed = true; break; }
        }
        if (!$allowed) return null;
        $context = $this->context();
        $key = $context['prefix'].$name;
        $snapshot = $this->raw($context['client'], ['EVAL', self::SNAPSHOT, 1, $key]);
        if (!is_array($snapshot) || count($snapshot) < 4 || !is_string($snapshot[0]) || (int) $snapshot[1] < -1) return null;
        $ttl = (int) $snapshot[1];
        $expires = $ttl === -1 ? null : (int) $snapshot[2] * 1000 + intdiv((int) $snapshot[3], 1000) + $ttl;
        return Crypt::encryptString(json_encode(['connection' => $context['connection'], 'fingerprint' => $context['fingerprint'], 'key' => $key, 'owner' => $snapshot[0], 'expires_ms' => $expires], JSON_THROW_ON_ERROR));
    }

    public function list(string $name, string $filter): array
    {
        $context = $this->context();
        $client = $context['client'];
        $clock = $this->raw($client, ['TIME']);
        $nowMs = (int) $clock[0] * 1000 + intdiv((int) $clock[1], 1000);
        $items = [];
        $seen = [];
        $truncated = false;
        if ($filter !== 'unlocked') {
            foreach (config('queue_lock_monitor.prefixes', []) as $prefix) {
                if (!is_string($prefix) || $prefix === '') continue;
                $fullPrefix = $context['prefix'].$prefix;
                $pattern = str_replace(['\\', '*', '?', '[', ']'], ['\\\\', '\\*', '\\?', '\\[', '\\]'], $fullPrefix).'*';
                $cursor = '0';
                $pages = 0;
                do {
                    [$cursor, $keys] = $this->raw($client, ['SCAN', $cursor, 'MATCH', $pattern, 'COUNT', 200]);
                    foreach ($keys as $key) {
                        if (!is_string($key) || !str_starts_with($key, $fullPrefix) || isset($seen[$key])) continue;
                        $seen[$key] = true;
                        $logicalName = substr($key, strlen($context['prefix']));
                        if ($name !== '' && mb_stripos($logicalName, $name) === false) continue;
                        $snapshot = $this->raw($client, ['EVAL', self::SNAPSHOT, 1, $key]);
                        if (!is_array($snapshot) || count($snapshot) < 4 || !is_string($snapshot[0])) continue;
                        $ttl = (int) $snapshot[1];
                        if ($ttl < -1) continue;
                        $serverMs = (int) $snapshot[2] * 1000 + intdiv((int) $snapshot[3], 1000);
                        $expiresMs = $ttl === -1 ? null : $serverMs + $ttl;
                        $token = Crypt::encryptString(json_encode(['connection' => $context['connection'], 'fingerprint' => $context['fingerprint'], 'key' => $key, 'owner' => $snapshot[0], 'expires_ms' => $expiresMs], JSON_THROW_ON_ERROR));
                        $items[] = ['name' => $logicalName, 'locked' => true, 'expires_unix_ms' => $expiresMs, 'expires_at' => $expiresMs === null ? null : Carbon::createFromTimestampMs($expiresMs, config('app.timezone', 'UTC'))->format('Y-m-d H:i:s'), 'token' => $token];
                        if (count($items) >= 30) { $truncated = true; break 3; }
                    }
                    $pages++;
                    if ($pages >= 100 && (string) $cursor !== '0') { $truncated = true; break; }
                } while ((string) $cursor !== '0');
            }
        }
        return ['connection' => $context['connection'], 'server_time_ms' => $nowMs, 'timezone' => config('app.timezone', 'UTC'), 'items' => $items, 'truncated' => $truncated];
    }

    public function release(string $token): bool
    {
        try { $snapshot = json_decode(Crypt::decryptString($token), true, 512, JSON_THROW_ON_ERROR); }
        catch (\Throwable $error) { return false; }
        if (!is_array($snapshot) || !isset($snapshot['connection'], $snapshot['fingerprint'], $snapshot['key'], $snapshot['owner']) || !array_key_exists('expires_ms', $snapshot) || !is_string($snapshot['key']) || !is_string($snapshot['owner']) || (!is_int($snapshot['expires_ms']) && $snapshot['expires_ms'] !== null)) return false;
        $context = $this->context();
        if ($snapshot['connection'] !== $context['connection'] || $snapshot['fingerprint'] !== $context['fingerprint']) return false;
        $validPrefix = false;
        foreach (config('queue_lock_monitor.prefixes', []) as $prefix) {
            if (is_string($prefix) && $prefix !== '' && str_starts_with($snapshot['key'], $context['prefix'].$prefix)) { $validPrefix = true; break; }
        }
        if (!$validPrefix) return false;
        return (int) $this->raw($context['client'], ['EVAL', self::RELEASE, 1, $snapshot['key'], $snapshot['owner'], $snapshot['expires_ms'] ?? -1]) === 1;
    }
}
