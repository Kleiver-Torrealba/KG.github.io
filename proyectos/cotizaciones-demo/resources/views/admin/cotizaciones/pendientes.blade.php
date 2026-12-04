@extends('admin.layouts.admin')

@section('title', 'Cotizaciones Pendientes')

@section('content')
<div class="gradient-header pb-32 pt-10 px-6">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
        <div>
            <h1 class="text-3xl md:text-4xl font-semibold text-white flex items-center gap-3">
                <span class="bg-field p-2 rounded-xl backdrop-blur-sm"><i class="fas fa-chart-bar" aria-hidden="true"></i></span>
                Cotizaciones Pendientes
            </h1>
            <p class="text-petal mt-2 font-medium opacity-90">Gestión y seguimiento de presupuestos en espera de aprobación.</p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto -mt-24 px-6 mb-4">
    <div class="card-premium p-4 md:p-6 flex flex-col md:flex-row gap-4 items-center  bg-field backdrop-blur-xl border-line">
        <div class="relative flex-1 w-full">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-subtle">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" id="searchInput" placeholder="Buscar por cliente, RIF o #ID..." 
                   class="w-full pl-11 pr-4 py-3 bg-well border-line rounded-2xl focus:bg-sheet focus:ring-4 focus:ring-plum transition-all font-medium text-subtle outline-none border">
        </div>
        <div class="flex gap-2 w-full md:w-auto">
            <button onclick="window.location.reload()" class="btn-premium flex-1 md:flex-none px-6 py-3 bg-well text-subtle hover:bg-well">
                <i class="fas fa-sync-alt"></i> Limpiar
            </button>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6">

    @if(session('success'))
        <div class="mb-6 p-4 bg-good-bg border border-line text-good rounded-2xl flex items-center gap-3 animate-fade-in-down">
            <span class="bg-good-bg text-white p-1 rounded-full text-xs">✓</span>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- STATS SUMMARY --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="card-premium p-6 flex items-center gap-4 border border-line">
            <div class="bg-field p-3 rounded-xl text-2xl"><i class="fas fa-file-invoice" aria-hidden="true"></i></div>
            <div>
                <p class="text-sm font-bold text-subtle uppercase tracking-wider">Total Pendientes</p>
                <p class="text-2xl font-semibold text-ink">{{ $cotizaciones->count() }}</p>
            </div>
        </div>
        <div class="card-premium p-6 flex items-center gap-4 border border-line">
            <div class="bg-field p-3 rounded-xl text-2xl"><i class="fas fa-users" aria-hidden="true"></i></div>
            <div>
                <p class="text-sm font-bold text-subtle uppercase tracking-wider">Clientes</p>
                <p class="text-2xl font-semibold text-ink">{{ $clientes->count() }}</p>
            </div>
        </div>
        <div class="card-premium p-6 flex items-center gap-4 border border-line">
            <div class="bg-field p-3 rounded-xl text-2xl"><i class="fas fa-clock" aria-hidden="true"></i></div>
            <div>
                <p class="text-sm font-bold text-subtle uppercase tracking-wider">En Espera</p>
                <p class="text-2xl font-semibold text-ink">Casi listos</p>
            </div>
        </div>
    </div>

    {{-- TABLA PRINCIPAL --}}
    <div class="card-premium overflow-hidden border border-line mb-10">
        <div class="overflow-x-auto">
            <table class="min-w-full table-premium">
                <thead class="bg-well">
                    <tr>
                        <th class="px-6 py-4 text-left">Cliente / Empresa</th>
                        <th class="px-4 py-4 text-center">Docs</th>
                        <th class="px-4 py-4 text-right">Monto USD ($)</th>
                        <th class="px-4 py-4 text-right">Monto Bs</th>
                        <th class="px-4 py-4 text-center">Base</th>
                        <th class="px-4 py-4 text-center">Última</th>
                        <th class="px-6 py-4 text-center">Detalles</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                @forelse($clientes as $cliente)
                    @php
                        $cotizacionesCliente = $cotizaciones->where('cliente_id',$cliente->id)->sortByDesc('id')->values();
                        $ultima = $cotizacionesCliente->first();
                        $tasaVerdadera = \App\Models\Tasa::ultimaPorTipo('VERDADERA') ?? 1;
                        $tasaBase = \App\Models\Tasa::ultimaPorTipo('BASE') ?? 1;
                        
                        $totalUsd = $cotizacionesCliente->sum('calculated_total_usd');
                        $totalBs  = $cotizacionesCliente->sum('calculated_total_bs');
                    @endphp

                    {{-- FILA CLIENTE (ACCORDION TRIGGER) --}}
                    <tr class="row-hover group transition-colors" onclick="toggleAccordion('cliente-{{ $cliente->id }}')">
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="bg-field text-petal w-10 h-10 rounded-full flex items-center justify-center font-bold">
                                    {{ substr($cliente->nombre, 0, 1) }}
                                </div>
                                <div>
                                    <span class="block font-bold text-ink text-lg group-hover:text-petal transition-colors">{{ $cliente->nombre }}</span>
                                    <span class="text-xs text-subtle font-medium tracking-tight">RIF/CI: {{ $cliente->rif ?? $cliente->cedula ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-5 text-center">
                            <span class="bg-well text-subtle px-3 py-1 rounded-lg font-bold text-sm">
                                {{ $cotizacionesCliente->count() }}
                            </span>
                        </td>
                        <td class="px-4 py-5 text-right">
                            <span class="text-ink font-semibold text-base">
                                ${{ number_format($totalUsd, 2) }}
                            </span>
                        </td>
                        <td class="px-4 py-5 text-right">
                            <span class="text-subtle font-bold text-sm">
                                {{ number_format($totalBs, 2) }} Bs
                            </span>
                        </td>
                        <td class="px-4 py-5 text-center">
                            @if($ultima)
                                <span class="status-badge {{ $ultima->moneda_base === 'usd' ? 'bg-field text-petal' : 'bg-field text-petal' }}">
                                    {{ $ultima->moneda_base }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-5 text-center font-mono text-xs text-subtle font-bold">
                            @if($ultima) #{{ $ultima->id }} @endif
                        </td>
                        <td class="px-6 py-5 text-center">
                            <div class="flex items-center justify-center gap-2 text-subtle group-hover:text-petal transition-all transform group-hover:translate-x-1">
                                <span class="text-xs font-bold uppercase tracking-widest hidden sm:inline">Explorar</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </div>
                        </td>
                    </tr>

                    {{-- CONTENIDO ACORDEÓN --}}
                    <tr id="cliente-{{ $cliente->id }}" class="hidden">
                        <td colspan="7" class="bg-well p-6 shadow-inner">
                            <div class="bg-sheet rounded-2xl border border-line overflow-hidden shadow-sm">
                                <table class="min-w-full">
                                    <thead class="bg-field">
                                        <tr class="text-[10px] uppercase font-bold text-petal tracking-wider">
                                            <th class="px-4 py-3 text-left">Referencia</th>
                                            <th class="px-4 py-3 text-left">F. Creación</th>
                                            <th class="px-4 py-3 text-right">Total USD ($)</th>
                                            <th class="px-4 py-3 text-right">Total Bs</th>
                                            <th class="px-4 py-3 text-center">Base</th>
                                            <th class="px-4 py-3 text-center">P. Sugerido</th>
                                            <th class="px-4 py-3 text-center">Acciones Rápidas</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-line">
                                        @foreach($cotizacionesCliente as $cot)
                                            <tr class="hover:bg-field transition-colors">
                                                <td class="px-4 py-4 font-mono text-sm font-semibold text-subtle">#{{ $cot->id }}</td>
                                                <td class="px-4 py-4 text-xs font-bold text-subtle">{{ optional($cot->created_at)->format('d/m/Y') }}</td>
                                                <td class="px-4 py-4 text-right font-semibold text-petal">${{ number_format($cot->calculated_total_usd, 2) }}</td>
                                                <td class="px-4 py-4 text-right text-xs font-bold text-subtle">{{ $cot->moneda_base === 'bs' ? number_format($cot->calculated_total_bs, 2).' Bs' : '-' }}</td>
                                                <td class="px-4 py-4 text-center">
                                                    <span class="text-[10px] font-bold uppercase {{ $cot->moneda_base === 'usd' ? 'text-petal bg-field border-line' : 'text-petal bg-field border-line' }} px-2 py-1 rounded-md border">
                                                        {{ $cot->moneda_base }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-4 text-center">
                                                    <span class="text-xs font-bold text-petal bg-field px-2 py-1 rounded-md border border-line">
                                                        ${{ number_format($cot->precio_catalogo, 2) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-4">
                                                    <div class="flex items-center justify-center gap-1">
                                                        {{-- Ver --}}
                                                        <a href="{{ route('cotizaciones.show',$cot) }}" class="p-2 text-petal hover:bg-field rounded-lg transition-colors" title="Ver detalle">
                                                            <i class="fas fa-eye text-lg"></i>
                                                        </a>
                                                        
                                                        {{-- Editar --}}
                                                        <a href="{{ route('cotizaciones.edit',$cot) }}" class="p-2 text-petal hover:bg-field rounded-lg transition-colors" title="Editar">
                                                            <i class="fas fa-edit text-lg"></i>
                                                        </a>

                                                        {{-- PDF --}}
                                                        <a href="{{ route('cotizaciones.pdf',$cot) }}" target="_blank" class="p-2 text-bad hover:bg-bad-bg rounded-lg transition-colors" title="Exportar PDF">
                                                            <i class="fas fa-file-pdf text-lg"></i>
                                                        </a>

                                                        <div class="h-4 w-px bg-well mx-1"></div>
                                                        {{-- Confirmar --}}
                                                        <form action="{{ route('cotizaciones.confirmar',$cot) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button class="p-2 text-good hover:bg-good-bg rounded-lg transition-colors" title="Confirmar">
                                                                <i class="fas fa-check-circle text-lg"></i>
                                                            </button>
                                                        </form>

                                                        {{-- Denegar --}}
                                                        <button onclick="abrirRechazo('{{ route('cotizaciones.rechazar', $cot) }}', '{{ $cot->id }}', {{ json_encode($cot->productos->map(fn($p) => ['id' => $p->id, 'nombre' => $p->nombre])) }})" 
                                                                class="p-2 text-bad hover:bg-bad-bg rounded-lg transition-colors" title="Rechazar">
                                                            <i class="fas fa-times-circle text-lg"></i>
                                                        </button>

                                                        {{-- Vigencia --}}
                                                        <button onclick="abrirVigencia({{ $cot->total_sin_iva_usd }}, {{ $tasaVerdadera }}, {{ $tasaBase }}, {{ $cot->precio_catalogo }})"
                                                                class="p-2 text-petal hover:bg-field rounded-lg transition-colors" title="Análisis de BCV">
                                                            <i class="fas fa-balance-scale text-lg"></i>
                                                        </button>

                                                        <div class="h-4 w-px bg-well mx-1"></div>

                                                        {{-- Eliminar --}}
                                                        <form action="{{ route('cotizaciones.destroy', $cot->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta cotización?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="p-2 text-subtle hover:text-bad hover:bg-bad-bg rounded-lg transition-colors" title="Eliminar">
                                                                <i class="fas fa-trash-alt text-lg"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center opacity-40">
                                <span class="text-6xl mb-4"><i class="fas fa-inbox" aria-hidden="true"></i></span>
                                <p class="text-xl font-bold text-subtle">No hay cotizaciones pendientes</p>
                                <p class="text-sm">Todo está al día por ahora.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('modals')
{{-- MODALES --}}
<div id="modalVigencia" class="fixed inset-0 z-[999] hidden items-center justify-center p-4">
    <!-- Overlay con cierre -->
    <div class="absolute inset-0 bg-well backdrop-blur-md" onclick="cerrarVigencia()"></div>
    
    <div class="vig-card relative z-10  border border-line">
        <div class="vig-header">
            <h2 class="flex items-center gap-2"><i class="fas fa-chart-line"></i> Análisis de BCV</h2>
            <p>Análisis comparativo de tasas</p>
        </div>
        <div class="vig-body">
            <div class="vig-row">
                <span class="vig-label">Monto USD (Ref)</span>
                <span class="vig-value" id="usdBcv">—</span>
            </div>
            <div class="vig-row">
                <span class="vig-label">Total en Bs (BCV)</span>
                <span class="vig-value" id="bsBcv">—</span>
            </div>
            <div class="vig-row">
                <span class="vig-label">Dólar a recibir (Venta)</span>
                <span class="vig-value" id="dolarRecibir">—</span>
            </div>
            <div class="vig-row">
                <span class="vig-label">Precio Catálogo</span>
                <span class="vig-value" id="precioCatalogo">—</span>
            </div>
            
            <div class="vig-row-dif dif-neg mt-4" id="filaDiferencia">
                <div class="flex flex-col">
                    <span class="text-[10px] font-semibold uppercase opacity-60">Diferencia Final</span>
                    <span class="vig-value text-xl" id="diferencia">—</span>
                </div>
                <div class="text-2xl opacity-40"><i class="fas fa-scale-balanced"></i></div>
            </div>

            <button onclick="cerrarVigencia()" class="vig-close group">
                <i class="fas fa-times-circle text-white/50 group-hover:text-white transition-colors"></i> Cerrar Análisis
            </button>
        </div>
    </div>
</div>

<div id="modalRechazo" class="fixed inset-0 bg-well backdrop-blur-sm hidden items-center justify-center z-[100] p-4 transition-all duration-300">
    <div class="vig-card border-none max-w-md w-full">
        <div class="vig-header relative overflow-hidden" style="background:var(--field);">
            <div class="relative z-10 flex items-center gap-3">
                <span class="text-3xl rejection-icon-anim"><i class="fas fa-ban" aria-hidden="true"></i></span>
                <div><h2 class="text-xl font-semibold uppercase">Rechazar Cotización</h2><p class="text-bad text-xs font-medium opacity-90 tracking-widest">ID #<span id="rechazoId"></span></p></div>
            </div>
        </div>
        <form id="formRechazo" method="POST" class="p-6 bg-sheet">
            @csrf
            <div class="mb-5"><label class="rechazo-label">Motivo Principal</label><select name="motivo_rechazo" required class="rechazo-input"><option value="">Seleccione el motivo...</option><option value="Precio muy alto">Precio muy alto 💰</option><option value="Tiempo de entrega largo">Tiempo de entrega largo ⏳</option><option value="Presupuesto agotado">Presupuesto agotado 📉</option><option value="Eligió a la competencia">Eligió a la competencia 🤝</option><option value="Cambio de requerimientos">Cambio de requerimientos ⚙️</option><option value="Otro">Otro (especificar) 📝</option></select></div>
            <div class="mb-5"><label class="rechazo-label">Producto en Disputa</label><select name="producto_rechazo" id="selectProductosRechazo" class="rechazo-input"><option value="">Ninguno en específico / Todos</option></select></div>
            <div class="mb-6"><label class="rechazo-label">Observaciones</label><textarea name="detalle_rechazo" rows="3" class="rechazo-input resize-none" placeholder="Feedback del cliente..."></textarea></div>
            <div class="flex flex-col gap-3"><button type="submit" class="w-full bg-bad-bg text-white font-semibold py-4 rounded-xl hover:bg-bad-bg transition  shadow-none">Confirmar Rechazo</button><button type="button" onclick="cerrarRechazo()" class="w-full py-3 text-subtle font-bold hover:bg-well rounded-xl transition">Cancelar</button></div>
        </form>
    </div>
</div>
@endpush
@endsection

@section('styles')
<style>
    .gradient-header { background:var(--field); }
    .status-badge { padding: 4px 12px; border-radius: 99px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; border: 1px solid rgba(0,0,0,0.05); }
    .table-premium th { text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.05em; color: var(--label); font-weight: 800; }
    .row-hover:hover { background-color: var(--shell); cursor: pointer; }
    
    /* Modales Estilos */
    .vig-card { background:var(--panel); border-radius: 24px; width: 100%; max-width: 400px; overflow: hidden; box-shadow: 0 30px 70px rgba(0,0,0,0.3); animation: vigSlideIn .3s cubic-bezier(.34,1.56,.64,1); border: 1px solid rgba(255,255,255,0.4); }
    @keyframes vigSlideIn { from { opacity:0; transform: scale(.9) translateY(40px); } to { opacity:1; transform: scale(1) translateY(0); } }
    .vig-header { background:var(--field); padding: 24px 28px; color: #fff; }
    .vig-header h2 { font-size: 1.25rem; font-weight: 900; letter-spacing: -0.025em; }
    .vig-header p { font-size: 0.75rem; font-weight: 600; opacity: 0.8; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.05em; }
    .vig-body { padding: 28px; }
    .vig-row { display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px dashed var(--line); }
    .vig-row:last-of-type { border-bottom: none; }
    .vig-label { font-size: .75rem; color: var(--label); font-weight: 700; text-transform: uppercase; letter-spacing: 0.025em; }
    .vig-value { font-size: 1.05rem; font-weight: 800; color: var(--ink); font-family: Inter, sans-serif; }
    .vig-row-dif { border-radius: 20px; padding: 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02); }
    .dif-pos { background: #172923; border: 1px solid var(--good); color: var(--good); }
    .dif-pos .vig-value { color: var(--good); }
    .dif-neg { background: #302025; border: 1px solid var(--bad); color: var(--bad); }
    .dif-neg .vig-value { color: var(--bad); }
    .vig-close { width: 100%; margin-top: 24px; padding: 16px; background: var(--field); color: #fff; font-weight: 800; border-radius: 16px; transition: all .3s; display: flex; items-center justify-content: center; gap: 8px; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; }
    .vig-close:hover { background: var(--ink); transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    
    .rechazo-input { width: 100%; background: var(--shell); border: 2px solid var(--line); border-radius: 12px; padding: 12px; font-size: 0.875rem; transition: all 0.2s; outline: none; }
    .rechazo-input:focus { border-color: var(--bad); background:var(--panel); box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1); }
    .rechazo-label { display: block; font-size: 0.75rem; font-weight: 800; color: var(--label); text-transform: uppercase; margin-bottom: 6px; }
</style>
@endsection

@section('scripts')
<script>
function toggleAccordion(id){
    const el = document.getElementById(id);
    if(el) el.classList.toggle('hidden');
}

function abrirVigencia(totalUsdReal, tasaVerdadera, tasaBase, precioCatalogo){
    totalUsdReal   = parseFloat(totalUsdReal)   || 0;
    tasaVerdadera  = parseFloat(tasaVerdadera)  || 1;
    tasaBase       = parseFloat(tasaBase)       || 1;
    precioCatalogo = parseFloat(precioCatalogo) || 0;

    let usdBcv       = totalUsdReal;
    let bsBcv        = usdBcv * tasaVerdadera;
    let dolarRecibir = bsBcv / tasaBase;
    let diferencia   = precioCatalogo - dolarRecibir;

    document.getElementById('usdBcv').innerText        = '$' + usdBcv.toLocaleString('es-VE', {minimumFractionDigits:2});
    document.getElementById('bsBcv').innerText         = bsBcv.toLocaleString('es-VE', {minimumFractionDigits:2}) + ' Bs';
    document.getElementById('dolarRecibir').innerText  = '$' + dolarRecibir.toLocaleString('es-VE', {minimumFractionDigits:2});
    document.getElementById('precioCatalogo').innerText = '$' + precioCatalogo.toLocaleString('es-VE', {minimumFractionDigits:2});
    document.getElementById('diferencia').innerText    = (diferencia >= 0 ? '+' : '') + '$' + diferencia.toLocaleString('es-VE', {minimumFractionDigits:2});

    const filaDif = document.getElementById('filaDiferencia');
    filaDif.classList.remove('dif-pos', 'dif-neg');
    filaDif.classList.add(diferencia >= 0 ? 'dif-pos' : 'dif-neg');

    document.getElementById('modalVigencia').classList.remove('hidden');
    document.getElementById('modalVigencia').classList.add('flex');
}

function cerrarVigencia(){
    document.getElementById("modalVigencia").classList.replace("flex", "hidden");
}

function abrirRechazo(url, id, productos){
    const modal = document.getElementById('modalRechazo');
    document.getElementById('rechazoId').innerText = id;
    document.getElementById('formRechazo').action = url;
    const select = document.getElementById('selectProductosRechazo');
    select.innerHTML = '<option value="">Ninguno en específico / Todos</option>';
    productos.forEach(p => {
        const opt = document.createElement('option');
        opt.value = p.nombre; opt.innerText = p.nombre; select.appendChild(opt);
    });
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('tbody > tr:not([id^="cliente-"])');
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        let accordionId = row.getAttribute('onclick').match(/'([^']+)'/)[1];
        let accordionRow = document.getElementById(accordionId);
        
        if (text.includes(filter)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
            if (accordionRow) accordionRow.classList.add('hidden');
        }
    });
});

function cerrarRechazo(){
    document.getElementById('modalRechazo').classList.replace("flex", "hidden");
}
</script>
@endsection
