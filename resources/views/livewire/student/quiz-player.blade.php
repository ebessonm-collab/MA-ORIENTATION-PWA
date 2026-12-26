<div class="page-wrap max-w-2xl">
    <x-photo-banner
        image="images/feature-metiers.webp"
        alt="Élève se préparant à un quiz d'orientation"
        eyebrow="Quiz"
        title="Quiz d'orientation"
        subtitle="Teste tes connaissances et avance dans ton parcours."
    />
    @if(!$quiz)
        <div class="card p-8 text-center text-slate-500">Aucun quiz disponible.</div>
    @elseif($finished)
        <div class="card p-8 text-center">
            <h2 class="text-2xl font-bold text-navy mb-4">Résultat</h2>
            <p class="text-4xl font-bold text-brand">{{ $score }} / {{ $quiz->questions->count() }}</p>
            <p class="mt-4 text-slate-500">Bravo ! Continue à réviser.</p>
        </div>
    @else
        @php $q = $quiz->questions[$current]; @endphp
        <div class="card p-6">
            <p class="text-sm text-slate-500 mb-2">Question {{ $current + 1 }} / {{ $quiz->questions->count() }}</p>
            <h2 class="text-xl font-semibold text-navy mb-4">{{ $q->question }}</h2>
            <div class="space-y-2">
                @foreach($q->options as $opt)
                    <button wire:click="selectAnswer({{ $current }}, '{{ $opt }}')"
                            class="w-full text-left p-3 rounded-lg border {{ ($answers[$current] ?? '') === $opt ? 'border-blue-500 bg-blue-50' : 'border-slate-200 hover:bg-slate-50' }}">
                        {{ $opt }}
                    </button>
                @endforeach
            </div>
            <div class="mt-6 flex justify-between">
                @if($current > 0)
                    <button wire:click="$set('current', {{ $current - 1 }})" class="text-slate-600">Précédent</button>
                @else
                    <span></span>
                @endif
                @if($current < $quiz->questions->count() - 1)
                    <button wire:click="next" class="btn-primary">Suivant</button>
                @else
                    <button wire:click="finish" class="btn-success">Terminer</button>
                @endif
            </div>
        </div>
    @endif
</div>
