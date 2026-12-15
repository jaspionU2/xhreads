<?php

namespace App\Http\Controllers;

use App\Http\Services\LikeService;
use App\Models\Comments;
use Illuminate\Support\Facades\Auth;

class CommentLikesController extends Controller
{
    public function store(Comments $comment, LikeService $likeService)
    {
        $userId = Auth::id();

        if (! $userId || ! $comment) {
            return back()
                ->withInput()
                ->withErrors(['like' => 'Não salvou. Tentar de novo.']);
        }

        $liked = $likeService->toggleLike($comment, $userId, 'comment', $comment->id);

        return back()->with('comment_liked', $liked ? 'Comentário curtido!' : 'Curtida removida.');
    }
}
