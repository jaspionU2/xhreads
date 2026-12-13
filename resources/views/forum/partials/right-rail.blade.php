{{-- Rail direita estática nesta fase: sem queries de Top Users / Active Topics / Members (ver plano). --}}
<aside aria-label="Contexto do fórum" class="flex flex-col gap-4">
    <section class="rounded-[10px] border border-[#E2E8F0] bg-white p-4" aria-labelledby="rail-cta-title">
        <h2 id="rail-cta-title" class="text-[16px] font-semibold leading-[1.4]">Participe da conversa</h2>
        <p class="mt-1 text-[14px] leading-[1.5] text-[#64748B]">Compartilhe uma dúvida ou novidade com a comunidade.</p>
        <button type="button" data-open-create-post class="mt-3 flex h-10 w-full items-center justify-center rounded-[10px] bg-[#1D4ED8] px-4 text-[14px] font-semibold text-white hover:bg-[#1E40AF]">
            Criar post
        </button>
    </section>

    <section class="rounded-[10px] border border-[#E2E8F0] bg-white p-4" aria-labelledby="rail-top-users">
        <h2 id="rail-top-users" class="text-[16px] font-semibold leading-[1.4]">Top Users</h2>
        <ul class="mt-2 flex flex-col gap-2 text-[12px] leading-[1.4] text-[#64748B]">
            <li class="flex items-center gap-2">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-[#E2E8F0] font-semibold text-[#0F172A]" aria-hidden="true">A</span>
                <span class="truncate">Ana Souza</span>
            </li>
            <li class="flex items-center gap-2">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-[#E2E8F0] font-semibold text-[#0F172A]" aria-hidden="true">R</span>
                <span class="truncate">Rafael Lima</span>
            </li>
            <li class="flex items-center gap-2">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-[#E2E8F0] font-semibold text-[#0F172A]" aria-hidden="true">L</span>
                <span class="truncate">Lina Costa</span>
            </li>
        </ul>
    </section>

    <section class="rounded-[10px] border border-[#E2E8F0] bg-white p-4" aria-labelledby="rail-topics">
        <h2 id="rail-topics" class="text-[16px] font-semibold leading-[1.4]">Active Topics</h2>
        <ul class="mt-2 flex flex-col gap-2 text-[12px] leading-[1.4] text-[#64748B]">
            <li><span class="font-medium text-[#0F172A]">#jobs</span> · 12 threads</li>
            <li><span class="font-medium text-[#0F172A]">#javascript</span> · 8 threads</li>
            <li><span class="font-medium text-[#0F172A]">#laravel</span> · 5 threads</li>
        </ul>
    </section>

    <section class="rounded-[10px] border border-[#E2E8F0] bg-white p-4" aria-labelledby="rail-about">
        <h2 id="rail-about" class="text-[16px] font-semibold leading-[1.4]">About</h2>
        <p class="mt-1 text-[14px] leading-[1.5] text-[#64748B]">Comunidade web-develop: dúvidas, vagas e novidades de desenvolvimento web.</p>
        <p class="mt-2 text-[12px] leading-[1.4] text-[#64748B]">Membros online agora</p>
    </section>
</aside>
