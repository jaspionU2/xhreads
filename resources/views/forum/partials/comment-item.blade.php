@props(['comment', 'post'])

@php
    $replyFormId = 'reply-'.$comment->id;
    // Curtido: withExists (feed antigo) ou relação likedByUsers já filtrada
    // para o usuário-ponte pelo threadLoads (threads paginadas/recursivas).
    $likedState = isset($comment->liked)
        ? (bool) $comment->liked
        : ($comment->relationLoaded('likedByUsers') ? $comment->likedByUsers->isNotEmpty() : false);
    // Filhos recursivos (filhos dos filhos...): allReplies carrega a
    // descendência inteira; fallback seguro sem lazy-load.
    $children = $comment->relationLoaded('allReplies')
        ? $comment->allReplies
        : ($comment->relationLoaded('replies') ? $comment->replies : collect());
@endphp

<div class="mt-3 min-w-0 rounded-[6px] border border-[#E2E8F0] bg-white p-3" id="comment-{{ $comment->id }}">
    <p class="min-w-0 text-[12px] leading-[1.4] text-[#64748B]">
        <span class="font-semibold text-[#0F172A]">{{ $comment->user->name ?? 'Autor desconhecido' }}</span>
        <span aria-hidden="true"> · </span>
        <time datetime="{{ $comment->created_at?->toIso8601String() }}">{{ $comment->created_at?->diffForHumans() }}</time>
    </p>

    <p class="mt-1 min-w-0 break-words text-[14px] leading-[1.5] text-[#0F172A]">{{ $comment->comment }}</p>

    <div class="mt-2 flex items-center gap-4 text-[12px] leading-[1.4] text-[#64748B]">
        @include('forum.partials.like-button', [
            'action' => '/comments/'.$comment->id.'/like',
            'postId' => $post->id,
            'count' => $comment->likes,
            'liked' => $likedState,
            'label' => 'Curtir comentário',
            'commentId' => $comment->id
        ])
        <button
            type="button"
            data-toggle-reply
            data-target="{{ $replyFormId }}"
            aria-expanded="false"
            aria-controls="{{ $replyFormId }}"
            class="ml-auto font-medium text-[#64748B] hover:text-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-[#1D4ED8]"
        >
            Responder
        </button>
    </div>

    @include('forum.partials.comment-form', [
        'action' => '/posts/'.$post->id.'/comments',
        'parentId' => $comment->id,
        'formId' => $replyFormId,
        'postId' => $post->id,
        'parentKey' => (string) $comment->id,
    ])

    @if($children->count() > 0)
        <div class="mt-2 flex min-w-0 flex-col gap-2 border-l-2 border-[#E2E8F0] pl-3">
            @foreach($children as $reply)
                @include('forum.partials.comment-item', ['comment' => $reply, 'post' => $post])
            @endforeach
        </div>
    @endif
</div>