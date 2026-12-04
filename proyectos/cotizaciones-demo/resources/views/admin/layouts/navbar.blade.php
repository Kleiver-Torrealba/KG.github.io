@php
    $account = auth()->user();
    $admin = in_array((int) $account->role_id, [1, 99], true);
    $developer = (int) $account->role_id === 99;
    $console = request()->routeIs('dev.*');
    $home = $admin ? 'admin.dashboard' : 'vendedor.dashboard';
    $onHome = request()->routeIs($home);
    $label = $developer ? 'Soporte técnico' : ($admin ? 'Administración' : 'Ventas');
    $links = [
        [$home, 'Resumen', 'chart-pie', $home],
        ['cotizaciones.index', 'Cotizaciones', 'file-invoice', '*cotizaciones.*'],
        ['admin.clientes.index', 'Clientes', 'address-book', 'admin.clientes.*'],
        ['admin.productos.index', 'Productos', 'box', 'admin.productos.*'],
    ];
    $management = $admin ? [
        ['admin.estadisticas.index', 'Estadísticas', 'chart-line', 'admin.estadisticas.*'],
        ['admin.inversiones.index', 'Inversiones', 'wallet', 'admin.inversiones.*'],
        ['admin.vendedores.historial', 'Vendedores', 'user-tie', 'admin.vendedores.*'],
        ['admin.usuarios.index', 'Usuarios', 'users', 'admin.usuarios.index'],
        ['admin.tasa.index', 'Tasas de cambio', 'exchange-alt', 'admin.tasa.*'],
        ['admin.categorias.index', 'Categorías', 'tags', 'admin.categorias.*'],
    ] : [['vendedor.historial', 'Mi historial', 'history', 'vendedor.historial']];
    if ($developer) {
        $management = array_merge($management, [
            ['dev.panel', 'Consola técnica', 'terminal', 'dev.panel'],
            ['dev.backups', 'Respaldos', 'database', 'dev.backups'],
            ['dev.exportar', 'Exportar base de datos', 'download', 'dev.exportar'],
        ]);
    }
    $commands = array_merge($links, $management, [
        ['cotizaciones.create', 'Nueva cotización'], ['admin.clientes.create', 'Nuevo cliente'],
        ['cotizaciones.pendientes', 'Cotizaciones pendientes'], ['cotizaciones.confirmadas', 'Cotizaciones aprobadas'],
        ['cotizaciones.rechazadas', 'Cotizaciones rechazadas'], ['welcome.profile', 'Mi perfil'],
    ], $admin ? [
        ['admin.usuarios.create', 'Crear usuario'], ['admin.usuarios.eliminar', 'Eliminar usuarios'],
        ['admin.productos.create', 'Crear producto'], ['admin.productos.importar', 'Importar productos'],
    ] : []);
@endphp
<a class="skip-link" href="#contenido">Ir al contenido</a>
<button class="nav-scrim" aria-label="Cerrar navegación" data-nav-close hidden></button>
<aside class="rail" id="sidebar" aria-label="Barra lateral">
    <a class="brand" href="{{ route($home) }}"><span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i></span>Cotizaciones</a>
    <nav aria-label="Navegación principal">
        @foreach([$links, $management] as $group)
            <div class="rail-group">
                @foreach($group as [$route, $name, $icon, $match])
                    <a href="{{ route($route) }}" @if(request()->routeIs($match)) aria-current="page" @endif><i aria-hidden="true" class="fas fa-{{ $icon }}"></i>{{ $name }}</a>
                @endforeach
            </div>
        @endforeach
        @if($admin && request()->routeIs('admin.usuarios.*'))
            <div class="rail-group"><a href="{{ route('admin.usuarios.create') }}">Crear usuario</a><a href="{{ route('admin.usuarios.eliminar') }}">Eliminar usuarios</a></div>
        @endif
    </nav>
    <div class="rail-foot">
        <a href="{{ route('welcome.profile') }}"><i class="fas fa-user-gear"></i>Mi perfil</a>
        <form method="post" action="{{ route('logout') }}">@csrf<button><i class="fas fa-sign-out-alt"></i>Cerrar sesión</button></form>
    </div>
</aside>
<header class="app-header">
    <div class="header-line">
        <button class="round mobile-nav" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Abrir navegación" data-nav-toggle><i class="fas fa-bars"></i></button>
        <div class="view-name">
            @if($onHome)
                <h1>Hola, <span>{{ explode(' ', $account->name)[0] }}</span></h1>
                <p>{{ $admin ? 'Actividad comercial y seguimiento de cotizaciones.' : 'Actividad y resultados de tus cotizaciones.' }}</p>
            @else
                <div class="context-title">@yield('title', 'Cotizaciones')</div><p>{{ $label }}</p>
            @endif
        </div>
        <div class="account-tools">
            <a class="round" href="{{ route('cotizaciones.pendientes') }}" aria-label="Revisar cotizaciones pendientes" title="Pendientes"><i class="fas fa-clock"></i></a>
            <a class="round" href="{{ route($admin ? 'admin.tasa.index' : 'welcome.profile') }}" aria-label="Ajustes" title="Ajustes"><i class="fas fa-cog"></i></a>
            <a class="identity" href="{{ route('welcome.profile') }}">
                <span class="avatar">@if($account->foto)<img src="{{ asset('storage/'.$account->foto) }}" alt="">@else{{ mb_strtoupper(mb_substr($account->name,0,1)) }}@endif</span>
                <span><b>{{ $account->name }}</b><small>{{ $label }}</small></span>
            </a>
        </div>
    </div>
    <div class="header-line toolbar">
        <nav class="tabs" aria-label="Secciones del resumen">
            @foreach(['resumen' => 'Resumen', 'rendimiento' => 'Rendimiento', 'divisas' => 'Divisas'] as $id => $name)
                <a href="{{ $onHome ? '' : route($home) }}#{{ $id }}" @if($onHome && $loop->first) aria-current="location" @endif>{{ $name }}</a>
            @endforeach
        </nav>
        <button type="button" class="command-open" aria-haspopup="dialog"><i class="fas fa-search"></i><span>Buscar en el panel</span><kbd>Ctrl K</kbd></button>
    </div>
</header>
<dialog class="command-dialog" aria-labelledby="command-title">
    <div class="section-head"><h2 id="command-title">Buscar en el panel</h2><button type="button" class="round" data-dialog-close aria-label="Cerrar"><i class="fas fa-times"></i></button></div>
    <input type="search" aria-label="Buscar página o acción" placeholder="Página o acción" autocomplete="off">
    <nav aria-label="Resultados">@foreach($commands as [$route, $name])<a href="{{ route($route) }}">{{ $name }}</a>@endforeach</nav>
    <p hidden class="command-empty">No hay coincidencias.</p>
</dialog>
