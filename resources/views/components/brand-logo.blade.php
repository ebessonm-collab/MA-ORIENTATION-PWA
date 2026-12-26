@props(['compact' => false, 'light' => false])

<a {{ $attributes->merge(['href' => url('/'), 'class' => 'inline-flex items-center gap-3']) }}>
    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#2563EB] text-white font-bold tracking-tight">MA</span>
    @unless($compact)
        <span class="leading-tight">
            <span class="block font-bold whitespace-nowrap {{ $light ? 'text-white' : 'text-[#142B4A]' }}">MA-ORIENTATION</span>
            <span class="block text-xs {{ $light ? 'text-slate-300' : 'text-slate-400' }}">Construis ton avenir</span>
        </span>
    @endunless
</a>
