@extends('layouts.forum')

@section('title', 'Editar perfil')

@section('content')
    <a href="/profile" class="text-[14px] text-[#1D4ED8] hover:underline">← Voltar ao perfil</a>

    <section class="mt-3 rounded-[10px] border border-[#E2E8F0] bg-white p-6">
        <h1 class="text-[20px] font-semibold tracking-tight">Editar perfil</h1>

        @if (session('status'))
            <p role="status" class="mt-4 rounded-[10px] bg-green-50 p-3 text-[14px] text-green-700">{{ session('status') }}</p>
        @endif

        <form method="POST" action="/profile/edit" enctype="multipart/form-data" class="mt-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4">
                <div class="relative h-14 w-14 shrink-0">
                    <img
                        id="profile-picture-preview"
                        src="{{ auth()->user()->avatarUrl ?? '' }}"
                        data-original-src="{{ auth()->user()->avatarUrl ?? '' }}"
                        alt="Pré-visualização da foto de perfil"
                        class="h-14 w-14 rounded-full object-cover"
                        @if (! auth()->user()->avatarUrl) hidden style="display: none" @endif
                    >
                    <span
                        id="profile-picture-fallback"
                        class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-[#EFF6FF] text-[20px] font-semibold text-[#1D4ED8]"
                        aria-hidden="true"
                        @if (auth()->user()->avatarUrl) hidden style="display: none" @endif
                    >{{ $user->initial_name ?? 'V' }}</span>
                </div>
                <div class="flex flex-col gap-2">
                    <label for="profile-picture" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-[10px] border border-[#E2E8F0] px-4 text-[14px] font-medium hover:border-[#1D4ED8] hover:text-[#1D4ED8]">
                        Escolher foto
                    </label>
                    <input
                        id="profile-picture"
                        type="file"
                        name="profile_picture"
                        accept="image/jpeg,image/png,image/webp"
                        aria-describedby="profile-picture-feedback{{ $errors->has('profile_picture') ? ' profile-picture-error' : '' }}"
                        @error('profile_picture') aria-invalid="true" @enderror
                        class="sr-only"
                    >
                    <p id="profile-picture-feedback" role="status" aria-live="polite" class="text-[12px] text-[#64748B]">
                        Nenhuma nova foto selecionada. JPEG, PNG ou WebP; máximo de 2 MB.
                    </p>
                    @error('profile_picture')
                        <p id="profile-picture-error" role="alert" class="text-[13px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="profile-name" class="mb-1 block text-[14px] font-medium">Nome completo</label>
                <input
                    id="profile-name"
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name ?? 'Visitante') }}"
                    required
                    maxlength="100"
                    @error('name') aria-invalid="true" aria-describedby="profile-name-error" @enderror
                    class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
                >
                @error('name')
                    <p id="profile-name-error" role="alert" class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="profile-email" class="mb-1 block text-[14px] font-medium">E-mail</label>
                <input
                    id="profile-email"
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email ?? '') }}"
                    required
                    autocomplete="email"
                    @error('email') aria-invalid="true" aria-describedby="profile-email-error" @enderror
                    class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
                >
                @error('email')
                    <p id="profile-email-error" role="alert" class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="profile-bio" class="mb-1 block text-[14px] font-medium">Bio</label>
                <textarea
                    id="profile-bio"
                    name="bio"
                    rows="3"
                    maxlength="160"
                    placeholder="Conte um pouco sobre você..."
                    aria-describedby="profile-bio-hint{{ $errors->has('bio') ? ' profile-bio-error' : '' }}"
                    @error('bio') aria-invalid="true" @enderror
                    class="w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 py-2 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
                >{{ old('bio', $user->bio ?? '') }}</textarea>
                <p id="profile-bio-hint" class="mt-1 text-[12px] text-[#64748B]">Máximo de 160 caracteres.</p>
                @error('bio')
                    <p id="profile-bio-error" role="alert" class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="inline-flex h-10 items-center justify-center rounded-[10px] bg-[#1D4ED8] px-5 text-[14px] font-semibold text-white hover:bg-[#1E40AF] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40"
                >
                    Salvar
                </button>
                <a href="/profile" class="inline-flex h-10 items-center justify-center rounded-[10px] border border-[#E2E8F0] px-5 text-[14px] font-medium hover:border-[#1D4ED8] hover:text-[#1D4ED8]">
                    Cancelar
                </a>
            </div>
            @error('profile')
                <p role="alert" class="text-[13px] text-red-600">{{ $message }}</p>
            @enderror
        </form>
    </section>

    <script>
        (() => {
            const input = document.getElementById('profile-picture');
            const preview = document.getElementById('profile-picture-preview');
            const fallback = document.getElementById('profile-picture-fallback');
            const feedback = document.getElementById('profile-picture-feedback');
            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            const maximumSize = 2 * 1024 * 1024;
            let previewUrl = null;

            if (!input || !preview || !fallback || !feedback) {
                return;
            }

            function resetPreview() {
                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                const originalSrc = preview.dataset.originalSrc;
                preview.hidden = !originalSrc;
                preview.style.display = originalSrc ? 'block' : 'none';
                fallback.hidden = Boolean(originalSrc);
                fallback.style.display = originalSrc ? 'none' : 'inline-flex';

                if (originalSrc) {
                    preview.src = originalSrc;
                }
            }

            input.addEventListener('change', () => {
                const file = input.files?.[0];

                if (!file) {
                    resetPreview();
                    feedback.classList.remove('text-red-600');
                    feedback.textContent = 'Nenhuma nova foto selecionada. JPEG, PNG ou WebP; máximo de 2 MB.';
                    return;
                }

                if (!allowedTypes.includes(file.type)) {
                    input.value = '';
                    resetPreview();
                    feedback.textContent = 'Tipo de arquivo inválido. Escolha uma imagem JPEG, PNG ou WebP.';
                    feedback.classList.add('text-red-600');
                    return;
                }

                if (file.size > maximumSize) {
                    input.value = '';
                    resetPreview();
                    feedback.textContent = 'A imagem selecionada excede o limite de 2 MB.';
                    feedback.classList.add('text-red-600');
                    return;
                }

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                }

                previewUrl = URL.createObjectURL(file);
                preview.src = previewUrl;
                preview.hidden = false;
                preview.style.display = 'block';
                fallback.hidden = true;
                fallback.style.display = 'none';
                feedback.classList.remove('text-red-600');
                feedback.textContent = `Foto selecionada: ${file.name}. Salve o perfil para aplicar a alteração.`;
            });
        })();
    </script>
@endsection