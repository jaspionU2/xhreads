@extends('layouts.forum')

@section('title', 'Configurações')

@section('content')
    {{-- TODO(settings): apontar os forms para as rotas reais quando o backend existir. --}}
    <a href="/" class="text-[14px] text-[#1D4ED8] hover:underline">← Voltar ao feed</a>

    <h1 class="mt-3 text-[20px] font-semibold tracking-tight">Configurações</h1>

    <section aria-labelledby="config-conta" class="mt-4 rounded-[10px] border border-[#E2E8F0] bg-white p-6">
        <h2 id="config-conta" class="text-[16px] font-semibold tracking-tight">Conta</h2>

        <form method="POST" action="/config" class="mt-4 space-y-4">
            @csrf

            <div>
                <label for="settings-email" class="mb-1 block text-[14px] font-medium">{{ __("email") }}</label>
                <input
                    id="settings-email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    placeholder="voce@exemplo.com"
                    @error('email') aria-invalid="true" aria-describedby="settings-email-error" @enderror
                    class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
                >
                @error('email')
                    <p id="settings-email-error" role="alert" class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="settings-password" class="mb-1 block text-[14px] font-medium">{{ __("password") }}</label>
                    <input
                        id="settings-password"
                        type="password"
                        name="password"
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Mínimo de 8 caracteres"
                        class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
                    >
                </div>
                <div>
                    <label for="settings-password-confirm" class="mb-1 block text-[14px] font-medium">{{ __("Confirm password") }}</label>
                    <input
                        id="settings-password-confirm"
                        type="password"
                        name="password_confirmation"
                        autocomplete="new-password"
                        placeholder="Repita a nova senha"
                        class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
                    >
                </div>
            </div>

            <button
                type="submit"
                class="inline-flex h-10 items-center justify-center rounded-[10px] bg-[#1D4ED8] px-5 text-[14px] font-semibold text-white hover:bg-[#1E40AF] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40"
                >
                    {{ __("save_account") }}
                </button>
        </form>
    </section>

    <section aria-labelledby="config-notif" class="mt-4 rounded-[10px] border border-[#E2E8F0] bg-white p-6">
        <h2 id="config-notif" class="text-[16px] font-semibold tracking-tight">{{ __("notifications") }}</h2>

        <form method="POST" action="/config" class="mt-4 space-y-3">
            @csrf

            <label class="flex items-center justify-between gap-4 text-[14px]">
                <span>Curtidas</span>
                <input type="checkbox" name="notify_likes" checked class="h-4 w-4 accent-[#1D4ED8]">
            </label>
            <label class="flex items-center justify-between gap-4 text-[14px]">
                <span>Respostas</span>
                <input type="checkbox" name="notify_replies" checked class="h-4 w-4 accent-[#1D4ED8]">
            </label>
            <label class="flex items-center justify-between gap-4 text-[14px]">
                <span>Mentions</span>
                <input type="checkbox" name="notify_mentions" class="h-4 w-4 accent-[#1D4ED8]">
            </label>

            <button
                type="submit"
                class="mt-2 inline-flex h-10 items-center justify-center rounded-[10px] border border-[#E2E8F0] px-5 text-[14px] font-medium hover:border-[#1D4ED8] hover:text-[#1D4ED8]"
                >
                    {{ __('Salvar notificações') }}
                </button>
        </form>
    </section>

    <section aria-labelledby="config-sessao" class="mt-4 rounded-[10px] border border-[#E2E8F0] bg-white p-6">
        <h2 id="config-sessao" class="text-[16px] font-semibold tracking-tight">{{ __("session") }}</h2>
        <p class="mt-1 text-[14px] text-[#64748B]">{{ __("end_session") }}</p>
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button
                type="submit"
                class="inline-flex h-10 items-center justify-center rounded-[10px] border border-red-200 px-5 text-[14px] font-medium text-red-600 hover:bg-red-50"
            >
                {{ __("Log Out") }}
            </button>
        </form>
    </section>
@endsection