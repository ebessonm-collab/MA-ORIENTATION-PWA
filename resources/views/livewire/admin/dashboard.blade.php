<div class="page-wrap space-y-6">
    <x-photo-banner
        image="images/auth-campus.webp"
        alt="Campus scolaire suivi par l'administration"
        eyebrow="Administration"
        title="Tableau de bord Administrateur"
        subtitle="Vue d'ensemble de la plateforme, des catalogues et de l'activité récente."
    />

    <section class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <article class="card p-5"><p class="text-sm text-slate-500">Utilisateurs totaux</p><p class="mt-1 text-2xl font-bold text-navy">{{ $kpis['users'] }}</p><p class="text-xs text-slate-400 mt-1">{{ $roleCounts['eleve'] }} élèves · {{ $roleCounts['parent'] }} parents · {{ $roleCounts['conseiller'] }} conseillers</p></article>
        <article class="card p-5"><p class="text-sm text-slate-500">Élèves actifs</p><p class="mt-1 text-2xl font-bold text-navy">{{ $kpis['students'] }}</p></article>
        <article class="card p-5"><p class="text-sm text-slate-500">Conseillers</p><p class="mt-1 text-2xl font-bold text-navy">{{ $kpis['counselors'] }}</p></article>
        <article class="card p-5"><p class="text-sm text-slate-500">Parents</p><p class="mt-1 text-2xl font-bold text-navy">{{ $kpis['parents'] }}</p></article>
        <article class="card p-5"><p class="text-sm text-slate-500">Établissements</p><p class="mt-1 text-2xl font-bold text-navy">{{ $kpis['establishments'] }}</p></article>
        <article class="card p-5"><p class="text-sm text-slate-500">Formations</p><p class="mt-1 text-2xl font-bold text-navy">{{ $kpis['trainings'] }}</p></article>
        <article class="card p-5"><p class="text-sm text-slate-500">Métiers</p><p class="mt-1 text-2xl font-bold text-navy">{{ $kpis['careers'] }}</p></article>
        <article class="card p-5"><p class="text-sm text-slate-500">Opportunités</p><p class="mt-1 text-2xl font-bold text-navy">{{ $kpis['opportunities'] }}</p></article>
        <article class="card p-5"><p class="text-sm text-slate-500">Expériences CAP PARCOURS</p><p class="mt-1 text-2xl font-bold text-navy">{{ $kpis['experiences'] }}</p><p class="text-xs text-slate-400 mt-1">{{ $kpis['validatedExperiences'] }} validées</p></article>
        <article class="card p-5"><p class="text-sm text-slate-500">Séances d'orientation</p><p class="mt-1 text-2xl font-bold text-navy">{{ $kpis['sessions'] }}</p></article>
    </section>

    <section class="grid lg:grid-cols-2 gap-6">
        <div class="card p-6">
            <h2 class="text-lg font-semibold text-navy mb-4">Accès rapides</h2>
            <div class="grid sm:grid-cols-2 gap-3">
                @foreach($modules as $module)
                    <a href="{{ route($module['route']) }}" class="rounded-xl border border-slate-200 p-4 hover:border-brand/40 transition">
                        <p class="font-medium text-navy">{{ $module['label'] }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $module['hint'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-navy">Activité récente</h2>
                <a href="{{ route('admin.audit') }}" class="text-sm text-brand">Journal d'audit →</a>
            </div>
            @forelse($activity as $log)
                <div class="py-3 border-b border-slate-100 last:border-0">
                    <p class="text-sm font-medium text-navy">{{ $log->action }}</p>
                    <p class="text-xs text-slate-500">{{ $log->user?->name ?? 'Système' }} · {{ $log->created_at->format('d/m/Y H:i') }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">Aucune action d'audit pour le moment.</p>
            @endforelse
        </div>
    </section>
</div>
