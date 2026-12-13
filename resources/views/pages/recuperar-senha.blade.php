@extends('layouts.guest')

@section('title', 'Recuperar senha')

@section('content')
    {{-- TODO(auth): apontar o form para a rota real de recuperação quando o backend existir. --}}
    <h1 class="text-[20px] font-semibold tracking-tight">{{ __('forgot_password') }}</h1>
    <p class="mt-1 text-[14px] text-[#64748B]">Informe seu e-mail para receber o link de redefinição.</p>

    @if (session('status'))
        <p role="status" class="mt-4 rounded-[10px] border border-[#1D4ED8]/30 bg-[#EFF6FF] px-3 py-2 text-[14px] text-[#1D4ED8]">
            {{ session('status') }}
        </p>
    @endif

    <form method="POST" action="/recovery-password" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="recovery-email" class="mb-1 block text-[14px] font-medium">{{ __("email") }}</label>
            <input
                id="recovery-email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                placeholder="voce@exemplo.com"
                @error('email') aria-invalid="true" aria-describedby="recovery-email-error" @enderror
                class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-white px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/20"
            >
            @error('email')
                <p id="recovery-email-error" role="alert" class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="h-10 w-full rounded-[10px] bg-[#1D4ED8] text-[14px] font-semibold text-white hover:bg-[#1E40AF] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40"
        >
            {{ __('forgot_password') }}
        </button>
    </form>

    <p class="mt-6 text-center text-[14px] text-[#64748B]">
        Lembrou a senha?
        <a href="{{ route('login') }}" class="font-medium text-[#1D4ED8] hover:underline">{{ __('login') }}</a>
    </p>
@endsection