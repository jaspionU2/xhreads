<?php

namespace App\Http\Services;

use App\Models\Comments;
use App\Models\Post;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class PostFeedService
{
    public function __construct() {}

    public function getFeed(
        ?string $filters = null,
        ?int $userId = null,
        int $perPage = 15,
        ?int $openPostId = null,
        ?string $openParentKey = null,
        bool $onlyAuthor = false
    ): LengthAwarePaginator {
        $posts = $this->queryPosts($filters, $userId, $onlyAuthor)->paginate($perPage)->withQueryString();
        $postIds = $posts->getCollection()->pluck('id')->all();

        if (empty($postIds)) {
            return $posts;
        }

        $threads = $this->loadTopThreads($postIds, $userId);
        $topTotals = $this->countTopComments($postIds);

        // 1. Associa as threads e totais aos posts
        $this->hydratePosts($posts, $threads, $topTotals);

        // 2. Garante a exibição do comentário aberto por validação (se houver)
        $this->ensureOpenCommentThread($posts, $userId, $openPostId, $openParentKey);

        return $posts;
    }

    public function storePost(array $data, ?UploadedFile $image = null): Post
    {
        return Post::query()->create($this->setData($data, $image));
    }

    public function updatePost(array $data, int $postId, int $authorId, ?UploadedFile $image = null)
    {
        $post = Post::query()->where('user_id', $authorId)->find($postId);
        if (!$post) return $post;

        $data = $this->setData($data, $image);

        return $post->update($data);
    }

    public function deletePost(int $postId, int $authorId)
    {
        return Post::query()->where('user_id', $authorId)->find($postId)->delete();
    }

    private function setData(array $data, ?UploadedFile $image = null)
    {
        $data['slug'] = Post::generateUniqueSlug($data['title']);
        $data['excerpt'] = $data['excerpt'] ?? Post::generateExcerpt($data['body']);
        $data['status'] = $data['status'] ?? 'publicado';

        if ($image && $image->isValid()) {
            $data['image_binary'] = file_get_contents($image->getRealPath());
        }

        return $data;
    }

    private function hydratePosts(LengthAwarePaginator $posts, mixed $threads, array $topTotals): void
    {
        foreach ($posts as $post) {
            $post->setRelation('comments', $threads->get($post->id, collect())->values());
            $post->setAttribute('top_level_total', $topTotals[$post->id] ?? 0);
        }
    }

    private function ensureOpenCommentThread(
        LengthAwarePaginator $posts,
        ?int $userId,
        ?int $openPostId,
        ?string $openParentKey
    ): void {
        if (!$openPostId || !$openParentKey || $openParentKey === 'top') {
            return;
        }

        $parent = Comments::query()->find($openParentKey);
        if (!$parent || (int) $parent->post_id !== (int) $openPostId) {
            return;
        }

        // Sobe a árvore até encontrar o comentário raiz (top-level)
        $top = $parent;
        $guard = 0;
        while ($top->parent_id && $guard < 10) {
            $next = Comments::query()->find($top->parent_id);
            if (!$next) {
                break;
            }
            $top = $next;
            $guard++;
        }

        // Se o comentário raiz não estiver no feed atual do post, injeta-o
        foreach ($posts as $post) {
            if (
                (int) $post->id === (int) $openPostId
                && !$post->comments->contains('id', $top->id)
            ) {
                $top->load(Comments::threadLoads($userId));

                $post->setRelation(
                    'comments',
                    $post->comments
                        ->push($top)
                        ->sortBy([['created_at', 'asc'], ['id', 'asc']])
                        ->values()
                );
            }
        }
    }

    public function queryPosts(?string $filters = null, ?int $authorId = null, bool $onlyAuthor = false) 
    {
        $likedConstraint = fn($query) => $query->where('users.id', $authorId);

        return Post::query()
            ->where('status', 'publicado')
            ->when($onlyAuthor, fn($static) => $static->where('user_id', $authorId))
            ->with('user')
            ->withCount('comments')
            ->withExists(['likedByUsers as liked' => $likedConstraint])
            ->when(!empty($filters ?? null), function ($query) use ($filters) {
                $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $filters);
                $like = "%{$escaped}%";
                $query->where(function ($w) use ($like) {
                    $w->whereRaw("title LIKE ? ESCAPE '!'", [$like])
                        ->orWhereRaw("excerpt LIKE ? ESCAPE '!'", [$like])
                        ->orWhereRaw("body LIKE ? ESCAPE '!'", [$like]);
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    private function loadTopThreads(array $postIds, ?int $userId)
    {
        $ranked = DB::table('comments')
            ->select('id')
            ->selectRaw('ROW_NUMBER() OVER (PARTITION BY post_id ORDER BY created_at ASC, id ASC) AS rn')
            ->whereIn('post_id', $postIds)
            ->whereNull('parent_id');

        $topIds = DB::query()->fromSub($ranked, 'ranked')
            ->where('rn', '<=', 15)
            ->pluck('id')
            ->all();

        return Comments::query()
            ->whereIn('id', $topIds)
            ->with(Comments::threadLoads($userId))
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->groupBy('post_id');
    }

    private function countTopComments(array $postIds): array
    {
        return Comments::query()
            ->whereIn('post_id', $postIds)
            ->whereNull('parent_id')
            ->groupBy('post_id')
            ->selectRaw('post_id, COUNT(*) as aggregate')
            ->pluck('aggregate', 'post_id')
            ->all();
    }
}


