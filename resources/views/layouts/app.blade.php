<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MA-ORIENTATION</title>

    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1d4ed8">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="MA-ORIENTATION">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 font-sans antialiased">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col gap-3 md:flex-row md:justify-between md:items-center">
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="text-xl font-bold text-blue-700">MA-ORIENTATION</a>
            <div class="flex flex-wrap gap-3 text-sm items-center">
                @auth
                    @if(auth()->user()->hasRole('eleve'))
                        <a href="{{ route('student.dashboard') }}" class="text-gray-600 hover:text-blue-600">Tableau de bord</a>
                        <a href="{{ route('student.results') }}" class="text-gray-600 hover:text-blue-600">Résultats</a>
                        <a href="{{ route('student.cap-parcours') }}" class="text-gray-600 hover:text-blue-600">CAP PARCOURS</a>
                        <a href="{{ route('student.progression') }}" class="text-gray-600 hover:text-blue-600">Progression</a>
                        <a href="{{ route('student.recommendations') }}" class="text-gray-600 hover:text-blue-600">Recommandations</a>
                        <a href="{{ route('student.quiz') }}" class="text-gray-600 hover:text-blue-600">Quiz</a>
                        <a href="{{ route('student.establishments') }}" class="text-gray-600 hover:text-blue-600">Établissements</a>
                        <a href="{{ route('student.resources') }}" class="text-gray-600 hover:text-blue-600">Ressources</a>
                    @endif
                    @if(auth()->user()->hasRole('conseiller'))
                        <a href="{{ route('counselor.validation') }}" class="text-gray-600 hover:text-blue-600">Validations</a>
                    @endif
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.users') }}" class="text-gray-600 hover:text-blue-600">Utilisateurs</a>
                        <a href="{{ route('admin.resources') }}" class="text-gray-600 hover:text-blue-600">Ressources</a>
                        <a href="{{ route('admin.parent-links') }}" class="text-gray-600 hover:text-blue-600">Liaisons</a>
                        <a href="{{ route('admin.assignments') }}" class="text-gray-600 hover:text-blue-600">Affectations</a>
                        <a href="{{ route('admin.audit') }}" class="text-gray-600 hover:text-blue-600">Audit</a>
                    @endif
                    @if(auth()->user()->hasRole('parent'))
                        <a href="{{ route('parent.dashboard') }}" class="text-gray-600 hover:text-blue-600">Tableau de bord</a>
                        <a href="{{ route('parent.notifications') }}" class="text-gray-600 hover:text-blue-600">Alertes</a>
                    @endif
                    <span class="text-gray-400">|</span>
                    <span class="text-gray-700">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-blue-600">Connexion</a>
                    <a href="{{ route('register') }}" class="text-blue-600 font-medium">Créer un compte</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="py-8">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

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
