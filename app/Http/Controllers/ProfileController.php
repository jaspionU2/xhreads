<?php

namespace App\Http\Controllers;

use App\Http\Services\PostFeedService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request, PostFeedService $postFeedService) : View|RedirectResponse
    {
        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $user->loadCount(['posts', 'postComments', 'likedPosts']);

            $posts = $postFeedService->getFeed(
                filters: $request->query('q'),
                userId: Auth::id(),
                openPostId: session('comment_open_post'),
                openParentKey: session('comment_open_parent'),
                onlyAuthor: true
            );

            return view('pages.perfil', compact('user', 'posts'));
        }
        return redirect('login.post');
    }

    public function edit(): View|RedirectResponse
    {
        if (Auth::check()) {
            return view('pages.perfil-editar');
        }
        return redirect('login.post');
    }
}
