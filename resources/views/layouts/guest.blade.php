<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Fórum — web-develop')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] font-sans min-h-screen antialiased">
    <main class="mx-auto flex min-h-screen w-full max-w-md flex-col justify-center px-4 py-10">
        <a href="/" class="mb-6 text-center text-[22px] font-semibold tracking-tight">
            Fórum <span class="text-[#1D4ED8]">web-develop</span>
        </a>

        <section class="rounded-[10px] border border-[#E2E8F0] bg-white p-6 shadow-sm sm:p-8">
            @yield('content')
        </section>

        <p class="mt-6 text-center text-[12px] text-[#64748B]">
            <a href="/" class="underline hover:text-[#1D4ED8]">← Voltar ao feed</a>
        </p>
    </main>
</body>
</html>