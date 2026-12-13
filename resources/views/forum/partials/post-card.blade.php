@props(['post'])

@php
    $topFormId = 'comment-post-'.$post->id;
    $sectionId = 'comments-'.$post->id;
    $listId = 'comment-list-'.$post->id;
    $hideId = 'hide-comments-'.$post->id;
    $showId = 'show-comments-'.$post->id;
@endphp

<article id="post-{{ $post->id }}" class="rounded-[10px] border border-[#E2E8F0] bg-white p-4 shadow-[0_1px_2px_rgba(15,23,42,0.04)] transition-shadow hover:shadow-[0_2px_6px_rgba(15,23,42,0.08)]">
    <div class="flex items-center gap-2">
        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#E2E8F0] text-[12px] font-semibold" aria-hidden="true">
            {{ mb_substr($post->user->name ?? '?', 0, 1) }}
        </span>
        <p class="min-w-0 text-[12px] leading-[1.4] text-[#64748B]">
            <span class="font-semibold text-[#0F172A]">{{ $post->user->name ?? 'Autor desconhecido' }}</span>
            <span aria-hidden="true"> · </span>
            <time datetime="{{ $post->created_at?->toIso8601String() }}">{{ $post->created_at?->diffForHumans() }}</time>
        </p>
    </div>

    <h3 class="mt-2 line-clamp-2 text-[16px] font-semibold leading-[1.4] text-[#0F172A]">
        {{ $post->title }}
    </h3>

    @if(!empty($post->excerpt))
        <p class="mt-1 line-clamp-3 text-[14px] leading-[1.5] text-[#0F172A]">
            {{ $post->excerpt }}
        </p>
    @endif

    @if(!empty($post->image_binary))
        <img src="data:image/*;base64,{{ base64_encode($post->image_binary) }}" alt="Imagem do post" class="mt-2 rounded-[10px] border border-[#E2E8F0] max-w-full h-auto">
    @endif

    <div class="mt-3 flex items-center gap-4 border-t border-[#E2E8F0] pt-3 text-[12px] leading-[1.4] text-[#64748B]">
        @include('forum.partials.like-button', [
            'action' => '/posts/'.$post->id.'/like',
            'postId' => $post->id,
            'count' => $post->likes,
            'liked' => (bool) ($post->liked ?? false),
            'label' => 'Curtir post'
        ])
        <span aria-label="{{ $post->total_comments }} comentários">💬 {{ $post->total_comments }} comentários</span>
        <button
            type="button"
            data-toggle-reply
            data-target="{{ $topFormId }}"
            aria-expanded="false"
            aria-controls="{{ $topFormId }}"
            class="ml-auto font-medium text-[#64748B] hover:text-[#1D4ED8]"
        >
            Responder
        </button>
    </div>

    @include('forum.partials.comment-form', [
        'action' => '/posts/'.$post->id.'/comments',
        'parentId' => null,
        'formId' => $topFormId,
        'postId' => $post->id,
        'parentKey' => 'top',
    ])

    @if($post->top_total > 0 || $post->initial_comments->count() > 0)
        <div id="{{ $sectionId }}" class="mt-2 flex min-w-0 flex-col" hidden>
            <div id="{{ $listId }}" class="flex min-w-0 flex-col" tabindex="-1">
                @include('forum.partials.comment-list', ['comments' => $post->initial_comments, 'post' => $post])
            </div>
            @if($post->remaining_comments > 0)
                <button
                    type="button"
                    data-load-comments
                    data-post="{{ $post->id }}"
                    data-next="2"
                    data-target="{{ $listId }}"
                    class="mt-2 self-start text-[12px] font-medium leading-[1.4] text-[#1D4ED8] hover:underline focus-visible:outline-2 focus-visible:outline-[#1D4ED8]"
                >
                    Carregar mais comentários ({{ $post->remaining_comments }} restantes)
                </button>
            @endif
        </div>
        <div class="mt-2 flex items-center gap-2">
            <button
                type="button"
                id="{{ $hideId }}"
                data-hide-comments
                data-target="{{ $sectionId }}"
                data-show="{{ $showId }}"
                aria-expanded="false"
                aria-controls="{{ $sectionId }}"
                hidden
                class="inline-flex items-center gap-1 rounded-[6px] border border-[#E2E8F0] bg-white px-2.5 py-1.5 text-[12px] font-medium leading-[1.4] text-[#64748B] hover:text-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-[#1D4ED8]"
            >
                <span aria-hidden="true">−</span> Esconder comentários
            </button>
            <button
                type="button"
                id="{{ $showId }}"
                data-show-comments
                data-target="{{ $sectionId }}"
                data-hide="{{ $hideId }}"
                aria-expanded="true"
                aria-controls="{{ $sectionId }}"
                class="inline-flex items-center gap-1 rounded-[6px] border border-[#E2E8F0] bg-white px-2.5 py-1.5 text-[12px] font-medium leading-[1.4] text-[#64748B] hover:text-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-[#1D4ED8]"
            >
                <span aria-hidden="true">+</span> Mostrar comentários ({{ $post->top_total }})
            </button>
        </div>
    @endif
</article>

<script>
    (function () {
        let postId = Number("{{ $post->id }}");
        const postCard = document.querySelector(`#post-${postId}`);

        function toggleLike(target, liked) {
            let styleOn = "text-[#1D4ED8]";
            let styleOff = ["text-[#64748B]", "hover:text-[#1D4ED8]"];

            const counterEle = target.querySelector(".like-counter");
            let totalLikes = Number(counterEle.innerText);

            if (liked) {
                target.classList.remove(styleOn);
                target.classList.add(styleOff[0], styleOff[1]);
                counterEle.innerText = totalLikes > 0 ? totalLikes - 1 : 0;
            } else {
                target.classList.add(styleOn);
                target.classList.remove(styleOff[0], styleOff[1]);
                counterEle.innerText = totalLikes + 1;
            }
            target.dataset.liked = !liked;
            target.setAttribute('aria-pressed', !liked)
        }

        const timers = new WeakMap();
        const aborts = new WeakMap();
        const initialStates = new WeakMap();

        postCard.addEventListener('click', function (e) {
            const likeBtn = e.target.closest(`.like-button`)

            if (!likeBtn || !postCard.contains(likeBtn)) return;
            e.preventDefault();

            clearTimeout(timers.get(likeBtn));
      
            let abort = aborts.get(likeBtn);
            if(abort) {
                abort.abort();
            }

            let liked = likeBtn.dataset.liked === 'true';
            if (!initialStates.has(likeBtn) && !abort) {
                initialStates.set(likeBtn, liked);
            }
            toggleLike(likeBtn, liked)
            
            let timer = setTimeout(async () => {
                timers.delete(likeBtn);
                
                const initialLiked = initialStates.get(likeBtn);
                initialStates.delete(likeBtn);

                if (initialLiked === (likeBtn.dataset.liked === 'true')) return;

                const abortController = new AbortController();
                aborts.set(likeBtn, abortController);

                let commentId = likeBtn.dataset.commentLike;

                let resource = commentId ? `/comments/${commentId}`: `/posts/${postId}`;
                let url = `${resource}/like`

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

                    let response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            ...(csrfToken && { 'X-CSRF-TOKEN': csrfToken })
                        },
                        signal: abortController.signal
                    });

                    if (!response.ok) {
                        throw new Error(`Erro HTTP: ${response.status}`);
                    }

                } catch (erro) {
                    if (erro.name === 'AbortError') return;

                    const currentLiked = likeBtn.dataset.liked === 'true';
                    toggleLike(likeBtn, currentLiked);
                } finally {
                    if (aborts.get(likeBtn) === abortController) {
                        aborts.delete(likeBtn);
                    }   
                }
            }, 200);

            timers.set(likeBtn, timer);
        })
    })()
</script>