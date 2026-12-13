@extends('layouts.guest')

@section('title', 'Criar conta')

@section('content')
    <h1 class="text-[20px] font-semibold tracking-tight">{{ __("register") }}</h1>
    <p class="mt-1 text-[14px] text-[#64748B]">Leva menos de um minuto.</p>

    <form method="POST" action="{{ route('register.post') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="register-name" class="mb-1 block text-[14px] font-medium">{{ __("Name") }}</label>
            <input
                id="register-name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                maxlength="255"
                autocomplete="name"
                placeholder="Como quer ser chamado?"
                @error('name') aria-invalid="true" aria-describedby="register-name-error" @enderror
                class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
            >
            @error('name')
                <p id="register-name-error" role="alert" class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="register-email" class="mb-1 block text-[14px] font-medium">{{ __('email') }}</label>
            <input
                id="register-email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                placeholder="voce@exemplo.com"
                @error('email') aria-invalid="true" aria-describedby="register-email-error" @enderror
                class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
            >
            @error('email')
                <p id="register-email-error" role="alert" class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="register-password" class="mb-1 block text-[14px] font-medium">{{ __('password') }}</label>
            <input
                id="register-password"
                type="password"
                name="password"
                required
                minlength="8"
                autocomplete="new-password"
                placeholder="Mínimo de 8 caracteres"
                aria-describedby="register-password-hint"
                @error('password') aria-invalid="true" aria-describedby="register-password-hint register-password-error" @enderror
                class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
            >
            <p id="register-password-hint" class="mt-1 text-[12px] text-[#64748B]">{{ __('password') }}</p>
            @error('password')
                <p id="register-password-error" role="alert" class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="register-password-confirm" class="mb-1 block text-[14px] font-medium">{{ __('Confirm password') }}</label>
            <input
                id="register-password-confirm"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Repita a senha"
                class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
            >
        </div>

        <button
            type="submit"
            class="h-10 w-full rounded-[10px] bg-[#1D4ED8] text-[14px] font-semibold text-white hover:bg-[#1E40AF] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40"
        >
            {{ __("register") }}
        </button>
    </form>

    <p class="mt-6 text-center text-[14px] text-[#64748B]">
        Já tem conta?
        <a href="{{ route('login') }}" class="font-medium text-[#1D4ED8] hover:underline">{{ __('login') }}</a>
    </p>
@endsection