<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Http\Services\PostFeedService;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, PostFeedService $postFeedService)
    {
        $q = $request->query('q');

        $posts = $postFeedService->getFeed(
            filters: $q,
            userId: Auth::id(),
            openPostId: session('comment_open_post'),
            openParentKey: session('comment_open_parent')
        );

        if ($request->ajax()) {
            return response()->json([
                'html' => view('forum.partials.post-list', compact('posts', 'q'))->render(),
                'total' => $posts->total(),
                'q' => $q,
            ]);
        }

        return view('forum.home', compact('posts', 'q'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request, PostFeedService $postFeedService)
    {
        $userId = Auth::id();

        if (! $userId) {
            return back()
                ->withInput()
                ->withErrors(['title' => 'Não foi possível publicar: nenhum autor disponível.']);
        }

        $post = $postFeedService->storePost([
            'title' => $request->title,
            'body' => $request->body,
            'user_id' => $userId,
        ], $request->file('image'));

        if (! $post->wasRecentlyCreated) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'O post não foi criado, falha na requisição.']);
        }

        return redirect('/')->with('post_created', 'Post publicado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, PostFeedService $postFeedService, string $id)
    {
        $wasUpdated = $postFeedService->updatePost($request->validated(), $id, Auth::id() ?? null, $request->file('image'));

        if ($wasUpdated === null) {
            return back()
                ->withErrors(['title' => 'Não foi possível atualizar: post não encontrado.']);
        } elseif (! $wasUpdated) {
            return back()
                ->withErrors(['title' => 'Não foi possível atualizar: requisição mal formada.']);
        }

        return redirect('/')->with('post_updated', 'Post atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PostFeedService $postFeedService, string $id)
    {
        $wasDeletede = $postFeedService->deletePost($id, Auth::id() ?? null);

        if (! $wasDeletede) {
            return back()
                ->withErrors(['title' => 'Não foi possível remover: post não encontrado.']);
        }

        return redirect('/')->with('deleted', 'Post removido com sucesso!');
    }

    /**
     * Show the forum thread for a post.
     */
    public function thread(Post $post): View
    {
        $user = Auth::user();
        $profileImageUrl = $user?->path_image
            ? Storage::url($user->path_image)
            : null;

        return view('forum.thread', compact('post', 'profileImageUrl'));
    }
}
