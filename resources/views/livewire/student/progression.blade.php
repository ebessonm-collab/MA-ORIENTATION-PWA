<div class="page-wrap">
    <x-photo-banner
        image="images/feature-suivi-scolaire.webp"
        alt="Élève motivé suivant sa progression scolaire"
        eyebrow="Progression"
        title="Ma progression"
        subtitle="Tes points et badges se débloquent au fil du parcours."
    />

    <div class="card p-6 mb-6 flex items-center justify-between">
        <div>
            <p class="text-sm text-slate-500">Total des points</p>
            <p class="text-3xl font-bold text-brand">{{ $totalPoints }} points</p>
        </div>
        <div class="h-12 w-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 21h8M12 17v4M7 4h10v5a5 5 0 01-10 0V4z"/></svg>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
        @foreach($badges as $badge)
            <div class="card p-5 {{ in_array($badge->id, $earned) ? 'border-amber-200 bg-amber-50/40' : '' }}">
                <div class="text-2xl mb-2">{{ $badge->icon ?? '🏅' }}</div>
                <h3 class="font-semibold text-navy">{{ $badge->name }}</h3>
                <p class="text-sm text-slate-500 mt-1">{{ $badge->description }}</p>
                @if(in_array($badge->id, $earned))
                    <span class="badge-success mt-3">Obtenu</span>
                @else
                    <span class="badge-warning mt-3">{{ $badge->points_required }} pts requis</span>
                @endif
            </div>
        @endforeach
    </div>
</div>
