<div class="page-wrap space-y-6">
    <section class="relative overflow-hidden rounded-2xl shadow-sm min-h-[220px]">
        <img src="{{ asset('images/auth-campus.webp') }}" alt="Élèves en uniforme sur le campus de leur établissement" class="absolute inset-y-0 right-0 h-full w-full lg:w-1/2 object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0F2D54] via-[#124680]/94 to-[#124680]/55"></div>
        <div class="relative grid lg:grid-cols-2 gap-6 items-center p-6 sm:p-8">
            <div class="text-white">
                <p class="text-xs font-semibold tracking-[0.18em] text-[#FFF4E6] uppercase">Mon espace élève</p>
                <h1 class="mt-2 text-3xl font-bold">Bonjour, {{ auth()->user()->name }} !</h1>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="badge bg-accent text-white">{{ $latestResult->level ?? 'Classe à renseigner' }}</span>
                    <span class="badge bg-white/15 text-white border border-white/20">Série {{ $latestResult->series_code ?? '—' }}</span>
                    <span class="badge bg-white/15 text-white border border-white/20">{{ $latestResult->academic_year ?? 'Année en cours' }}</span>
                </div>
            </div>
            <div class="hidden lg:block"></div>
        </div>
    </section>

    <section>
        <h2 class="text-lg font-semibold text-navy mb-4">Mon parcours en un coup d'œil</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <article class="card p-5">
                <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15l3-4 3 2 4-6"/></svg>
                </div>
                <p class="text-sm text-slate-500">Moyenne générale</p>
                <p class="mt-1 text-2xl font-bold text-navy">{{ $latestResult?->average !== null ? $latestResult->average.'/20' : '—' }}</p>
            </article>
            <article class="card p-5">
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <p class="text-sm text-slate-500">Évolution / Progression</p>
                <p class="mt-1 text-2xl font-bold text-navy">
                    @if($evolution === null)
                        —
                    @else
                        {{ $evolution > 0 ? '+' : '' }}{{ $evolution }}
                    @endif
                </p>
            </article>
            <article class="card p-5">
                <div class="h-10 w-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15l-3.5 2 1-4-3-2.6 4.1-.3L12 6.5l1.4 3.6 4.1.3-3 2.6 1 4z"/></svg>
                </div>
                <p class="text-sm text-slate-500">Compétences / Points</p>
                <p class="mt-1 text-2xl font-bold text-navy">{{ $totalPoints }} pts</p>
                <p class="text-xs text-slate-400 mt-1">{{ $skillsCount }} compétence{{ $skillsCount > 1 ? 's' : '' }}</p>
            </article>
            <article class="card p-5">
                <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 21h8M12 17v4M7 4h10v5a5 5 0 01-10 0V4z"/></svg>
                </div>
                <p class="text-sm text-slate-500">Expériences / Badges</p>
                <p class="mt-1 text-2xl font-bold text-navy">{{ $experienceCount }} / {{ $badgeCount }}</p>
            </article>
        </div>
    </section>

    <section>
        <h2 class="text-lg font-semibold text-navy mb-4">Explorer le catalogue Côte d'Ivoire</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <a href="{{ route('student.establishments') }}" class="card p-5 hover:border-brand/40 transition">
                <p class="text-sm text-slate-500">Établissements</p>
                <p class="mt-1 text-2xl font-bold text-navy">{{ $establishmentCount }}</p>
                <p class="text-xs text-slate-400 mt-1">Universités et grandes écoles</p>
            </a>
            <a href="{{ route('student.recommendations') }}" class="card p-5 hover:border-brand/40 transition">
                <p class="text-sm text-slate-500">Formations</p>
                <p class="mt-1 text-2xl font-bold text-navy">{{ $programCount }}</p>
                <p class="text-xs text-slate-400 mt-1">Filières liées aux établissements</p>
            </a>
            <a href="{{ route('student.recommendations') }}" class="card p-5 hover:border-brand/40 transition">
                <p class="text-sm text-slate-500">Métiers</p>
                <p class="mt-1 text-2xl font-bold text-navy">{{ $careerCount }}</p>
                <p class="text-xs text-slate-400 mt-1">Pistes professionnelles à explorer</p>
            </a>
            <a href="{{ route('student.resources') }}" class="card p-5 hover:border-brand/40 transition">
                <p class="text-sm text-slate-500">Opportunités</p>
                <p class="mt-1 text-2xl font-bold text-navy">{{ $opportunityCount }}</p>
                <p class="text-xs text-slate-400 mt-1">Concours, bourses et ressources</p>
            </a>
        </div>
    </section>

    <section class="grid lg:grid-cols-2 gap-6">
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-navy">Évolution scolaire</h2>
                <a href="{{ route('student.results') }}" class="text-sm text-brand">Ajouter un bulletin →</a>
            </div>
            @forelse($results as $result)
                <div class="flex justify-between py-3 border-b border-slate-100 last:border-0">
                    <div>
                        <span class="font-medium text-navy">{{ $result->academic_year }}</span>
                        <span class="text-slate-500"> — {{ $result->level }} {{ $result->series_code }} — Trimestre {{ $result->trimester }}</span>
                    </div>
                    <div class="font-bold text-brand">{{ $result->average ?? '—' }}/20</div>
                </div>
            @empty
                <p class="text-slate-500">Aucun bulletin pour le moment.</p>
            @endforelse

            <h3 class="mt-6 mb-3 font-semibold text-navy">Dernières expériences</h3>
            @forelse($experiences as $experience)
                <div class="flex items-center justify-between py-2">
                    <span class="text-sm text-slate-700">{{ $experience->title }}</span>
                    <span class="{{ $experience->status === 'validated' ? 'badge-success' : ($experience->status === 'rejected' ? 'badge-danger' : 'badge-warning') }}">
                        {{ $experience->status === 'validated' ? 'Validée' : ($experience->status === 'rejected' ? 'Rejetée' : 'En attente') }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-slate-500">Aucune expérience CAP PARCOURS pour le moment.</p>
            @endforelse
        </div>

        <div class="card p-6">
            <h2 class="text-lg font-semibold text-navy mb-4">Mes prochaines étapes</h2>
            <ul class="space-y-3">
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 h-5 w-5 rounded-full {{ $results->isNotEmpty() ? 'bg-emerald-500' : 'bg-slate-200' }} text-white text-xs flex items-center justify-center">{{ $results->isNotEmpty() ? '✓' : '1' }}</span>
                    <div>
                        <a href="{{ route('student.results') }}" class="font-medium text-navy hover:text-brand">Saisir mes résultats scolaires</a>
                        <p class="text-sm text-slate-500">Ajoute ton dernier bulletin pour suivre ta moyenne.</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 h-5 w-5 rounded-full {{ $experienceCount > 0 ? 'bg-emerald-500' : 'bg-slate-200' }} text-white text-xs flex items-center justify-center">{{ $experienceCount > 0 ? '✓' : '2' }}</span>
                    <div>
                        <a href="{{ route('student.cap-parcours') }}" class="font-medium text-navy hover:text-brand">Enrichir mon CAP PARCOURS</a>
                        <p class="text-sm text-slate-500">Ajoute une expérience et les compétences mobilisées.</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 h-5 w-5 rounded-full bg-slate-200 text-slate-600 text-xs flex items-center justify-center">3</span>
                    <div>
                        <a href="{{ route('student.recommendations') }}" class="font-medium text-navy hover:text-brand">Explorer métiers et formations</a>
                        <p class="text-sm text-slate-500">Consulte les recommandations indicatives liées à ton profil.</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 h-5 w-5 rounded-full {{ $validatedExperiences > 0 ? 'bg-emerald-500' : 'bg-slate-200' }} text-white text-xs flex items-center justify-center">{{ $validatedExperiences > 0 ? '✓' : '4' }}</span>
                    <div>
                        <a href="{{ route('student.progression') }}" class="font-medium text-navy hover:text-brand">Suivre mes badges et points</a>
                        <p class="text-sm text-slate-500">Visualise ta progression et les badges déjà obtenus.</p>
                    </div>
                </li>
            </ul>
        </div>
    </section>
</div>
