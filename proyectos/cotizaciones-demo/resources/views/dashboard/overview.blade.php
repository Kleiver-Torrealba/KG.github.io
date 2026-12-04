@php
    $sales = isset($misTotal);
    $recent = $sales ? $ultimasCotizaciones : $ultimasOperaciones;
    $total = $sales ? $misTotal : $totalCotizaciones;
    $approved = $sales ? $misAprobadas : $aprobadas;
    $tiles = [
        ['total','Todas',$total,'cotizaciones.index','file-invoice'],
        ['pendiente','Pendientes',$sales ? $misPendientes : $pendientes,'cotizaciones.pendientes','clock'],
        ['aprobada','Aprobadas',$approved,'cotizaciones.confirmadas','check-circle'],
        ['rechazada','Rechazadas',$sales ? $misRechazadas : $rechazadas,'cotizaciones.rechazadas','times-circle'],
    ];
    $cash = fn($n) => '$ '.number_format($n, 2, ',', '.');
@endphp
<section class="bento" id="resumen" aria-label="Resumen de cotizaciones">
    <div class="kpi-stack">
        <article class="panel kpi">
            <div class="section-head"><h2>Importe cotizado</h2><select id="balance-range" aria-label="Período del importe cotizado">
                @foreach(array_keys($periods) as $range)<option @selected($range === '6M')>{{ $range }}</option>@endforeach
            </select></div>
            <strong id="kpi-value">{{ $cash(array_sum(array_column($periods['6M'], 'amount')) / 100) }}</strong>
            <span id="kpi-detail">{{ array_sum(array_column($periods['6M'], 'count')) }} cotizaciones en USD</span>
        </article>
        <article class="panel highlight"><h2>Preparar cotización</h2><p>Selecciona un cliente y añade los productos de su presupuesto.</p><a class="primary" href="{{ route('cotizaciones.create') }}">Nueva cotización</a></article>
    </div>
    <article class="panel activity"><h2>Actividad reciente</h2>
        <div class="pills" aria-label="Filtrar actividad">@foreach(['todas'=>'Todas','pendiente'=>'Pendientes','aprobada'=>'Aprobadas'] as $key=>$name)<button data-state="{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $name }}</button>@endforeach</div>
        <div class="activity-list">
            @foreach($recent as $item)
                <a class="activity-row" data-item-state="{{ $item->estado }}" href="{{ route('cotizaciones.show',$item) }}" @if($loop->iteration > 5) hidden @endif>
                    <span class="item-icon"><i class="fas fa-file-invoice"></i></span>
                    <span><b>{{ $item->cliente_nombre ?: ($item->cliente?->nombre ?? 'Sin cliente') }}</b><small>Cot. #{{ $item->id }}</small></span>
                    <span class="row-value"><b>{{ $cash($item->total_usd) }}</b><small class="state-{{ $item->estado }}">{{ ucfirst($item->estado) }}</small></span>
                </a>
            @endforeach
            <p class="empty" id="activity-empty" @if($recent->isNotEmpty()) hidden @endif>Sin actividad en esta selección.</p>
        </div>
    </article>
    <article class="panel summary-panel"><div class="section-head"><h2>Cartera</h2><div class="inline-actions"><a class="pill" href="{{ route('cotizaciones.index') }}">Ver todo</a><a class="round" href="{{ route('cotizaciones.create') }}" aria-label="Crear cotización"><i class="fas fa-plus"></i></a></div></div>
        <div class="mini-grid">@foreach($tiles as [$key,$name,$value,$route,$icon])
            @php
                $previous = $lastMonth[$key] ?? 0;
                $change = $previous ? round((($thisMonth[$key] ?? 0) - $previous) / $previous * 100, 1) : null;
            @endphp
            <a class="mini" href="{{ route($route) }}"><strong>{{ $value }}</strong>
                <small title="Registros creados este mes frente al mes anterior" class="{{ $change === null || $change == 0 ? '' : ($change > 0 ? 'positive' : 'negative') }}">{{ $change === null ? 'Sin base previa' : ($change > 0 ? '+' : '').number_format($change,1,',','.').' % mensual' }}</small>
                <span><i class="fas fa-{{ $icon }}"></i>{{ $name }}<small title="Porcentaje de la cartera">{{ $total ? round($value / $total * 100) : 0 }} %</small></span>
            </a>
        @endforeach</div>
    </article>
</section>
<section class="panel performance" id="rendimiento">
    <div class="section-head"><div><h2>Evolución del importe cotizado</h2><p>Valor en USD por fecha de creación</p></div>
        <div class="pills" aria-label="Rango de la gráfica">@foreach(array_keys($periods) as $range)<button data-range="{{ $range }}" aria-pressed="{{ $range === '6M' ? 'true' : 'false' }}">{{ $range }}</button>@endforeach</div>
    </div>
    <div class="chart-wrap" tabindex="0" role="group" aria-label="Importe cotizado. Usa las flechas izquierda y derecha para recorrer los valores.">
        <svg class="plot" role="img" aria-label="Evolución del importe cotizado">
            <defs><linearGradient id="area-fill" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#B896B9" stop-opacity=".30"/><stop offset="1" stop-color="#9E7B9F" stop-opacity="0"/></linearGradient></defs>
            <g class="guides"></g><path class="area" fill="url(#area-fill)"/><path class="curve"/><line class="crosshair"/><circle class="point" r="4"/>
        </svg>
        <div class="plot-tip"><time></time><b></b><small></small></div>
    </div>
    <noscript>Activa JavaScript para explorar la gráfica.</noscript>
</section>
<section class="panel rates" id="divisas"><div class="section-head"><h2>Tasas de referencia</h2>@if(!$sales)<a class="pill" href="{{ route('admin.tasa.index') }}">Configurar tasas</a>@endif</div>
    <dl>@forelse($valoresDolar as $rate)<div><dt>{{ $rate->tipo }} @if($rate->activa)<small>Activa</small>@endif</dt><dd>{{ number_format($rate->usd_to_bs,2,',','.') }} <small>Bs</small></dd></div>@empty<p>Sin tasas registradas.</p>@endforelse</dl>
</section>
@if($sales)
<section class="panel totals"><h2>Ventas aprobadas</h2><dl><div><dt>Total facturado</dt><dd>{{ $cash($miFacturado) }}</dd></div><div><dt>Conversión</dt><dd>{{ $total ? round($approved / $total * 100) : 0 }} %</dd></div></dl></section>
@else
<section class="panel totals"><div class="section-head"><h2>Seguimiento de vendedores</h2><a class="pill" href="{{ route('admin.vendedores.historial') }}">Ver historial</a></div>
<div class="table-scroll"><table><thead><tr><th>Vendedor</th><th>Cliente</th><th>Documento</th><th>Importe</th><th>Estado</th><th>Actualización</th></tr></thead><tbody>
@forelse($recent as $op)<tr><td>{{ $op->vendedor?->name ?? 'Sin asignar' }}</td><td>{{ $op->cliente_nombre }}</td><td><a href="{{ route('cotizaciones.show',$op) }}">Cot. #{{ $op->id }}</a></td><td>{{ $cash($op->total_usd) }}</td><td class="state-{{ $op->estado }}">{{ ucfirst($op->estado) }}</td><td>{{ $op->updated_at?->format('d/m/Y H:i') }}</td></tr>
@empty<tr><td colspan="6">Sin operaciones recientes.</td></tr>@endforelse</tbody></table></div>
<div class="panel-links"><a href="{{ route('admin.usuarios.index') }}">{{ $totalUsuarios }} usuarios</a><a href="{{ route('admin.productos.index') }}">{{ $totalProductos }} productos</a></div></section>
@endif
<script id="chart-series" type="application/json">@json($periods)</script>
@vite('resources/js/dashboard.js')

