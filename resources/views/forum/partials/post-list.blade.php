@props(['posts'])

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
