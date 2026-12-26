<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Tableau de bord Élève</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <a href="{{ route('student.results') }}" class="block p-6 bg-blue-50 rounded-xl hover:bg-blue-100 transition">
            <h2 class="text-xl font-semibold text-blue-800">Mes résultats</h2>
            <p class="text-gray-600 mt-2">Ajouter ou consulter mes notes</p>
        </a>
        <a href="{{ route('student.cap-parcours') }}" class="block p-6 bg-green-50 rounded-xl hover:bg-green-100 transition">
            <h2 class="text-xl font-semibold text-green-800">CAP PARCOURS</h2>
            <p class="text-gray-600 mt-2">Mes expériences et compétences</p>
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Derniers bulletins</h2>
        @forelse($results as $result)
            <div class="flex justify-between py-3 border-b">
                <div>
                    <span class="font-medium">{{ $result->academic_year }}</span> —
                    {{ $result->level }} {{ $result->series_code }} —
                    Trimestre {{ $result->trimester }}
                </div>
                <div class="font-bold text-blue-700">{{ $result->average ?? '—' }}/20</div>
            </div>
        @empty
            <p class="text-gray-500">Aucun bulletin pour le moment.</p>
        @endforelse
    </div>
</div>
