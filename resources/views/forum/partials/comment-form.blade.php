@props(['action', 'parentId' => null, 'formId', 'postId' => null, 'parentKey' => null])

@php
    $key = $parentKey ?? ($parentId ?? 'top');
    $postMatches = session('comment_open_post') !== null
        && (int) session('comment_open_post') === (int) $postId;
    $isOpen = $postMatches
        && (string) session('comment_open_parent') === (string) $key;
    // Fallback: reply com parent inválido não tem form próprio aberto no post;
    // reabre o form top-level do post com texto + erro de parent_id visíveis.
    $isParentFallback = !$isOpen && $postMatches && $errors->has('parent_id') && ($parentKey === 'top');
    $displayOpen = $isOpen || $isParentFallback;
    $hasError = $displayOpen && $errors->has('comment');
    $hasParentError = $displayOpen && $errors->has('parent_id');
    $textareaId = $formId.'-textarea';
    $errorId = $formId.'-error';
    $hintId = $formId.'-hint';
    $counterId = $formId.'-counter';
    $isReply = !is_null($parentId);
    $formLabel = $isReply ? 'Sua resposta' : 'Seu comentário';
    $describedBy = $hintId
        .($hasError ? ' '.$errorId : '')
        .($hasParentError ? ' '.$formId.'-parent-error' : '');
    $initialCount = $displayOpen ? mb_strlen(old('comment', '')) : 0;
    $emojis = array_slice(array_unique([
        '😀','😃','😄','😁','😆','😅','😂','🤣','😊','😇','🙂','🙃','😉','😌','😍','🥰','😘','😗','😙','😚','😋','😛','😜','🤪','😝','🤗','🤭','🤫','🤔','😐','😑','😶','🙄','😏','😣','😥','😮','🤐','😯','😪','😫','😴','😒','😓','😔','😕','🤑','😲','☹️','🙁','😖','😞','😟','😤','😢','😭','😦','😧','😨','😩','🤯','😬','😰','😱','🥵','🥶','😳','🤪','😵','😡','😠','🤬','😷','🤒','🤕','🤢','🤮','🤧','😇','🤠','🥳','😎','🤓','🧐','😕','😟',
    ]), 0, 28);
@endphp

<form
    id="{{ $formId }}"
    method="POST"
    action="{{ $action }}"
    data-comment-form
    @if(!$isReply && $displayOpen) data-auto-open="true" @else hidden @endif
    class="mt-2 rounded-[10px] border border-[#E2E8F0] bg-[#F8FAFC] p-3"
>
    @csrf
    @if($isReply)
        <input type="hidden" name="parent_id" value="{{ $parentId }}">
    @endif

    <div class="mb-1 flex items-baseline justify-between gap-2">
        <label for="{{ $textareaId }}" class="text-[13px] font-semibold leading-[1.4] text-[#0F172A]">{{ $formLabel }}</label>
        <button
            type="button"
            id="{{ $formId }}-emoji-toggle"
            data-emoji-toggle
            aria-expanded="false"
            aria-controls="{{ $formId }}-emoji-picker"
            class="inline-flex h-8 w-8 items-center justify-center rounded-[6px] border border-[#E2E8F0] bg-white text-[14px] hover:bg-[#F8FAFC] hover:text-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-[#1D4ED8]"
        >
            😊
        </button>
        <span id="{{ $counterId }}" class="text-[12px] tabular-nums leading-[1.4] text-[#64748B]" aria-live="off">{{ $initialCount }}/300</span>
    </div>
    <textarea
        id="{{ $textareaId }}"
        name="comment"
        rows="3"
        required
        minlength="5"
        aria-required="true"
        aria-describedby="{{ $describedBy }}"
        data-char-counter="{{ $counterId }}"
        @if($hasError) aria-invalid="true" @else aria-invalid="false" @endif
        placeholder="{{ $isReply ? 'Escreva uma resposta…' : 'Escreva um comentário…' }}"
        maxlength="300"
        class="w-full rounded-[6px] border bg-white px-3 py-2 text-[14px] leading-[1.5] text-[#0F172A] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-1 focus:ring-[#1D4ED8] @if($hasError) border-red-500 @else border-[#E2E8F0] @endif"
    >{{ $displayOpen ? old('comment') : '' }}</textarea>

    <div
        id="{{ $formId }}-emoji-picker"
        data-emoji-picker
        hidden
        class="mt-2 rounded-[8px] border border-[#E2E8F0] bg-white p-2 shadow-sm"
    >
        <div class="grid grid-cols-7 gap-1">
            @foreach($emojis as $emoji)
            <button
                type="button"
                data-emoji
                data-emoji-value="{{ $emoji }}"
                aria-label="{{ $emoji }}"
                class="h-8 w-8 rounded-[6px] flex items-center justify-center text-[16px] hover:bg-[#EFF6FF] hover:text-[#1D4ED8] focus-visible:outline-2 focus-visible:outline-[#1D4ED8]"
            >
                {{ $emoji }}
            </button>
            @endforeach
        </div>
    </div>
    <p id="{{ $hintId }}" class="mt-1 text-[12px] leading-[1.4] text-[#64748B]">Mínimo 5 caracteres, máximo 300.</p>
    @if($hasError)
        <p id="{{ $errorId }}" role="alert" class="mt-1 text-[14px] leading-[1.5] text-red-600">{{ $errors->first('comment') }}</p>
    @endif
    @if($hasParentError)
        <p id="{{ $formId }}-parent-error" role="alert" class="mt-1 text-[14px] leading-[1.5] text-red-600">{{ $errors->first('parent_id') }}</p>
    @endif

    <div class="mt-2 flex items-center justify-end gap-2">
        <button
            type="button"
            data-close-reply
            class="inline-flex h-9 items-center justify-center rounded-[6px] border border-[#E2E8F0] bg-white px-3 text-[14px] font-semibold text-[#0F172A] hover:bg-[#F8FAFC] focus-visible:outline-2 focus-visible:outline-[#1D4ED8]"
        >
            Cancelar
        </button>
        <button
            type="submit"
            class="inline-flex h-9 items-center justify-center rounded-[6px] bg-[#1D4ED8] px-4 text-[14px] font-semibold text-white hover:bg-[#1E40AF] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1D4ED8]"
        >
            Publicar
        </button>
    </div>
</form>

<script>
(function () {
    var formId = '{{ $formId }}';
    var toggle = document.getElementById(formId + '-emoji-toggle');
    var picker = document.getElementById(formId + '-emoji-picker');
    var textarea = document.getElementById('{{ $textareaId }}');

    if (!toggle || !picker || !textarea) return;

    toggle.addEventListener('click', function (e) {
        e.stopPropagation();
        var isOpen = picker.hidden;
        picker.hidden = !isOpen;
        toggle.setAttribute('aria-expanded', String(!isOpen));
    });

    picker.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-emoji]');
        if (!btn) return;
        var emoji = btn.getAttribute('data-emoji-value');
        insertAtCursor(textarea, emoji);
        textarea.focus();
        picker.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
    });

    function insertAtCursor(el, text) {
        var start = el.selectionStart;
        var end = el.selectionEnd;
        var value = el.value;
        el.value = value.substring(0, start) + text + value.substring(end);
        var pos = start + text.length;
        el.selectionStart = pos;
        el.selectionEnd = pos;
        el.dispatchEvent(new Event('input', { bubbles: true }));
    }

    document.addEventListener('click', function (e) {
        if (!picker.hidden && !picker.contains(e.target) && e.target !== toggle) {
            picker.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
})();
</script>
