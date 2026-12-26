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
<body class="min-h-screen bg-[#F5F7FB] font-sans antialiased text-slate-700">
    <div class="min-h-screen grid lg:grid-cols-2">
        <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden text-white p-10 xl:p-14 min-h-screen">
            <img src="{{ asset('images/auth-campus.webp') }}" alt="Élèves en uniforme devant leur établissement scolaire" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-[#124680]/55"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0F2D54]/90 via-[#124680]/50 to-[#124680]/25"></div>

            <div class="relative">
                <x-brand-logo full />
            </div>
            <div class="relative max-w-md">
                <p class="text-sm uppercase tracking-[0.2em] text-[#FFF4E6] mb-4">Côte d'Ivoire</p>
                <h1 class="text-4xl font-bold leading-tight">Ton avenir se construit étape par étape.</h1>
                <p class="mt-4 text-slate-100 leading-relaxed">
                    Suivi scolaire, métiers, formations et passeport CAP PARCOURS pour les élèves de la 3ème à la Terminale, leurs parents et leurs conseillers.
                </p>
            </div>
            <p class="relative text-sm text-slate-200">Abidjan, Côte d'Ivoire</p>
        </aside>

        <main class="flex flex-col items-center justify-center p-6 sm:p-10">
            <div class="lg:hidden relative w-full max-w-md mb-6 overflow-hidden rounded-2xl h-40">
                <img src="{{ asset('images/auth-campus.webp') }}" alt="Élèves en uniforme devant leur établissement scolaire" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-[#124680]/70"></div>
                <div class="relative h-full flex items-center justify-center">
                    <span class="inline-flex items-center justify-center rounded-2xl bg-white p-2 shadow-sm">
                        <img src="{{ asset('images/logo-mao.png') }}" alt="Logo officiel MA-ORIENTATION" class="h-16 w-auto object-contain">
                    </span>
                </div>
            </div>
            <div class="w-full max-w-md">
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
