{{-- Modal de criação de post (montado no layout do fórum; sem página própria). --}}
<div
    id="create-post-overlay"
    data-create-post-overlay
    aria-hidden="true"
    class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-40 bg-black/40"
></div>

<div
    id="create-post-modal"
    data-create-post-modal
    data-open="{{ $errors->any() ? 'true' : 'false' }}"
    role="dialog"
    aria-modal="true"
    aria-labelledby="create-post-title"
    class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center"
>
    <div class="w-full max-w-[520px] rounded-t-[16px] border border-[#E2E8F0] bg-white p-6 shadow-lg sm:rounded-[10px]">
        <h2 id="create-post-title" class="text-[20px] font-semibold leading-[1.3] text-[#0F172A]">
            Criar post
        </h2>
        <p class="mt-1 text-[14px] leading-[1.5] text-[#64748B]">
            Compartilhe uma dúvida ou novidade com a comunidade.
        </p>

        @if($errors->any())
            <div role="alert" class="mt-4 rounded-[10px] border border-[#E2E8F0] bg-[#F8FAFC] p-3 text-[14px] leading-[1.5] text-[#0F172A]">
                Não foi possível publicar. Verifique o campo destacado abaixo.
            </div>
        @endif

        <form method="POST" action="/publicar" enctype="multipart/form-data" class="mt-4 flex flex-col gap-4">
            @csrf

            <div>
                <label for="post-title" class="mb-1 block text-[14px] font-semibold leading-[1.5] text-[#0F172A]">
                    Título
                </label>
                <input
                    id="post-title"
                    name="title"
                    type="text"
                    required
                    aria-required="true"
                    @error('title') aria-invalid="true" aria-describedby="post-title-error" @else aria-invalid="false" @enderror
                    value="{{ old('title') }}"
                    placeholder="Ex.: Anúncio importante"
                    maxlength="255"
                    class="h-10 w-full rounded-[10px] border bg-white px-3 text-[14px] leading-[1.5] text-[#0F172A] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none @error('title') border-red-500 @else border-[#E2E8F0] @enderror"
                >
                @error('title')
                    <p id="post-title-error" class="mt-1 text-[14px] leading-[1.5] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="post-body" class="mb-1 block text-[14px] font-semibold leading-[1.5] text-[#0F172A]">
                    Corpo
                </label>
                <textarea
                    id="post-body"
                    name="body"
                    required
                    aria-required="true"
                    @error('body') aria-invalid="true" aria-describedby="post-body-error" @else aria-invalid="false" @enderror
                    rows="5"
                    placeholder="Escreva os detalhes do seu post…"
                    class="w-full rounded-[10px] border bg-white px-3 py-2 text-[14px] leading-[1.5] text-[#0F172A] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none @error('body') border-red-500 @else border-[#E2E8F0] @enderror"
                >{{ old('body') }}</textarea>
                @error('body')
                    <p id="post-body-error" class="mt-1 text-[14px] leading-[1.5] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="post-image" class="mb-1 block text-[14px] font-semibold leading-[1.5] text-[#0F172A]">
                    Anexo de imagem
                </label>
                <div
                    id="image-drop-zone"
                    data-image-drop-zone
                    class="mt-1 h-48 rounded-[10px] border-2 border-dashed border-[#E2E8F0] bg-[#F8FAFC] flex flex-col items-center justify-center gap-2 cursor-pointer hover:border-[#1D4ED8] hover:bg-[#EFF6FF] transition-colors"
                >
                    <p id="image-drop-text" data-image-drop-text class="text-[14px] text-[#64748B]">
                        Drag and drop here
                    </p>
                    <p class="text-[12px] text-[#64748B]">or</p>
                    <button
                        type="button"
                        class="inline-flex h-9 items-center justify-center rounded-[6px] border border-[#E2E8F0] bg-white px-3 text-[13px] font-semibold text-[#0F172A] hover:bg-[#F8FAFC]"
                    >
                        Browse files
                    </button>
                    <p class="text-[11px] leading-[1.4] text-[#64748B]">
                        Accepted File Types: .jpg, .jpeg, .png only
                    </p>
                </div>
                <input
                    id="post-image"
                    name="image"
                    type="file"
                    data-image-file-input
                    accept="image/jpeg,image/jpg,image/png"
                    class="hidden"
                >
                <div
                    id="image-preview"
                    data-image-preview
                    hidden
                    class="mt-2 flex items-center justify-between rounded-[10px] border border-[#1D4ED8] bg-[#EFF6FF] p-3"
                >
                    <img
                        id="image-preview-img"
                        data-image-preview-img
                        src=""
                        alt="Pré-visualização"
                        class="h-16 w-16 rounded-[8px] object-cover"
                    >
                    <div class="flex-1 truncate ml-3 text-[13px] text-[#1D4ED8] font-medium" id="image-file-name"></div>
                    <button
                        type="button"
                        data-image-remove
                        class="inline-flex h-8 w-8 items-center justify-center rounded-[6px] border border-[#E2E8F0] bg-white text-[12px] text-[#64748B] hover:bg-[#F8FAFC]"
                        aria-label="Remover imagem"
                    >
                        ✕
                    </button>
                </div>
                @error('image')
                    <p id="post-image-error" class="mt-1 text-[14px] leading-[1.5] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-2">
                <button
                    type="button"
                    id="create-post-cancel"
                    data-close-create-post
                    class="inline-flex h-10 items-center justify-center rounded-[10px] border border-[#E2E8F0] px-4 text-[14px] font-semibold text-[#0F172A]"
                >
                    Cancelar
                </button>
                <button
                    type="submit"
                    class="inline-flex h-10 items-center justify-center rounded-[10px] bg-[#1D4ED8] px-4 text-[14px] font-semibold text-white hover:bg-[#1E40AF]"
                >
                    Publicar
                </button>
            </div>
        </form>
    </div>
</div>
