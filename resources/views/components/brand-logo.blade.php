@props(['compact' => false, 'light' => false, 'full' => false, 'badge' => false])

<a {{ $attributes->merge(['href' => url('/'), 'class' => 'inline-flex items-center gap-3']) }}>
    @if($full)
        <span class="inline-flex items-center justify-center rounded-2xl bg-white p-2 shadow-sm">
            <img src="{{ asset('images/logo-mao.png') }}" alt="Logo officiel MA-ORIENTATION" class="h-16 w-auto object-contain">
        </span>
    @else
        <span class="inline-flex items-center justify-center {{ $badge || $light ? 'bg-white p-1 rounded-xl shadow-sm' : '' }}">
            <img src="{{ asset('images/logo-mao-mark.png') }}" alt="Emblème MAO, boussole et flèche" class="h-10 w-10 object-contain">
        </span>
        @unless($compact)
            <span class="leading-tight">
                <span class="block font-bold whitespace-nowrap {{ $light ? 'text-white' : 'text-navy' }}">MA-ORIENTATION</span>
                <span class="block text-xs {{ $light ? 'text-slate-300' : 'text-slate-400' }}">Construis ton avenir</span>
            </span>
        @endunless
    @endif
</a>
