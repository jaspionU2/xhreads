<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentsRequest;
use App\Http\Services\CommentsService;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentsController extends Controller
{
    public function index(Request $request, Post $post, CommentsService $commentsService)
    {
        abort_unless($post->status === 'publicado', 404);

        $paginator = $commentsService->loadComments($request->query(), $post, Auth::id());

        if ($request->wantsJson()) {
            $html = view('forum.partials.comment-list', [
                'comments' => $paginator->items(),
                'post' => $post,
            ])->render();

            return response()->json([
                'html' => $html,
                'has_more' => $paginator->hasMorePages(),
                'next_page' => $paginator->hasMorePages() ? $paginator->currentPage() + 1 : null,
                'total' => $paginator->total(),
            ]);
        }

        $qs = $request->getQueryString();

        return redirect('/'.($qs ? '?'.$qs : '').'#post-'.$post->id);
    }

    public function store(CommentsRequest $request, Post $post, CommentsService $commentsService)
    {
        $data = $request->validated();

        $userId = Auth::id();

        if (!$userId) {
            return back()
                ->withInput()
                ->withErrors(['comment' => 'Não salvou. Tentar de novo.'])
                ->with('comment_open_post', $post->id)
                ->with('comment_open_parent', $request->input('parent_id') ?? 'top');
        }

        $post = $commentsService->store([
                'comment' => $data['comment'],
                'parent_id' => $data['parent_id'] ?? null,
                'user_id' => $userId,
            ], $post, $userId);

        if (!$post->wasRecentlyCreated) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'O comentario não foi criado, falha na requisição.']);
        }

        return back()->with('comment_created', 'Comentário publicado com sucesso!');
    }
}
