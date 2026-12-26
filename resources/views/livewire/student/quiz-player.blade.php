<div class="max-w-2xl mx-auto p-6">
    @if(!$quiz)
        <p>Aucun quiz disponible.</p>
    @elseif($finished)
        <div class="text-center bg-white rounded-xl shadow p-8">
            <h2 class="text-2xl font-bold mb-4">Résultat</h2>
            <p class="text-4xl font-bold text-blue-600">{{ $score }} / {{ $quiz->questions->count() }}</p>
            <p class="mt-4 text-gray-600">Bravo ! Continue à réviser.</p>
        </div>
    @else
        @php $q = $quiz->questions[$current]; @endphp
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500 mb-2">Question {{ $current + 1 }} / {{ $quiz->questions->count() }}</p>
            <h2 class="text-xl font-semibold mb-4">{{ $q->question }}</h2>
            <div class="space-y-2">
                @foreach($q->options as $opt)
                    <button wire:click="selectAnswer({{ $current }}, '{{ $opt }}')"
                            class="w-full text-left p-3 rounded border {{ ($answers[$current] ?? '') === $opt ? 'border-blue-500 bg-blue-50' : 'border-gray-200' }}">
                        {{ $opt }}
                    </button>
                @endforeach
            </div>
            <div class="mt-6 flex justify-between">
                @if($current > 0)
                    <button wire:click="$set('current', {{ $current - 1 }})" class="text-gray-600">Précédent</button>
                @else
                    <span></span>
                @endif
                @if($current < $quiz->questions->count() - 1)
                    <button wire:click="next" class="px-4 py-2 bg-blue-600 text-white rounded">Suivant</button>
                @else
                    <button wire:click="finish" class="px-4 py-2 bg-green-600 text-white rounded">Terminer</button>
                @endif
            </div>
        </div>
    @endif
</div>
