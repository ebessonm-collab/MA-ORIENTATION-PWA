<div class="page-wrap">
    <x-photo-banner
        image="images/feature-metiers.webp"
        alt="Professionnel explorant des pistes de métiers et de formations"
        eyebrow="Métiers et formations"
        title="Recommandations indicatives"
        subtitle="Ces suggestions sont basées sur ton profil actuel. Elles ne constituent pas une décision d’admission ni une garantie. Vérifie toujours les conditions officielles auprès des établissements."
    />

    @if($lastResult)
        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 mb-6">
            <p class="font-medium text-navy">Base de la suggestion :</p>
            <ul class="list-disc ml-5 text-sm mt-1 text-slate-600">
                <li>Moyenne récente : {{ $average }}/20</li>
                <li>Série : {{ $series ?? 'Non renseignée' }}</li>
                <li>Année : {{ $lastResult->academic_year }}</li>
            </ul>
        </div>
    @else
        <p class="text-slate-500 mb-6">Saisis d'abord tes résultats pour obtenir des recommandations plus précises.</p>
    @endif

    <h2 class="text-xl font-semibold text-navy mb-3">Formations potentiellement compatibles</h2>
    <div class="grid md:grid-cols-2 gap-4 mb-8">
        @forelse($formations as $prog)
            <div class="card p-5">
                <h3 class="font-semibold text-navy">{{ $prog->name }}</h3>
                <p class="text-sm text-slate-500">{{ $prog->establishment->name }} — {{ $prog->establishment->city }}</p>
                <p class="text-sm mt-1">Niveau : {{ $prog->level }}</p>
                <p class="text-sm text-brand mt-2">
                    Correspondance indicative : moyenne ≥ {{ $prog->min_average ?? '—' }}
                    @if($series) et série {{ $series }} @endif
                </p>
                <p class="text-xs text-slate-400 mt-2">À vérifier auprès de l’établissement (conditions officielles de l’année en cours).</p>
            </div>
        @empty
            <p class="text-slate-500">Aucune formation ne correspond encore aux critères indicatifs. Continue à enrichir ton profil.</p>
        @endforelse
    </div>

    <h2 class="text-xl font-semibold text-navy mb-3">Métiers à explorer</h2>
    <div class="space-y-3">
        @foreach($careers as $career)
            <div class="card p-5">
                <h3 class="font-semibold text-navy">{{ $career->name }}</h3>
                <p class="text-sm text-slate-600 mt-1">{{ $career->description }}</p>
                <p class="text-xs text-slate-400 mt-2">Suggestion indicative basée sur les métiers fréquents en Côte d’Ivoire.</p>
            </div>
        @endforeach
    </div>
</div>
