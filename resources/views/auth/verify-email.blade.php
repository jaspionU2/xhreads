@extends('layouts.guest')

@section('title', 'Verifique seu e-mail — Fórum web-develop')

@section('content')
    <h1 class="text-[20px] font-semibold tracking-tight">Verifique seu e-mail</h1>
    <p class="mt-2 text-[14px] leading-relaxed text-[#64748B]">
        Enviamos um link de verificação para
        <span class="font-medium text-[#0F172A]">{{ auth()->user()->email ?? 'o seu e-mail' }}</span>.
        Clique no link dentro do e-mail para ativar sua conta e começar a participar.
    </p>

    @if (session('message'))
        <p role="status" class="mt-4 rounded-[10px] border border-[#1D4ED8]/30 bg-[#EFF6FF] px-3 py-2 text-[14px] text-[#1D4ED8]">
            {{ session('message') }}
        </p>
    @endif

    <p class="mt-4 text-[14px] text-[#64748B]">
        Não recebeu? Verifique a caixa de spam ou peça um novo link abaixo.
    </p>

    <form method="POST" action="{{ route('verification.send') }}" class="mt-4">
        @csrf
        <button
            type="submit"
            class="h-10 w-full rounded-[10px] bg-[#1D4ED8] text-[14px] font-semibold text-white hover:bg-[#1E40AF] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]/40"
        >
            Reenviar e-mail de verificação
        </button>
    </form>

    <p class="mt-6 text-center text-[14px] text-[#64748B]">
        <a href="/" class="underline hover:text-[#1D4ED8]">← Voltar ao feed</a>
    </p>
@endsection
