<?php

namespace App\Http\Services;

use App\Helpers\CacheHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Redis;

class LikeService
{
    public function toggleLike(Model $model, int $userId, string $resource, int $key): bool
    {
        $cacheKey = $this->getKey($resource, $key);

        $result = $model->likedByUsers()->toggle($userId);
        $liked = ! empty($result['attached']);

        if ($liked) {
            Redis::transaction(function ($redis) use ($cacheKey, $userId) {
                $redis->sAdd($cacheKey, $userId);
                $redis->expire($cacheKey, CacheHelper::DEFAULT_TTL);
            });
        } else {
            Redis::sRem($cacheKey, $userId);
        }

        $model->likes = $model->likedByUsers()->count();
        $model->save();

        return $liked;
    }

    public function totalLikes(Model $model, string $resource, int $key): int
    {
        $cacheKey = $this->getKey($resource, $key);

        $likerIds = CacheHelper::setRemember(
            $cacheKey,
            fn (): array => $model->likedByUsers()->pluck('users.id')->all()
        );

        return count($likerIds);
    }

    public function hasUserLiked(int $userId, string $resource, int $key): bool
    {
        return (bool) Redis::sismember($this->getKey($resource, $key), $userId);
    }

    private function getKey(string $resource, int $key): string
    {
        return match ($resource) {
            'comment' => "comment:{$key}:likes",
            'post' => "post:{$key}:likes",
            default => throw new \InvalidArgumentException("Recurso inválido: {$resource}"),
        };
    }
}
