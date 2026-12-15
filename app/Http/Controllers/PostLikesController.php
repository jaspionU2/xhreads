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

        if (! $userId) {
            return back()
                ->withInput()
                ->withErrors(['like' => 'Não salvou. Tentar de novo.']);
        }

        $liked = $likeService->toggleLike($post, $userId, 'post', $post->id);

        return back()->with('post_liked', $liked ? 'Post curtido!' : 'Curtida removida.');
    }
}
