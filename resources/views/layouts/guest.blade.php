<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'MA-ORIENTATION' }}</title>

    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2563EB">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="MA-ORIENTATION">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-[#F5F7FB] font-sans antialiased text-slate-700">
    <div class="min-h-screen grid lg:grid-cols-2">
        <aside class="hidden lg:flex flex-col justify-between bg-[#142B4A] text-white p-10 xl:p-14">
            <x-brand-logo light />
            <div class="max-w-md">
                <p class="text-sm uppercase tracking-[0.2em] text-blue-200 mb-4">Côte d'Ivoire</p>
                <h1 class="text-4xl font-bold leading-tight">Ton avenir se construit étape par étape.</h1>
                <p class="mt-4 text-slate-300 leading-relaxed">
                    Suivi scolaire, métiers, formations et passeport CAP PARCOURS pour les élèves de la 3ème à la Terminale, leurs parents et leurs conseillers.
                </p>
            </div>
            <p class="text-sm text-slate-400">Abidjan, Côte d'Ivoire</p>
        </aside>

        <main class="flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md">
                <div class="lg:hidden mb-8">
                    <x-brand-logo />
                </div>
                {{ $slot }}
            </div>
        </main>
    </div>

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
