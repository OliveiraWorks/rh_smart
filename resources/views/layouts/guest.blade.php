<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Smart HR — Acesse o sistema">

        <title>{{ config('app.name', 'Smart HR') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Inter', sans-serif; }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="auth-bg flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <!-- Floating Logo & Brand -->
            <div class="relative z-10 mb-6 text-center animate-fade-in">
                <a href="/" class="inline-flex flex-col items-center gap-2">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center" style="background: var(--gradient-primary); box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4);">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold" style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Smart HR</span>
                </a>
            </div>

            <!-- Card -->
            <div class="relative z-10 w-full sm:max-w-md px-8 py-8 glass-card-static animate-fade-in-up delay-100" style="margin: 0 1rem;">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <p class="relative z-10 mt-6 text-xs animate-fade-in delay-300" style="color: var(--text-muted);">
                © {{ date('Y') }} Smart HR — Sistema de Controle de Jornada
            </p>
        </div>
    </body>
</html>
