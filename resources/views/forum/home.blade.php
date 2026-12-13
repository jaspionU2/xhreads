@extends('layouts.forum')

@section('title', 'Fórum — Posts recentes')

@section('content')
<div class="grid grid-cols-1 gap-6 md:grid-cols-[260px_minmax(0,1fr)] lg:grid-cols-[260px_minmax(0,1fr)_300px]">
    <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-black/40 md:hidden" aria-hidden="true"></div>

    <nav id="forum-sidebar" aria-label="Fóruns" class="hidden rounded-[10px] border border-[#E2E8F0] bg-white p-4 md:block">
        <div class="mb-2 flex items-center justify-between md:hidden">
            <p class="text-[14px] font-semibold">Fóruns</p>
            <button type="button" id="sidebar-close" class="inline-flex h-8 w-8 items-center justify-center rounded-[6px] border border-[#E2E8F0]" aria-label="Fechar menu de fóruns">
                ✕
            </button>
        </div>
        <p class="hidden px-3 pb-2 text-[12px] uppercase tracking-wide text-[#64748B] md:block">Fóruns</p>
        <div class="flex flex-col gap-1">
            @include('forum.partials.sidebar-item', ['label' => 'Início', 'href' => '/', 'active' => ($q === null || $q === '')])
            @include('forum.partials.sidebar-item', ['label' => 'Recentes', 'href' => '/', 'active' => false])
            @include('forum.partials.sidebar-item', ['label' => 'JavaScript', 'href' => '/', 'active' => false, 'count' => 8])
            @include('forum.partials.sidebar-item', ['label' => 'Laravel', 'href' => '/', 'active' => false, 'count' => 5])
            @include('forum.partials.sidebar-item', ['label' => 'Vagas', 'href' => '/', 'active' => false, 'count' => 12])
            <button
                type="button"
                data-open-create-post
                class="flex h-10 w-full items-center gap-2 rounded-[6px] px-3 text-left text-[14px] font-semibold leading-[1.5] text-[#1D4ED8] hover:bg-[#EFF6FF]"
            >
                <span aria-hidden="true">+</span>
                <span class="min-w-0 flex-1 truncate">Criar post</span>
            </button>
        </div>  
        <div class="mt-4 border-t border-[#E2E8F0] pt-3">
            @include('forum.partials.sidebar-item', ['label' => 'Configurações', 'href' => route('config'), 'active' => true])
        </div>
    </nav>

    <main id="forum-feed" aria-label="Posts recentes" tabindex="-1">
        <div class="mb-4"> 
            <h1 class="text-[20px] font-semibold leading-[1.3]">Posts recentes</h1>
            <p id="search-feedback" class="mt-1 text-[14px] leading-[1.5] text-[#64748B]">
                @if(!empty($q))
                    Resultados para “{{ $q }}” · {{ $posts->total() }} {{ $posts->total() === 1 ? 'post' : 'posts' }}
                @else
                    Acompanhe as novidades da comunidade.
                @endif
            </p>
        </div>

        {{-- @if(session('post_created'))
            <div role="status" aria-live="polite" class="mb-4 rounded-[10px] border border-[#E2E8F0] bg-white p-4 text-[14px] font-medium leading-[1.5] text-[#0F172A]">
                {{ session('post_created') }}
            </div>
        @endif

        @if(session('post_liked'))
            <div role="status" aria-live="polite" class="mb-4 rounded-[10px] border border-[#E2E8F0] bg-white p-4 text-[14px] font-medium leading-[1.5] text-[#0F172A]">
                {{ session('post_liked') }}
            </div>
        @endif

        @if(session('comment_liked'))
            <div role="status" aria-live="polite" class="mb-4 rounded-[10px] border border-[#E2E8F0] bg-white p-4 text-[14px] font-medium leading-[1.5] text-[#0F172A]">
                {{ session('comment_liked') }}
            </div>
        @endif

        @if(session('comment_created'))
            <div role="status" aria-live="polite" class="mb-4 rounded-[10px] border border-[#E2E8F0] bg-white p-4 text-[14px] font-medium leading-[1.5] text-[#0F172A]">
                {{ session('comment_created') }}
            </div>
        @endif --}}

        @if($errors->has('like'))
            <div role="alert" class="mb-4 rounded-[10px] border border-[#E2E8F0] bg-white p-4 text-[14px] font-medium leading-[1.5] text-[#0F172A]">
                {{ $errors->first('like') }}
            </div>
        @endif
        
        <div id="feed-container" >
            {{-- @include('forum.partials.post-list') --}}
            @if(!empty($posts) && $posts->count() > 0)
                <div class="flex flex-col gap-4" id="feed-list" role="feed" aria-busy="false" aria-label="Feed de posts">
                    @foreach($posts as $post)
                        @include('forum.partials.post-card', ['post' => $post])
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $posts->links() }}
                </div>
            @elseif($q !== null && $q !== '')
                <div class="rounded-[10px] border border-[#E2E8F0] bg-white p-8 text-center">
                    <h2 class="text-[16px] font-semibold leading-[1.4]">Nada com este filtro.</h2>
                    <p class="mt-1 text-[14px] leading-[1.5] text-[#64748B]">Nenhum post corresponde a “{{ $q }}”. Tente outro termo.</p>
                    <a href="/" class="mt-4 inline-flex h-10 items-center justify-center rounded-[10px] border border-[#E2E8F0] px-4 text-[14px] font-semibold text-[#0F172A]">
                        Limpar
                    </a>
                </div>
            @else
                <div class="rounded-[10px] border border-[#E2E8F0] bg-white p-8 text-center">
                    <h2 class="text-[16px] font-semibold leading-[1.4]">Nenhum post ainda. Crie o primeiro.</h2>
                    <p class="mt-1 text-[14px] leading-[1.5] text-[#64748B]">Seja a primeira pessoa a compartilhar algo com a comunidade.</p>
                    <button type="button" data-open-create-post class="mt-4 inline-flex h-10 items-center justify-center rounded-[10px] bg-[#1D4ED8] px-4 text-[14px] font-semibold text-white hover:bg-[#1E40AF]">
                        Criar post
                    </button>
                </div>
            @endif
            
            <div hidden class="rounded-[10px] border border-red-200 bg-red-50 p-4 text-center text-[14px] text-red-600" id="message-not-found">
                <p class="font-semibold">Não foi possível carregar os resultados.</p>
                <p class="mt-1 text-[13px] text-red-500">Verifique sua conexão ou tente novamente em alguns instantes.</p>
            </div>
        </div>
    </main>

    <div class="md:col-span-2 lg:col-span-1">
        @include('forum.partials.right-rail')
    </div>
</div>
@endsection

