<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Redis;

class CacheHelper
{
    public const DEFAULT_TTL = 3600;

    public static function getOrSet(string $key, callable $callback, int $ttl = self::DEFAULT_TTL)
    {
        $cached = Redis::get($key);

        if ($cached !== null) {
            return json_decode($cached, true);
        }

        $data = $callback();

        if ($data !== null) {
            Redis::setex($key, $ttl, json_encode($data));
        }

        return $data;
    }

    public static function setRemember(string $key, callable $callback, int $ttl = self::DEFAULT_TTL)
    {
        $initializedKey = "{$key}:initialized";

        if (Redis::exists($key)) {
            return Redis::sMembers($key);
        }

        if (Redis::exists($initializedKey)) {
            return [];
        }

        $data = $callback();

        if (is_array($data)) {
            Redis::transaction(function ($redis) use ($key, $initializedKey, $data, $ttl) {
                if ($data !== []) {
                    $redis->sAdd($key, ...$data);
                    $redis->expire($key, $ttl);
                }

                $redis->setex($initializedKey, $ttl, '0');
            });
        }

        return $data;
    }
}
