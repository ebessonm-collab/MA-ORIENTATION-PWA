<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'MA-ORIENTATION' }}</title>

    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#124680">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="MA-ORIENTATION">
    <link rel="icon" type="image/png" href="/images/logo-mao-mark.png">
    <link rel="icon" href="/favicon.ico">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
@php
    $user = auth()->user();
    $role = $user?->roles->first()?->name;
    $roleLabels = [
        'eleve' => 'Élève',
        'parent' => 'Parent',
        'conseiller' => 'Conseiller',
        'admin' => 'Admin',
    ];
    $roleLabel = $roleLabels[$role] ?? 'Utilisateur';
@endphp
<body class="bg-[#F5F7FB] font-sans antialiased text-slate-700" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen lg:flex">
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-30 bg-navy/50 lg:hidden" @click="sidebarOpen = false"></div>

        <aside
            class="fixed inset-y-0 left-0 z-40 w-72 h-screen bg-gradient-to-b from-[#0F2D54] to-[#124680] text-slate-300 flex flex-col transform transition-transform duration-200 lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        >
            <div class="px-5 py-5 border-b border-white/10">
                <x-brand-logo light badge />
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
                @if($user?->hasRole('eleve'))
                    <div>
                        <p class="px-3 mb-2 text-[11px] uppercase tracking-wider text-slate-400">Espace élève</p>
                        <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10"/></svg>
                            Tableau de bord
                        </a>
                        <a href="{{ route('student.results') }}" class="nav-link {{ request()->routeIs('student.results') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15l3-4 3 2 4-6"/></svg>
                            Résultats / Mon suivi scolaire
                        </a>
                        <a href="{{ route('student.progression') }}" class="nav-link {{ request()->routeIs('student.progression') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            Progression
                        </a>
                        <a href="{{ route('student.recommendations') }}" class="nav-link {{ request()->routeIs('student.recommendations') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l2.2 6.6H21l-5.4 4 2.1 6.4L12 16.8 6.3 20l2.1-6.4L3 9.6h6.8z"/></svg>
                            Recommandations
                        </a>
                        <a href="{{ route('student.quiz') }}" class="nav-link {{ request()->routeIs('student.quiz') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h8M8 14h5M5 5h14v14H5z"/></svg>
                            Quiz
                        </a>
                        <a href="{{ route('student.establishments') }}" class="nav-link {{ request()->routeIs('student.establishments') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V8l7-4 7 4v13M9 21v-6h6v6"/></svg>
                            Établissements
                        </a>
                        <a href="{{ route('student.resources') }}" class="nav-link {{ request()->routeIs('student.resources') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19.5A2.5 2.5 0 016.5 17H20M4 4.5A2.5 2.5 0 016.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15z"/></svg>
                            Ressources
                        </a>
                    </div>

                    <a href="{{ route('student.cap-parcours') }}" class="block mx-1 rounded-xl bg-[#E5F8F7] text-[#124680] p-4 hover:bg-[#d7f3f1] transition">
                        <p class="text-[11px] uppercase tracking-wider font-semibold text-teal-700">Passeport de compétences</p>
                        <p class="mt-1 font-bold">CAP PARCOURS</p>
                        <p class="mt-1 text-xs text-slate-600">Expériences, compétences et validations.</p>
                    </a>
                @endif

                @if($user?->hasRole('parent'))
                    <div>
                        <p class="px-3 mb-2 text-[11px] uppercase tracking-wider text-slate-400">Espace parent</p>
                        <a href="{{ route('parent.dashboard') }}" class="nav-link {{ request()->routeIs('parent.dashboard') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l9-9 9 9M5 10v10h14V10"/></svg>
                            Tableau de bord
                        </a>
                        <a href="{{ route('parent.notifications') }}" class="nav-link {{ request()->routeIs('parent.notifications') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/></svg>
                            Alertes & notifications
                        </a>
                    </div>
                @endif

                @if($user?->hasRole('conseiller'))
                    <div>
                        <p class="px-3 mb-2 text-[11px] uppercase tracking-wider text-slate-400">Espace conseiller</p>
                        <a href="{{ route('counselor.dashboard') }}" class="nav-link {{ request()->routeIs('counselor.dashboard') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10"/></svg>
                            Tableau de bord
                        </a>
                        <a href="{{ route('counselor.students') }}" class="nav-link {{ request()->routeIs('counselor.students') || request()->routeIs('counselor.student') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 21v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2M16 3.1a4 4 0 010 7.8M21 21v-2a4 4 0 00-3-3.9M9 11a4 4 0 100-8 4 4 0 000 8z"/></svg>
                            Mes élèves
                        </a>
                        <a href="{{ route('counselor.sessions') }}" class="nav-link {{ request()->routeIs('counselor.sessions') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Séances d'orientation
                        </a>
                        <a href="{{ route('counselor.validation') }}" class="nav-link {{ request()->routeIs('counselor.validation') || request()->routeIs('counselor.validations') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Vérifier les expériences
                        </a>
                    </div>
                @endif

                @if($user?->hasRole('admin'))
                    <div>
                        <p class="px-3 mb-2 text-[11px] uppercase tracking-wider text-slate-400">Administration</p>
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10"/></svg>
                            Tableau de bord
                        </a>
                        <a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 21v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2M16 3.1a4 4 0 010 7.8M21 21v-2a4 4 0 00-3-3.9M9 11a4 4 0 100-8 4 4 0 000 8z"/></svg>
                            Utilisateurs
                        </a>
                        <a href="{{ route('admin.establishments') }}" class="nav-link {{ request()->routeIs('admin.establishments') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V8l7-4 7 4v13M9 21v-6h6v6"/></svg>
                            Établissements
                        </a>
                        <a href="{{ route('admin.formations') }}" class="nav-link {{ request()->routeIs('admin.formations') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5zM12 14l6.16-3.422A12.083 12.083 0 0121 12.5c0 3.866-4.03 7-9 7s-9-3.134-9-7c0-.538.214-1.055.84-1.922L12 14z"/></svg>
                            Formations
                        </a>
                        <a href="{{ route('admin.careers') }}" class="nav-link {{ request()->routeIs('admin.careers') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Métiers
                        </a>
                        <a href="{{ route('admin.resources') }}" class="nav-link {{ request()->routeIs('admin.resources') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19.5A2.5 2.5 0 016.5 17H20M4 4.5A2.5 2.5 0 016.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15z"/></svg>
                            Ressources & opportunités
                        </a>
                        <a href="{{ route('admin.parent-links') }}" class="nav-link {{ request()->routeIs('admin.parent-links') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.8 10.2a4 4 0 010 5.6l-2 2a4 4 0 11-5.6-5.6l1.1-1.1m4.9-.2a4 4 0 010-5.6l2-2a4 4 0 115.6 5.6l-1.1 1.1"/></svg>
                            Liaisons parents-élèves
                        </a>
                        <a href="{{ route('admin.assignments') }}" class="nav-link {{ request()->routeIs('admin.assignments') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM22 11h-6"/></svg>
                            Affectations conseillers
                        </a>
                        <a href="{{ route('admin.audit') }}" class="nav-link {{ request()->routeIs('admin.audit') ? 'nav-link-active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Journal d'audit
                        </a>
                    </div>
                @endif
            </nav>

            <div class="p-4 border-t border-white/10">
                <div class="flex items-center gap-3 mb-3">
                    <div class="h-10 w-10 rounded-full bg-white/10 flex items-center justify-center text-white font-semibold">
                        {{ mb_strtoupper(mb_substr($user?->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ $user?->name }}</p>
                        <p class="text-xs text-slate-300">{{ $roleLabel }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left nav-link text-rose-300 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/></svg>
                        Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col lg:pl-72">
            <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-200/80">
                <div class="flex items-center justify-between px-4 sm:px-6 py-3">
                    <div class="flex items-center gap-3">
                        <button type="button" class="lg:hidden p-2 rounded-lg border border-slate-200 text-navy" @click="sidebarOpen = true" aria-label="Ouvrir le menu">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <a href="{{ url('/') }}" class="lg:hidden inline-flex items-center justify-center bg-white p-1 rounded-xl shadow-sm border border-slate-100">
                            <img src="{{ asset('images/logo-mao-mark.png') }}" alt="Emblème MAO" class="h-8 w-8 object-contain">
                        </a>
                        <div>
                            <p class="text-sm font-semibold text-navy">{{ $user?->name }}</p>
                            <p class="text-xs text-slate-500 lg:hidden">{{ $roleLabel }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="badge-info">{{ $roleLabel }}</span>
                        <a href="{{ url('/') }}" class="hidden sm:inline text-sm text-slate-500 hover:text-brand">Accueil public</a>
                    </div>
                </div>
            </header>

            <main class="flex-1">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>

    <style>[x-cloak]{display:none !important;}</style>
    @livewireScripts
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('SW registered'))
                    .catch(err => console.log('SW registration failed'));
            });
        }
    </script>
</body>
</html>
