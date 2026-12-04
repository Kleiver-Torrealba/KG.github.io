@extends('admin.layouts.admin')

@section('title', 'Cotizaciones Rechazadas')

@section('content')
<div class="gradient-header pb-32 pt-10 px-6">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
        <div>
            <h1 class="text-3xl md:text-4xl font-semibold text-white flex items-center gap-3">
                <span class="bg-field p-2 rounded-xl backdrop-blur-sm"><i class="fas fa-times-circle" aria-hidden="true"></i></span>
                Cotizaciones Rechazadas
            </h1>
            <p class="text-bad mt-2 font-medium opacity-90">Análisis y registro de presupuestos no concretados.</p>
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

    {{-- STATS SUMMARY --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="card-premium p-6 flex items-center gap-4 border border-line">
            <div class="bg-bad-bg p-3 rounded-xl text-2xl"><i class="fas fa-chart-line" aria-hidden="true"></i></div>
            <div>
                <p class="text-sm font-bold text-subtle uppercase tracking-wider">Total Rechazadas</p>
                <p class="text-2xl font-semibold text-ink">{{ $cotizaciones->count() }}</p>
            </div>
        </div>
        <div class="card-premium p-6 flex items-center gap-4 border border-line">
            <div class="bg-bad-bg p-3 rounded-xl text-2xl"><i class="fas fa-search" aria-hidden="true"></i></div>
            <div>
                <p class="text-sm font-bold text-subtle uppercase tracking-wider">Clientes con Objeciones</p>
                <p class="text-2xl font-semibold text-ink">{{ $clientes->count() }}</p>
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
                        <th class="px-4 py-4 text-right">Monto USD ($) Estimado</th>
                        <th class="px-4 py-4 text-right">Monto Bs Estimado</th>
                        <th class="px-4 py-4 text-center">Última Ref</th>
                        <th class="px-6 py-4 text-center">Gestión</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                @forelse($clientes as $cliente)
                    @php
                        $cotizacionesCliente = $cotizaciones->where('cliente_id',$cliente->id)->sortByDesc('id')->values();
                        $ultima = $cotizacionesCliente->first();
                        
                        $totalUsd = $cotizacionesCliente->sum('calculated_total_usd');
                        $totalBs  = $cotizacionesCliente->sum('calculated_total_bs');
                    @endphp

                    <tr class="row-hover group transition-colors" onclick="toggleAccordion('cliente-{{ $cliente->id }}')">
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="bg-bad-bg text-bad w-10 h-10 rounded-full flex items-center justify-center font-bold">
                                    {{ substr($cliente->nombre, 0, 1) }}
                                </div>
                                <div>
                                    <span class="block font-bold text-ink text-lg group-hover:text-bad transition-colors">{{ $cliente->nombre }}</span>
                                    <span class="text-xs text-subtle font-medium">RIF/CI: {{ $cliente->rif ?? $cliente->cedula ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-5 text-center">
                            <span class="bg-well text-subtle px-3 py-1 rounded-lg font-bold text-sm">
                                {{ $cotizacionesCliente->count() }}
                            </span>
                        </td>
                        <td class="px-4 py-5 text-right">
                            <span class="text-subtle font-bold text-base">${{ number_format($totalUsd, 2) }}</span>
                        </td>
                        <td class="px-4 py-5 text-right">
                            <span class="text-subtle font-medium text-sm">{{ number_format($totalBs, 2) }} Bs</span>
                        </td>
                        <td class="px-4 py-5 text-center font-mono text-xs text-subtle font-bold">
                            @if($ultima) #{{ $ultima->id }} @endif
                        </td>
                        <td class="px-6 py-5 text-center">
                            <div class="flex items-center justify-center gap-2 text-subtle group-hover:text-bad transition-all transform group-hover:translate-x-1">
                                <span class="text-xs font-bold uppercase tracking-widest hidden sm:inline">Ver Motivos</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </div>
                        </td>
                    </tr>

                    <tr id="cliente-{{ $cliente->id }}" class="hidden">
                        <td colspan="6" class="bg-well p-6 shadow-inner">
                            <div class="bg-sheet rounded-2xl border border-line overflow-hidden shadow-sm">
                                <table class="min-w-full">
                                    <thead class="bg-bad-bg">
                                        <tr class="text-[10px] uppercase font-bold text-bad tracking-wider">
                                            <th class="px-4 py-3 text-left">Referencia</th>
                                            <th class="px-4 py-3 text-left">Fecha</th>
                                            <th class="px-4 py-3 text-right">Monto USD ($)</th>
                                            <th class="px-4 py-3 text-center">Base</th>
                                            <th class="px-4 py-3 text-left">Motivo Principal</th>
                                            <th class="px-4 py-3 text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-line">
                                        @foreach($cotizacionesCliente as $cot)
                                            <tr class="hover:bg-bad-bg transition-colors">
                                                <td class="px-4 py-4 font-mono text-sm font-semibold text-caption">#{{ $cot->id }}</td>
                                                <td class="px-4 py-4 text-xs font-bold text-subtle">{{ optional($cot->created_at)->format('d/m/Y') }}</td>
                                                <td class="px-4 py-4 text-right font-bold text-subtle">${{ number_format($cot->calculated_total_usd, 2) }}</td>
                                                <td class="px-4 py-4 text-center">
                                                    <span class="text-[10px] font-bold uppercase {{ $cot->moneda_base === 'usd' ? 'text-bad bg-bad-bg border-line' : 'text-petal bg-field border-line' }} px-2 py-1 rounded-md border">
                                                        {{ $cot->moneda_base }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-4">
                                                    @if($cot->motivo_rechazo)
                                                        <span class="block font-bold text-bad text-sm">{{ $cot->motivo_rechazo }}</span>
                                                        @if($cot->producto_rechazo)
                                                            <span class="text-[10px] text-subtle uppercase tracking-tighter">{{ $cot->producto_rechazo }}</span>
                                                        @endif
                                                    @else
                                                        <span class="text-caption italic text-xs">Sin motivo registrado</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-4 text-center">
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

                                                         @if(Auth::user()->role_id != 3)
                                                        <div class="h-4 w-px bg-well mx-1"></div>

                                                        {{-- Eliminar --}}
                                                        <form action="{{ route('cotizaciones.destroy', $cot->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta cotización rechazada?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="p-2 text-subtle hover:text-bad hover:bg-bad-bg rounded-lg transition-colors" title="Eliminar">
                                                                <i class="fas fa-trash-alt text-lg"></i>
                                                            </button>
                                                        </form>
                                                        @endif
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
                        <td colspan="6" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center opacity-40">
                                <span class="text-6xl mb-4"><i class="fas fa-inbox" aria-hidden="true"></i></span>
                                <p class="text-xl font-bold text-subtle">No hay cotizaciones rechazadas</p>
                                <p class="text-sm">¡Qué buena noticia!</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .gradient-header { background:var(--field); }
    .status-badge { padding: 4px 12px; border-radius: 99px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
    .table-premium th { text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.05em; color: var(--label); font-weight: 800; }
    .row-hover:hover { background-color: var(--shell); cursor: pointer; }
</style>
@endsection

@section('scripts')
<script>
function toggleAccordion(id) {
    const el = document.getElementById(id);
    if(el) el.classList.toggle('hidden');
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
</script>
@endsection
