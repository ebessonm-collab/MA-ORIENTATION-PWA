<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-2">Recommandations indicatives</h1>
    <p class="text-sm text-gray-600 mb-6">
        Ces suggestions sont basées sur ton profil actuel. Elles ne constituent pas une décision d’admission ni une garantie.
        Vérifie toujours les conditions officielles auprès des établissements.
    </p>

    @if($lastResult)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <p><strong>Base de la suggestion :</strong></p>
            <ul class="list-disc ml-5 text-sm mt-1">
                <li>Moyenne récente : {{ $average }}/20</li>
                <li>Série : {{ $series ?? 'Non renseignée' }}</li>
                <li>Année : {{ $lastResult->academic_year }}</li>
            </ul>
        </div>
    @else
        <p class="text-gray-500 mb-6">Saisis d'abord tes résultats pour obtenir des recommandations plus précises.</p>
    @endif

    <h2 class="text-xl font-semibold mb-3">Formations potentiellement compatibles</h2>
    <div class="grid md:grid-cols-2 gap-4 mb-8">
        @forelse($formations as $prog)
            <div class="bg-white rounded-xl shadow p-4">
                <h3 class="font-semibold">{{ $prog->name }}</h3>
                <p class="text-sm text-gray-600">{{ $prog->establishment->name }} — {{ $prog->establishment->city }}</p>
                <p class="text-sm mt-1">Niveau : {{ $prog->level }}</p>
                <p class="text-sm text-blue-700 mt-2">
                    Correspondance indicative : moyenne ≥ {{ $prog->min_average ?? '—' }}
                    @if($series) et série {{ $series }} @endif
                </p>
                <p class="text-xs text-gray-500 mt-2">À vérifier auprès de l’établissement (conditions officielles de l’année en cours).</p>
            </div>
        @empty
            <p class="text-gray-500">Aucune formation ne correspond encore aux critères indicatifs. Continue à enrichir ton profil.</p>
        @endforelse
    </div>

    <h2 class="text-xl font-semibold mb-3">Métiers à explorer</h2>
    <div class="space-y-3">
        @foreach($careers as $career)
            <div class="bg-white rounded-xl shadow p-4">
                <h3 class="font-semibold">{{ $career->name }}</h3>
                <p class="text-sm text-gray-700 mt-1">{{ $career->description }}</p>
                <p class="text-xs text-gray-500 mt-2">Suggestion indicative basée sur les métiers fréquents en Côte d’Ivoire.</p>
            </div>
        @endforeach
    </div>
</div>
