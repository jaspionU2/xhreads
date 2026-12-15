<?php

namespace Tests\Feature;

use App\Http\Services\LikeService;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

class LikeServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_cached_likes_avoid_a_database_read_and_stay_in_sync_when_toggled(): void
    {
        $author = User::factory()->create();
        $likers = User::factory()->count(2)->create();
        $post = Post::factory()->for($author)->create(['likes' => 2]);
        $post->likedByUsers()->attach($likers->modelKeys());
        $cacheKey = "post:{$post->id}:likes";
        $likeService = new LikeService;

        Redis::del($cacheKey);

        try {
            $this->assertSame(2, $likeService->totalLikes($post, 'post', $post->id));

            $queryCount = 0;
            DB::listen(static function (QueryExecuted $query) use (&$queryCount): void {
                $queryCount++;
            });

            $this->assertSame(2, $likeService->totalLikes($post, 'post', $post->id));
            $this->assertSame(0, $queryCount);

            $liked = $likeService->toggleLike($post, $likers->first()->id, 'post', $post->id);

            $this->assertFalse($liked);
            $this->assertDatabaseMissing('post_likes', [
                'post_id' => $post->id,
                'user_id' => $likers->first()->id,
            ]);
            $this->assertSame(1, $post->fresh()->likes);

            $queriesBeforeCachedRead = $queryCount;
            $this->assertSame(1, $likeService->totalLikes($post, 'post', $post->id));
            $this->assertSame($queriesBeforeCachedRead, $queryCount);
        } finally {
            Redis::del($cacheKey);
        }
    }

    public function test_empty_like_sets_are_cached_without_repeating_the_database_read(): void
    {
        $author = User::factory()->create();
        $post = Post::factory()->for($author)->create(['likes' => 0]);
        $cacheKey = "post:{$post->id}:likes";
        $initializedKey = "{$cacheKey}:initialized";
        $likeService = new LikeService;

        Redis::del($cacheKey, $initializedKey);

        try {
            $this->assertSame(0, $likeService->totalLikes($post, 'post', $post->id));

            $queryCount = 0;
            DB::listen(static function (QueryExecuted $query) use (&$queryCount): void {
                $queryCount++;
            });

            $this->assertSame(0, $likeService->totalLikes($post, 'post', $post->id));
            $this->assertSame(0, $queryCount);
        } finally {
            Redis::del($cacheKey, $initializedKey);
        }
    }
}
