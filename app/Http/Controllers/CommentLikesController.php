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

        if (!$userId || !$comment) {
            return back()
                ->withInput()
                ->withErrors(['like' => 'Não salvou. Tentar de novo.']);
        }

        $likeService->toggleLike($userId, 'comment', $comment->id);
        $likeService->totalLikes($comment, 'comment', $comment->id);

        $result = $comment->likedByUsers()->toggle($userId);

        $comment->likes = $comment->likedByUsers()->count();
        $comment->save();

        $liked = count($result['attached'] ?? []) > 0;

        return back()->with('comment_liked', $liked ? 'Comentário curtido!' : 'Curtida removida.');
    }
}
