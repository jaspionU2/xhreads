@props(['action', 'postId', 'count' => 0, 'liked' => false, 'label' => 'Curtir', 'commentId' => null])

<form method="POST" action="{{ $action }}" class="inline-flex items-center">
    @csrf
    <button
        type="submit"
        aria-pressed="{{ $liked ? 'true' : 'false' }}"
        aria-label="{{ $count === 1 ? '1 curtida' : $count . ' curtidas' }}"
        title="{{ $label }}"
        id="like-button-{{ $postId }}"
        data-comment-like="{{ $commentId }}"
        data-liked="{{ $liked ? 'true' : 'false' }}"
        class="like-button inline-flex items-center gap-1 font-medium {{ $liked ? 'text-[#1D4ED8]' : 'text-[#64748B] hover:text-[#1D4ED8]' }}"
        style="cursor: pointer;"
    >
        <span aria-hidden="true">♥</span>
        <span class="like-counter">{{ $count }}</span>
    </button>
</form>