<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Http\Services\PostFeedService;
use App\Http\Services\ProfileService;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request, PostFeedService $postFeedService): View|RedirectResponse
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            $user->loadCount(['posts', 'postComments', 'likedPosts']);

            $posts = $postFeedService->getFeed(
                filters: $request->query('q'),
                userId: Auth::id(),
                openPostId: session('comment_open_post'),
                openParentKey: session('comment_open_parent'),
                onlyAuthor: true
            );

            $profileImageUrl = $user->path_image
                ? Storage::url($user->path_image)
                : null;

            return view('pages.perfil', compact('user', 'posts', 'profileImageUrl'));
        }

        return redirect('login.post');
    }

    public function edit(): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            $profileImageUrl = $user->path_image
                ? Storage::url($user->path_image)
                : null;

            return view('pages.perfil-editar', compact('user', 'profileImageUrl'));
        }

        return redirect('login.post');
    }

    public function update(UpdateProfileRequest $request, ProfileService $profileService): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'bio', 'password']);
        $user = Auth::user();

        // dd($data);

        if (! $user) {
            return redirect()->route('login');
        }

        $emailChanged = $data['email'] !== $user->email;

        $updated = $profileService->update(
            $user,
            $data,
            $request->file('profile_picture')
        );

        if (! $updated) {
            return back()
                ->withInput()
                ->withErrors(['profile' => 'Não foi possível atualizar o perfil. Tente novamente.']);
        }

        if ($emailChanged) {
            return redirect()
                ->route('verification.notice')
                ->with('status', 'E-mail atualizado. Verifique sua caixa de entrada para confirmar o novo endereço.');
        }

        return back()->with('status', 'Perfil atualizado com sucesso!');
    }
}
