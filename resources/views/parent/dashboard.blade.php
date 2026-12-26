@extends('layouts.app')

@section('content')
@php
    $children = auth()->user()->children()->wherePivot('status', 'validee')->get();
    $pending = auth()->user()->children()->wherePivot('status', 'en_attente')->get();
@endphp
<div class="page-wrap">
    <div class="mb-6">
        <p class="text-xs font-semibold tracking-[0.18em] text-blue-600 uppercase">Mon espace parent</p>
        <h1 class="page-title">Espace Parent</h1>
        <p class="page-subtitle">Suivez les bulletins de votre enfant et les alertes du parcours.</p>
    </div>

    @if($pending->isNotEmpty())
        <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-800">
            Une demande de liaison est en attente de validation par un administrateur
            pour : {{ $pending->pluck('name')->join(', ') }}.
        </div>
    @endif

    @forelse($children as $child)
        <div class="card p-6 mb-4">
            <h2 class="text-lg font-semibold text-navy">{{ $child->name }}</h2>
            <p class="text-sm text-slate-500 mb-4">Matricule : {{ $child->matricule ?? '—' }}</p>

            @php
                $results = \App\Models\AcademicResult::where('user_id', $child->id)
                    ->orderByDesc('academic_year')
                    ->orderByDesc('trimester')
                    ->take(5)
                    ->get();
            @endphp

            <h3 class="font-medium text-navy mb-2">Derniers bulletins</h3>
            @forelse($results as $result)
                <div class="flex justify-between py-2 border-b border-slate-100 text-sm">
                    <span>{{ $result->academic_year }} — {{ $result->level }} {{ $result->series_code }} — Trimestre {{ $result->trimester }}</span>
                    <span class="font-semibold text-brand">{{ $result->average ?? '—' }}/20</span>
                </div>
            @empty
                <p class="text-slate-500 text-sm">Aucun bulletin saisi pour le moment.</p>
            @endforelse
        </div>
    @empty
        <div class="card p-6 text-slate-600">Aucun élève n’est encore lié à votre compte. Lors de l’inscription, indiquez le matricule de votre enfant pour demander une liaison.</div>
    @endforelse
</div>
@endsection
