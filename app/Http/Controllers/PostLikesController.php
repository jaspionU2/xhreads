<?php

namespace App\Http\Controllers;

use App\Http\Services\LikeService;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class PostLikesController extends Controller
{
    public function store(Post $post, LikeService $likeService)
    {
        $userId = Auth::id();

        if (!$userId) {
            return back()
                ->withInput()
                ->withErrors(['like' => 'Não salvou. Tentar de novo.']);
        }
        
        $likeService->toggleLike($userId, 'post', $post->id);
        $likeService->totalLikes($post, 'post', $post->id);

        $result = $post->likedByUsers()->toggle($userId);

        $post->likes = $post->likedByUsers()->count();
        $post->save();

        $liked = count($result['attached'] ?? []) > 0;

        return back()->with('post_liked', $liked ? 'Post curtido!' : 'Curtida removida.');
    }
}
