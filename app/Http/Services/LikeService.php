<?php

namespace App\Http\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Redis;

class LikeService
{
    public function __construct() {}

    public function toggleLike(int $userId, string $resource, int $key) 
    {
        $key = $this->getKey($resource, $key);

        if (Redis::sismember($key, $userId)) {
            Redis::srem($key, $userId);
            return false;
        }

        Redis::sAdd($key, $userId);

        return true;
    }

    public function totalLikes(Model $model, string $resource, int $key)
    {
        $key = $this->getKey($resource, $key);

        $value = Redis::scard($key);
        if ($value !== null || $value !== false) return $value;

        return $model->likedByUsers()->count();
    }
    
    public function hasUserLiked(int $userId, string $resource, int $key)
    {
        return (bool) Redis::sismember($this->getKey($resource, $key), $userId);
    }

    private function getKey(string $resource, int $key): string
    {
        return match ($resource) {
            'comment' => "comment:{$key}:likes",
            'post'    => "post:{$key}:likes",
            default   => throw new \InvalidArgumentException("Recurso inválido: {$resource}"),
        };
    }
}