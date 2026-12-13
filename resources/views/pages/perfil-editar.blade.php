@extends('layouts.forum')

@section('title', 'Editar perfil')

@section('content')
    {{-- TODO(profile): apontar o form para a rota real de atualização quando o backend existir. --}}
    <a href="/profile" class="text-[14px] text-[#1D4ED8] hover:underline">← Voltar ao perfil</a>

    <section class="mt-3 rounded-[10px] border border-[#E2E8F0] bg-white p-6">
        <h1 class="text-[20px] font-semibold tracking-tight">Editar perfil</h1>

        <form method="POST" action="/profile/edit" class="mt-6 space-y-4">
            @csrf

            <div class="flex items-center gap-4">
                <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-[#EFF6FF] text-[20px] font-semibold text-[#1D4ED8]" aria-hidden="true">
                    V
                </span>
                <button
                    type="button"
                    aria-disabled="true"
                    title="Em breve"
                    class="inline-flex h-10 items-center justify-center rounded-[10px] border border-[#E2E8F0] px-4 text-[14px] font-medium text-[#94A3B8]"
                >
                    Trocar foto
                </button>
            </div>

            <div>
                <label for="profile-name" class="mb-1 block text-[14px] font-medium">Nome completo</label>
                <input
                    id="profile-name"
                    type="text"
                    name="name"
                    value="{{ old('name', 'Visitante') }}"
                    required
                    maxlength="255"
                    @error('name') aria-invalid="true" aria-describedby="profile-name-error" @enderror
                    class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
                >
                @error('name')
                    <p id="profile-name-error" role="alert" class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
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
                    aria-describedby="profile-bio-hint"
                    class="w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 py-2 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
                >{{ old('bio') }}</textarea>
                <p id="profile-bio-hint" class="mt-1 text-[12px] text-[#64748B]">Máximo de 160 caracteres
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
        </form>
    </section>
@endsection