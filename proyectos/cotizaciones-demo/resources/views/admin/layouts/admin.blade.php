<!DOCTYPE html>
<html lang="es"><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Resumen') | Cotizaciones</title>
    @vite(['resources/css/app.css', 'resources/js/ui.js'])
    @yield('styles')
</head><body class="app-shell">
    @include('admin.layouts.navbar')
    <main class="work-area" id="contenido" tabindex="-1">
        @yield('content')
    </main>
    <dialog class="release-card" aria-labelledby="release-title" id="release-notice">
        <h2 id="release-title">Novedades del panel</h2>
        <p>Consulta la actividad por estado y compara el importe cotizado por período. Desde el buscador puedes abrir páginas y acciones de tu rol.</p>
        <form method="dialog"><button class="primary" autofocus>Entendido</button></form>
    </dialog>
    <script>
        const notice = document.getElementById('release-notice');
        if (localStorage.getItem('app_version_seen') !== '1.5') {
            setTimeout(() => notice.showModal(), 1000);
        }
        notice.addEventListener('close', () => localStorage.setItem('app_version_seen', '1.5'));
        notice.addEventListener('click', event => {
            const bounds = notice.getBoundingClientRect();
            if (event.target === notice && (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom)) notice.close();
        });
    </script>
    @stack('modals')

    {{-- Logout Form for JS/Auto-logout --}}
    <form id="logout-form-auto" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        // Inactivity Timer
        (function() {
            let timeout;
            const lifetimeMinutes = {{ config('session.lifetime') }};
            const idleTime = lifetimeMinutes * 60 * 1000;

            function logout() {
                document.getElementById('logout-form-auto').submit();
            }

            function resetTimer() {
                clearTimeout(timeout);
                timeout = setTimeout(logout, idleTime);
            }

            // Events that reset the timer
            window.onload = resetTimer;
            window.onmousemove = resetTimer;
            window.onmousedown = resetTimer; // catches touchscreen taps as well
            window.ontouchstart = resetTimer; // catches touchscreen taps as well
            window.onclick = resetTimer;     // catches touchpad clicks as well
            window.onkeydown = resetTimer;   
            window.addEventListener('scroll', resetTimer, true); // improved; see notes
        })();
    </script>

    @yield('scripts')
</body>
</html>


