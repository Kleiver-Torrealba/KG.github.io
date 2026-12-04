<!DOCTYPE html>
<html lang="es"><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Resumen') | Cotizaciones</title>
    @vite(['resources/css/app.css', 'resources/js/ui.js'])
    @yield('styles')
</head><body class="app-shell">
    @include('admin.layouts.navbar')
    <main class="work-area" id="contenido" tabindex="-1">
@if(session('success'))
                <div class="flash-ok"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash-err"><i class="fas fa-exclamation-triangle"></i> {{ session('error') }}</div>
            @endif

            @yield('content')
        </main>

    @stack('modals')
    @yield('scripts')
</body>
</html>

