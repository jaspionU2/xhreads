@extends('layouts.forum')

@section('title', 'Perfil')

@section('content')
    <a href="/" class="text-[14px] text-[#1D4ED8] hover:underline">← Voltar ao feed</a>

    <section class="mt-3 rounded-[10px] border border-[#E2E8F0] bg-white p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            @if ($user->avatarUrl)
                <img
                    src="{{ $user->avatarUrl }}"
                    alt="Foto de perfil de {{ $user->name }}"
                    class="h-16 w-16 shrink-0 rounded-full object-cover"
                >
            @else
                <span class="inline-flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#EFF6FF] text-[24px] font-semibold text-[#1D4ED8]" aria-hidden="true">
                    {{ $user?->initial_name ?? 'V' }}
                </span>
            @endif
            <div class="min-w-0 flex-1">
                <h1 class="truncate text-[20px] font-semibold tracking-tight">{{ $user?->name ?? 'Visitante' }}</h1>
                <p class="mt-0.5 text-[14px] text-[#64748B]">Membro da comunidade · desde {{ $user?->member_since ?? '--/--' }}</p>
            </div>
            <a
                href="/profile/edit"
                class="inline-flex h-10 shrink-0 items-center justify-center rounded-[10px] border border-[#E2E8F0] px-4 text-[14px] font-medium hover:border-[#1D4ED8] hover:text-[#1D4ED8]"
            >
                Editar perfil
            </a>
        </div>

        <dl class="mt-6 grid grid-cols-3 gap-3 border-t border-[#E2E8F0] pt-4 text-center">
            <div>
                <dt class="text-[12px] text-[#64748B]">Posts</dt>
                <dd class="text-[18px] font-semibold">{{ $user?->posts_count ?? 0 }}</dd>
            </div>
            <div>
                <dt class="text-[12px] text-[#64748B]">Comentários</dt>
                <dd class="text-[18px] font-semibold">{{ $user?->post_comments_count ?? 0 }}</dd>
            </div>
            <div>
                <dt class="text-[12px] text-[#64748B]">Curtidas</dt>
                <dd class="text-[18px] font-semibold">{{ $user?->liked_posts_count ?? 0 }}</dd>
            </div>
        </dl>
    </section>

    <section aria-labelledby="perfil-posts" class="mt-4 rounded-[10px] border border-[#E2E8F0] bg-white p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 id="perfil-posts" class="text-[16px] font-semibold tracking-tight">Posts recentes</h2>
            <button type="button" data-open-create-post class="inline-flex h-10 items-center justify-center rounded-[10px] bg-[#1D4ED8] px-4 text-[14px] font-semibold text-white hover:bg-[#1E40AF]">
                Criar post
            </button>
        </div>
        @if (!$posts || $posts->count() <= 0)
            <p class="mt-2 text-[14px] text-[#64748B]">
                Não há posts ainda
            </p>
        @else
            <div class="flex flex-col gap-4" role="feed" aria-busy="false" aria-label="Feed de posts">
                @foreach($posts as $post)
                    @include('forum.partials.post-card', ['post' => $post])
                @endforeach
            </div>

            <div class="mt-6">
                {{ $posts->links() }}
            </div>
        @endif
    </section>
@endsection
