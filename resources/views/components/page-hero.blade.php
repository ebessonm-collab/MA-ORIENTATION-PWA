@props([
    'image',
    'alt',
    'eyebrow' => null,
    'title',
    'subtitle' => null,
])

<section {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-2xl mb-6 shadow-sm min-h-[210px]']) }}>
    <img src="{{ asset($image) }}" alt="{{ $alt }}" class="absolute inset-y-0 right-0 h-full w-full lg:w-[52%] object-cover">
    <div class="absolute inset-0 bg-gradient-to-r from-[#0F2D54] via-[#124680]/95 to-[#124680]/45"></div>
    <div class="relative px-6 py-8 sm:px-8 sm:py-10 text-white">
        <div class="max-w-3xl">
            @if($eyebrow)
                <p class="text-xs font-semibold tracking-[0.18em] text-[#FFF4E6] uppercase">{{ $eyebrow }}</p>
            @endif
            <h1 class="mt-2 text-2xl sm:text-3xl font-bold">{{ $title }}</h1>
            @if($subtitle)
                <p class="mt-2 text-sm sm:text-base text-white/95">{{ $subtitle }}</p>
            @endif
        </div>
        @if(trim($slot) !== '')
            <div class="mt-5 flex flex-wrap gap-2">
                {{ $slot }}
            </div>
        @endif
    </div>
</section>
