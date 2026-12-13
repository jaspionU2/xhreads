<?php

namespace App\Helpers;

use Closure;
use Illuminate\Support\Facades\Redis;

class CacheHelper
{
    public static function getOrSet(string $key, Closure $callback, int $ttl = 3600)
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
}