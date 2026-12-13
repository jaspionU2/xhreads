@extends('layouts.forum')

@section('title', 'Thread')

@section('content')
    {{-- TODO(thread): trocar o mock estático pelo post real (controller) quando o backend existir. --}}
    <a href="/" class="text-[14px] text-[#1D4ED8] hover:underline">← Voltar ao feed</a>

    <article class="mt-3 rounded-[10px] border border-[#E2E8F0] bg-white p-6">
        <header class="flex items-center gap-3">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#E2E8F0] text-[14px] font-semibold" aria-hidden="true">V</span>
            <div class="min-w-0">
                <p class="truncate text-[14px] font-medium">Visitante</p>
                <p class="text-[12px] text-[#64748B]">há 2 horas</p>
            </div>
        </header>

        <h1 class="mt-4 text-[22px] font-semibold leading-snug tracking-tight">
            Bem-vindo
        </h1>

        <div class="mt-3 space-y-3 text-[15px] leading-relaxed text-[#334155]">
            <p>
                Postagem de demonstração
            </p>
            <p>
                Postagem de demonstração 2
            </p>
        </div>

        <footer class="mt-5 flex items-center gap-4 border-t border-[#E2E8F0] pt-4 text-[14px] text-[#64748B]">
            <span aria-label="0 curtidas">♥ 0 curtidas</span>
            <span aria-label="0 comentários">💬 0 comentários</span>
            <button type="button" data-show-comments data-target="thread-respostas" data-hide="btn-hide-comments" class="ml-auto font-medium text-[#1D4ED8] hover:underline">Mostrar respostas</button>
            <button type="button" data-hide-comments data-target="thread-respostas" data-show="btn-show-comments" hidden class="ml-auto font-medium text-[#1D4ED8] hover:underline">Esconder respostas</button>
            <a data-toggle-reply="responder" data-target="responder" class="ml-auto font-medium text-[#1D4ED8] hover:underline">{{ __('Responder') }}</a>
        </footer>
    </article>

    <section aria-labelledby="thread-respostas" class="mt-4 rounded-[10px] border border-[#E2E8F0] bg-white p-6" hidden>
        <h2 id="thread-respostas" class="text-[16px] font-semibold tracking-tight">Respostas</h2>
        <p class="mt-2 text-[14px] text-[#64748B]">Nenhuma resposta ainda</p>

        <form id="responder" method="POST" action="/posts/{{ $post->id }}/comments" class="mt-4 space-y-3" hidden>
            @csrf
            <div>
                <label for="thread-reply" class="mb-1 block text-[14px] font-medium">Sua resposta</label>
                <textarea
                    id="thread-reply"
                    name="comment"
                    rows="3"
                    required
                    minlength="5"
                    maxlength="300"
                    placeholder="Sua resposta"
                    aria-describedby="thread-reply-hint"
                    class="w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 py-2 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
                >{{ old('comment') }}</textarea>
                <p id="thread-reply-hint" class="mt-1 text-[12px] text-[#64748B]">De 5 a 300 caracteres</p>
            </div>
            <button
                type="submit"
                class="inline-flex h-10 items-center justify-center rounded-[10px] bg-[#1D4ED8] px-5 text-[14px] font-semibold text-white hover:bg-[#1E40AF] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40"
                >
                    Publicar resposta
                </button>
            </div>
        </form>
    </section>
@endsection