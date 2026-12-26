<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MA-ORIENTATION — Construis ton avenir')</title>

    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#124680">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="MA-ORIENTATION">
    <link rel="icon" type="image/png" href="/images/logo-mao-mark.png">
    <link rel="icon" href="/favicon.ico">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">

    @vite(['resources/css/app.css', 'resources/js/public.js'])
</head>
<body class="bg-white font-sans antialiased text-slate-700">
    <style>[x-cloak]{display:none !important;}</style>
    @yield('content')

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
