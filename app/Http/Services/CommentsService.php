<?php

namespace App\Http\Services;

use App\Models\Post;
use App\Models\Comments;

class CommentsService
{
    public function __construct() {}

    public function loadComments(array|string|null $q, Post $post, int $userId, int $paginate = 10)
    {
        $paginator = $post->comments()
            ->whereNull('parent_id')
            ->orderBy('created_at')
            ->orderBy('id')
            ->paginate($paginate)
            ->appends($q);

        $paginator->getCollection()->load(Comments::threadLoads($userId));

        return $paginator;
    }

    public function store(array $data, Post $post, int $userId)
    {
        return $post->comments()->create([
            'comment' => $data['comment'],
            'parent_id' => $data['parent_id'] ?? null,
            'user_id' => $userId,
        ]);
    }
}