<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class SendSlotAllocator
{
    private const LUA = <<<'LUA'
local now = tonumber(ARGV[1])
local interval = tonumber(ARGV[2])
local nxt = tonumber(redis.call('GET', KEYS[1]) or '0')
if nxt < now then nxt = now end
redis.call('SET', KEYS[1], nxt + interval, 'PX', 7200000)
return tostring(nxt)
LUA;

    /**
     * Returns the delay in seconds until this account's next free slot.
     */
    public function allocate(string $bucket, string $igUserId, int $perHour): int
    {
        $intervalMs = (int) ceil(3_600_000 / max(1, $perHour));
        $nowMs = (int) (microtime(true) * 1000);

        try {
            $slotMs = (int) Redis::connection('default')->eval(self::LUA, 1, "ig:slot:{$bucket}:{$igUserId}", $nowMs, $intervalMs);

            return max(0, (int) ceil(($slotMs - $nowMs) / 1000));
        } catch (\Throwable) {
            // Fallback for environments where Redis connection is not configured or in unit testing
            $key = "ig:slot:{$bucket}:{$igUserId}";
            $current = (int) Cache::get($key, 0);
            $nxt = max($nowMs, $current);
            Cache::put($key, $nxt + $intervalMs, now()->addHours(2));

            return max(0, (int) ceil(($nxt - $nowMs) / 1000));
        }
    }

    /**
     * After Meta returns a rate-limit error, push the whole account back.
     */
    public function pushBack(string $bucket, string $igUserId, int $seconds): void
    {
        $key = "ig:slot:{$bucket}:{$igUserId}";
        $until = (int) (microtime(true) * 1000) + ($seconds * 1000);

        try {
            $current = (int) Redis::connection('default')->get($key);
            if ($until > $current) {
                Redis::connection('default')->set($key, $until, 'PX', 7200000);
            }
        } catch (\Throwable) {
            $current = (int) Cache::get($key, 0);
            if ($until > $current) {
                Cache::put($key, $until, now()->addHours(2));
            }
        }
    }
}
