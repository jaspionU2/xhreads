@extends('layouts.guest')

@section('title', 'Entrar')

@section('content')
    <h1 class="text-[20px] font-semibold tracking-tight">{{ __("login") }}</h1>
    <p class="mt-1 text-[14px] text-[#64748B]">Acesse sua conta para participar.</p>

    <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="login-email" class="mb-1 block text-[14px] font-medium">{{ __("email") }}</label>
            <input
                id="login-email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                placeholder="voce@exemplo.com"
                @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror
                class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
            >
            @error('email')
                <p id="login-email-error" role="alert" class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="login-password" class="mb-1 block text-[14px] font-medium">{{ __("password") }}</label>
            <input
                id="login-password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror
                class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
            >
            @error('password')
                <p id="login-password-error" role="alert" class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between text-[14px]">
            <label class="inline-flex items-center gap-2 text-[#475569]">
                <input type="hidden" name="remember" value="0">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-[#1D4ED8]">
                {{ __("remember") }}
            </label>
            <a href="/recovery-password" class="text-[#1D4ED8] hover:underline">{{ __("forgot_password") }}</a>
        </div>

        <button
            type="submit"
            class="h-10 w-full rounded-[10x] bg-[#1D4ED8] text-[14px] font-semibold text-white hover:bg-[#1E40AF] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40"
        >
            {{ __("login") }}
        </button>
    </form>

    <p class="mt-6 text-center text-[14px] text-[#64748B]">
        Ainda não tem conta?
        <a href="{{ route('register.view') }}" class="font-medium text-[#1D4ED8] hover:underline">{{ __("register") }}</a>
    </p>
@endsection