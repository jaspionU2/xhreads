@props(['label', 'href' => '#', 'active' => false, 'count' => null])

<a
    href="{{ $href }}"
    @if($active) aria-current="page" @endif
    class="flex h-10 items-center gap-2 rounded-[6px] px-3 text-[14px] leading-[1.5] {{ $active ? 'bg-[#EFF6FF] font-semibold text-[#1D4ED8]' : 'text-[#0F172A] hover:bg-[#F8FAFC]' }}"
>
    <span class="min-w-0 flex-1 truncate">{{ $label }}</span>
    @if(!is_null($count))
        <span class="rounded-full bg-[#F8FAFC] px-2 py-0.5 text-[12px] text-[#64748B] {{ $active ? 'bg-white' : '' }}">{{ $count }}</span>
    @endif
</a>
