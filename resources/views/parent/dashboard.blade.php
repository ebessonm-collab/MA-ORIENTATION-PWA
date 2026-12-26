@extends('layouts.app')

@section('content')
@php
    $children = auth()->user()->children()->wherePivot('status', 'validee')->get();
    $pending = auth()->user()->children()->wherePivot('status', 'en_attente')->get();
@endphp
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Espace Parent</h1>

    @if($pending->isNotEmpty())
        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800">
            Une demande de liaison est en attente de validation par un administrateur
            pour : {{ $pending->pluck('name')->join(', ') }}.
        </div>
    @endif

    @forelse($children as $child)
        <div class="bg-white rounded-xl shadow p-6 mb-4">
            <h2 class="text-lg font-semibold">{{ $child->name }}</h2>
            <p class="text-sm text-gray-500 mb-4">Matricule : {{ $child->matricule ?? '—' }}</p>

            @php
                $results = \App\Models\AcademicResult::where('user_id', $child->id)
                    ->orderByDesc('academic_year')
                    ->orderByDesc('trimester')
                    ->take(5)
                    ->get();
            @endphp

            <h3 class="font-medium mb-2">Derniers bulletins</h3>
            @forelse($results as $result)
                <div class="flex justify-between py-2 border-b text-sm">
                    <span>{{ $result->academic_year }} — {{ $result->level }} {{ $result->series_code }} — Trimestre {{ $result->trimester }}</span>
                    <span class="font-semibold text-blue-700">{{ $result->average ?? '—' }}/20</span>
                </div>
            @empty
                <p class="text-gray-500 text-sm">Aucun bulletin saisi pour le moment.</p>
            @endforelse
        </div>
    @empty
        <p class="text-gray-600">Aucun élève n’est encore lié à votre compte. Lors de l’inscription, indiquez le matricule de votre enfant pour demander une liaison.</p>
    @endforelse
</div>
@endsection
