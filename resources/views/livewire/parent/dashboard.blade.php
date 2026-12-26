<div class="page-wrap space-y-6">
    <x-photo-banner
        image="images/role-parent-eleve.webp"
        alt="Parent accompagnant son enfant dans son travail scolaire"
        eyebrow="Mon espace parent"
        title="Espace Parent"
        subtitle="Suivez la progression autorisée, le projet d'avenir et les conseils du conseiller."
    />

    @if($pending->isNotEmpty())
        <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-800">
            Une demande de liaison est en attente de validation par un administrateur
            pour : {{ $pending->pluck('name')->join(', ') }}.
        </div>
    @endif

    @if($children->count() > 1)
        <div class="card p-4">
            <p class="text-sm font-medium text-navy mb-3">Enfant suivi</p>
            <div class="flex flex-wrap gap-2">
                @foreach($children as $linkedChild)
                    <button
                        type="button"
                        wire:click="selectChild({{ $linkedChild->id }})"
                        class="px-4 py-2 rounded-lg text-sm font-medium border {{ (int) $selectedChildId === (int) $linkedChild->id ? 'bg-brand text-white border-brand' : 'bg-white text-navy border-slate-200 hover:border-brand' }}"
                    >
                        {{ $linkedChild->name }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    @if(! $child)
        <div class="card p-6 text-slate-600">Aucun élève n'est encore lié à votre compte. Lors de l'inscription, indiquez le matricule de votre enfant pour demander une liaison.</div>
    @else
        <section class="card p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-wider text-accent font-semibold">Profil de l'élève</p>
                    <h2 class="mt-1 text-2xl font-bold text-navy">{{ $child->name }}</h2>
                    <p class="text-sm text-slate-500 mt-1">Matricule : {{ $child->matricule ?? '—' }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <span class="badge bg-accent text-white">{{ $insight['latestResult']->level ?? 'Classe à renseigner' }}</span>
                    <span class="badge-info">Série {{ $insight['latestResult']->series_code ?? '—' }}</span>
                    <span class="badge bg-slate-100 text-slate-700">{{ $child->school_name ?? 'Établissement à renseigner' }}</span>
                </div>
            </div>
        </section>

        <section>
            <h2 class="text-lg font-semibold text-navy mb-4">Progression scolaire autorisée</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <article class="card p-5">
                    <p class="text-sm text-slate-500">Moyenne générale</p>
                    <p class="mt-1 text-2xl font-bold text-navy">{{ $insight['latestResult']?->average !== null ? $insight['latestResult']->average.'/20' : '—' }}</p>
                </article>
                <article class="card p-5">
                    <p class="text-sm text-slate-500">Évolution scolaire</p>
                    <p class="mt-1 text-2xl font-bold text-navy">
                        @if($insight['evolution'] === null)
                            —
                        @else
                            {{ $insight['evolution'] > 0 ? '+' : '' }}{{ $insight['evolution'] }}
                        @endif
                    </p>
                </article>
                <article class="card p-5">
                    <p class="text-sm text-slate-500">Expériences CAP PARCOURS validées</p>
                    <p class="mt-1 text-2xl font-bold text-navy">{{ $insight['validatedExperiences'] }}</p>
                </article>
                <article class="card p-5">
                    <p class="text-sm text-slate-500">Conseiller assigné</p>
                    <p class="mt-1 text-lg font-bold text-navy">{{ $insight['counselor']?->name ?? 'Non affecté' }}</p>
                </article>
            </div>
        </section>

        <section class="grid lg:grid-cols-2 gap-6">
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-navy mb-4">Résultats récents</h2>
                <div class="space-y-3">
                    @forelse($insight['results'] as $result)
                        @php $width = $result->average !== null ? min(100, ((float) $result->average / 20) * 100) : 0; @endphp
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span>{{ $result->academic_year }} — {{ $result->level }} {{ $result->series_code }} — T{{ $result->trimester }}</span>
                                <span class="font-semibold text-brand">{{ $result->average ?? '—' }}/20</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-brand" style="width: {{ $width }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Aucun bulletin saisi pour le moment.</p>
                    @endforelse
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-navy mb-2">Objectif / Projet d'avenir exploré</h2>
                @if($insight['goalCareer'])
                    <p class="text-xl font-bold text-navy">{{ $insight['goalCareer']->name }}</p>
                    <p class="text-sm text-slate-500 mt-1">{{ $insight['goalCareer']->domain }} · {{ $insight['goalCareer']->level_required }}</p>
                    <p class="text-sm text-slate-600 mt-3">{{ $insight['goalCareer']->description }}</p>
                @else
                    <p class="text-sm text-slate-500">Le projet d'orientation apparaîtra dès que des résultats scolaires seront disponibles.</p>
                @endif

                <h3 class="mt-5 mb-2 font-semibold text-navy">Formations recommandées</h3>
                <ul class="space-y-2 text-sm">
                    @forelse($insight['formations'] as $formation)
                        <li class="flex justify-between gap-3 border-b border-slate-100 pb-2">
                            <span>{{ $formation->name }}</span>
                            <span class="text-slate-400">{{ $formation->establishment?->acronym ?? $formation->establishment?->name }}</span>
                        </li>
                    @empty
                        <li class="text-slate-500">Aucune formation recommandée pour le moment.</li>
                    @endforelse
                </ul>

                <h3 class="mt-5 mb-2 font-semibold text-navy">Métiers à explorer</h3>
                <div class="flex flex-wrap gap-2">
                    @forelse($insight['careers'] as $career)
                        <span class="badge-info">{{ $career->name }}</span>
                    @empty
                        <span class="text-sm text-slate-500">Aucun métier recommandé pour le moment.</span>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="grid lg:grid-cols-2 gap-6">
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-navy mb-4">Conseils & notes du conseiller</h2>
                @forelse($insight['parentNotes'] as $note)
                    <article class="border-b border-slate-100 py-3 last:border-0">
                        <p class="text-sm text-slate-700">{{ $note->body }}</p>
                        <p class="text-xs text-slate-400 mt-1">{{ $note->counselor?->name }} · {{ $note->created_at->format('d/m/Y') }}</p>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">Aucun conseil partagé pour le moment.</p>
                @endforelse
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-navy mb-4">Séances d'orientation</h2>
                @forelse($insight['sessions'] as $session)
                    <div class="flex items-start justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                        <div>
                            <p class="font-medium text-navy">{{ $session->subject }}</p>
                            <p class="text-xs text-slate-500">{{ $session->scheduled_at->format('d/m/Y H:i') }} · {{ $session->counselor?->name }}</p>
                        </div>
                        <span class="{{ $session->statusBadgeClass() }}">{{ $session->statusLabel() }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Aucune séance planifiée pour le moment.</p>
                @endforelse
            </div>
        </section>
    @endif
</div>
