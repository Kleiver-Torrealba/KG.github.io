@extends('admin.layouts.admin')

@section('title', 'Seguimiento de Clientes')

@section('content')
<div class="max-w-7xl mx-auto px-6 pt-10">

    {{-- HEADER SECCIÓN --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div class="flex items-center gap-4">
            <div class="bg-active w-14 h-14 rounded-2xl  shadow-none flex items-center justify-center text-white text-2xl">
                <i class="fas fa-chart-line"></i>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-semibold text-ink tracking-tight">Seguimiento de Clientes</h1>
                <p class="text-subtle font-medium">Bandeja principal y listado histórico de cotizaciones.</p>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('cotizaciones.create') }}" class="btn-premium bg-gradient-to-r from-sheet to-well text-white px-6 py-3  flex items-center gap-2">
                <i class="fas fa-plus-circle"></i> Nueva Cotización
            </a>
        </div>
    </div>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-good-bg text-good font-bold rounded-2xl border border-line shadow-sm flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i> {{ session('success') }}
        </div>
    @endif

    {{-- TABLA DESKTOP --}}
    <div class="card-premium overflow-hidden border border-line hidden md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full table-premium">
                <thead class="bg-well">
                <tr>
                    <th class="text-left w-1/4">Cliente</th>
                    <th class="text-center w-20">Doc. Emitidos</th>
                    <th class="text-right w-32">Total USD ($)</th>
                    <th class="text-right w-32">Total Bs</th>
                    <th class="text-center w-40">Info Última</th>
                    <th class="text-center w-24">Historial</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-line bg-sheet">
                @forelse($clientes as $cliente)
                    @php
                        $cotizacionesCliente = $cotizaciones->where('cliente_id', $cliente->id)->sortByDesc('id');

                        $totalUsd = 0;
                        $totalBs  = 0;

                        foreach($cotizacionesCliente as $cot) {
                            $esBs = $cot->moneda_base === 'bs';
                            $tasaVerdadera = $esBs ? \App\Models\Tasa::ultimaPorTipo('VERDADERA') ?? 1 : 1;

                            $subtotalBs  = $cot->subtotal_bs;
                            $subtotalUsd = $cot->subtotal_usd;

                            $descuentoBs  = round($subtotalBs * ($cot->descuento / 100), 2);
                            $descuentoUsd = round($subtotalUsd * ($cot->descuento / 100), 2);

                            $baseBs  = max(0, $subtotalBs - $descuentoBs);
                            $baseUsd = max(0, $subtotalUsd - $descuentoUsd);

                            $ivaBs  = round($baseBs * 0.16, 2);
                            $ivaUsd = round($baseUsd * 0.16, 2);

                            $noGrabadasBs  = $cot->no_grabadas;
                            $noGrabadasUsd = round($noGrabadasBs / $tasaVerdadera, 2);

                            $totalBs  += $esBs ? round($baseBs + $ivaBs + $noGrabadasBs, 2) : 0;
                            $totalUsd += round($baseUsd + $ivaUsd + ($esBs ? $noGrabadasUsd : 0), 2);
                        }

                        $ultimaCotizacion = $cotizacionesCliente->first();
                    @endphp

                    {{-- FILA CLIENTE PRINCIPAL --}}
                    <tr class="row-hover cursor-pointer group transition-all" onclick="toggleAccordion('cliente-{{ $cliente->id }}')">
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="bg-field text-petal w-10 h-10 rounded-full flex items-center justify-center font-bold text-lg">
                                    {{ substr($cliente->nombre, 0, 1) }}
                                </div>
                                <div>
                                    <span class="block font-bold text-ink text-sm group-hover:text-petal transition">{{ $cliente->nombre }}</span>
                                    <span class="text-xs text-subtle font-medium">RIF/CI: {{ $cliente->rif ?? $cliente->cedula ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="bg-well text-subtle font-bold px-3 py-1 rounded-lg text-sm">{{ $cotizacionesCliente->count() }}</span>
                        </td>
                        <td class="text-right">
                            @if($totalUsd > 0)
                                <span class="text-ink font-semibold text-base tracking-tight">${{ number_format($totalUsd, 2) }}</span>
                            @else <span class="text-caption">-</span> @endif
                        </td>
                        <td class="text-right">
                            @if($totalBs > 0)
                                <span class="text-subtle font-bold text-sm tracking-tight">{{ number_format($totalBs, 2) }} Bs</span>
                            @else <span class="text-caption">-</span> @endif
                        </td>
                        <td class="text-center">
                            @if($ultimaCotizacion)
                                <div class="flex flex-col items-center">
                                    <span class="font-mono text-xs font-bold text-subtle">#{{ $ultimaCotizacion->id }}</span>
                                    <span class="text-[10px] text-subtle font-medium uppercase tracking-wider">{{ $ultimaCotizacion->created_at->format('d M. Y') }}</span>
                                </div>
                            @else <span class="text-caption">-</span> @endif
                        </td>
                        <td class="text-center">
                            @if($ultimaCotizacion)
                            <div class="text-subtle group-hover:text-petal transition-colors">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            @endif
                        </td>
                    </tr>

                    {{-- ACORDIÓN DETALLE (TABLA INFERNA) --}}
                    <tr id="cliente-{{ $cliente->id }}" class="hidden">
                        <td colspan="6" class="bg-well p-6 shadow-inner border-b-2 border-line">
                            <div class="bg-sheet rounded-xl border border-line overflow-hidden shadow-sm">
                                <table class="w-full">
                                    <thead class="bg-well border-b border-line">
                                        <tr class="text-[10px] uppercase font-bold text-subtle tracking-wider">
                                            <th class="px-4 py-3 text-center">Ref</th>
                                            <th class="px-4 py-3 text-left">Fecha</th>
                                            <th class="px-4 py-3 text-center">Estatus</th>
                                            <th class="px-4 py-3 text-right">Monto USD ($)</th>
                                            <th class="px-4 py-3 text-right">Monto Bs</th>
                                            <th class="px-4 py-3 text-center">Base</th>
                                            <th class="px-4 py-3 text-center">Revisar</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-line">
                                        @foreach($cotizacionesCliente as $cot)
                                            @php
                                                $esBs = $cot->moneda_base === 'bs';
                                                $tasaVerdadera = $esBs ? \App\Models\Tasa::ultimaPorTipo('VERDADERA') ?? 1 : 1;

                                                $subtotalBs  = $cot->subtotal_bs;
                                                $subtotalUsd = $cot->subtotal_usd;

                                                $descuentoBs  = round($subtotalBs * ($cot->descuento / 100), 2);
                                                $descuentoUsd = round($subtotalUsd * ($cot->descuento / 100), 2);

                                                $baseBs  = max(0, $subtotalBs - $descuentoBs);
                                                $baseUsd = max(0, $subtotalUsd - $descuentoUsd);

                                                $ivaBs  = round($baseBs * 0.16, 2);
                                                $ivaUsd = round($baseUsd * 0.16, 2);

                                                $noGrabadasBs  = $cot->no_grabadas;
                                                $noGrabadasUsd = round($noGrabadasBs / $tasaVerdadera, 2);

                                                $totalBsCalc  = $esBs ? round($baseBs + $ivaBs + $noGrabadasBs, 2) : 0;
                                                $totalUsdCalc = $esBs ? round($baseUsd + $ivaUsd + $noGrabadasUsd, 2) : round($baseUsd + $ivaUsd, 2);
                                            @endphp
                                            <tr class="hover:bg-well transition-colors">
                                                <td class="px-4 py-3 font-mono text-sm font-semibold text-subtle text-center">#{{ $cot->id }}</td>
                                                <td class="px-4 py-3 text-xs font-bold text-subtle">{{ $cot->created_at->format('d/m/Y') }}</td>
                                                <td class="px-4 py-3 text-center">
                                                    <span class="badge 
                                                        @if($cot->estado === 'aprobada') aprob
                                                        @elseif($cot->estado === 'pendiente') pend
                                                        @elseif($cot->estado === 'rechazada') rech
                                                        @else def @endif">
                                                        {{ $cot->estado }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-right font-semibold text-ink tracking-tight">
                                                    ${{ number_format($totalUsdCalc,2) }}
                                                </td>
                                                <td class="px-4 py-3 text-sm text-right font-bold text-subtle tracking-tight">
                                                    @if($esBs) {{ number_format($totalBsCalc,2) }} Bs @else - @endif
                                                </td>
                                                <td class="px-4 py-3 text-center">
                                                    <span class="text-[10px] font-bold uppercase {{ $cot->moneda_base === 'usd' ? 'text-petal bg-field border-line' : 'text-petal bg-field border-line' }} px-2 py-1 rounded border">
                                                        {{ $cot->moneda_base }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-center">
                                                    <a href="{{ route('cotizaciones.show', $cot->id) }}" class="btn-premium px-3 py-1 bg-sheet border border-line text-subtle hover:bg-well text-xs flex items-center gap-1 mx-auto w-fit">
                                                        <i class="fas fa-eye text-[10px]"></i> Ver
                                                    </a>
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
                        <td colspan="6" class="py-20 text-center">
                            <div class="flex flex-col items-center opacity-40">
                                <span class="text-6xl mb-4"><i class="fas fa-inbox" aria-hidden="true"></i></span>
                                <p class="text-xl font-bold text-subtle">No hay clientes aún</p>
                                <p class="text-sm">Las cotizaciones y seguimientos aparecerán aquí.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- TARJETAS MOBILE --}}
    <div class="mt-6 space-y-4 md:hidden">
        @forelse($clientes as $cliente)
            @php
                $cotizacionesCliente = $cotizaciones->where('cliente_id', $cliente->id)->sortByDesc('id');
            @endphp
            <div class="card-premium overflow-hidden border border-line">
                <div class="bg-sheet p-5 cursor-pointer flex justify-between items-center" onclick="toggleAccordion('mobile-{{ $cliente->id }}')">
                    <div class="flex items-center gap-3">
                        <div class="bg-field text-petal w-10 h-10 rounded-full flex items-center justify-center font-bold text-lg">
                            {{ substr($cliente->nombre, 0, 1) }}
                        </div>
                        <div>
                            <span class="block font-bold text-ink text-sm">{{ $cliente->nombre }}</span>
                            <span class="text-xs text-subtle font-medium">{{ $cotizacionesCliente->count() }} documentos</span>
                        </div>
                    </div>
                    <div class="text-subtle">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                
                <div id="mobile-{{ $cliente->id }}" class="hidden bg-well p-4 border-t border-line">
                    <div class="space-y-3">
                        @foreach($cotizacionesCliente as $cot)
                            @php
                                $esBs = $cot->moneda_base === 'bs';
                                $tasaVerdadera = $esBs ? \App\Models\Tasa::ultimaPorTipo('VERDADERA') ?? 1 : 1;

                                $subtotalBs  = $cot->subtotal_bs;
                                $subtotalUsd = $cot->subtotal_usd;

                                $descuentoBs  = round($subtotalBs * ($cot->descuento / 100), 2);
                                $descuentoUsd = round($subtotalUsd * ($cot->descuento / 100), 2);

                                $baseBs  = max(0, $subtotalBs - $descuentoBs);
                                $baseUsd = max(0, $subtotalUsd - $descuentoUsd);

                                $ivaBs  = round($baseBs * 0.16, 2);
                                $ivaUsd = round($baseUsd * 0.16, 2);

                                $noGrabadasBs  = $cot->no_grabadas;
                                $noGrabadasUsd = round($noGrabadasBs / $tasaVerdadera, 2);

                                $totalBsCalc  = $esBs ? round($baseBs + $ivaBs + $noGrabadasBs, 2) : 0;
                                $totalUsdCalc = $esBs ? round($baseUsd + $ivaUsd + $noGrabadasUsd, 2) : round($baseUsd + $ivaUsd, 2);
                            @endphp
                            <div class="bg-sheet p-4 rounded-xl border border-line shadow-sm relative">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h4 class="font-mono text-xs font-semibold text-subtle">REF #{{ $cot->id }}</h4>
                                        <p class="text-xs font-bold text-subtle">{{ $cot->created_at->format('d/m/Y') }}</p>
                                    </div>
                                    <span class="badge 
                                        @if($cot->estado === 'aprobada') aprob
                                        @elseif($cot->estado === 'pendiente') pend
                                        @elseif($cot->estado === 'rechazada') rech
                                        @else def @endif">
                                        {{ $cot->estado }}
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 gap-2 my-3 pb-3 border-b border-line">
                                    <div>
                                        <p class="text-[10px] text-subtle font-bold uppercase tracking-wider mb-1">Monto USD</p>
                                        <p class="font-semibold text-ink">${{ number_format($totalUsdCalc,2) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-subtle font-bold uppercase tracking-wider mb-1">Monto Bs</p>
                                        <p class="font-bold text-subtle text-sm">@if($esBs) {{ number_format($totalBsCalc,2) }} Bs @else - @endif</p>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-[10px] font-bold uppercase {{ $cot->moneda_base === 'usd' ? 'text-petal bg-field border-line' : 'text-petal bg-field border-line' }} px-2 py-1 rounded border">
                                        Base: {{ $cot->moneda_base }}
                                    </span>
                                    <a href="{{ route('cotizaciones.show', $cot->id) }}" class="btn-premium px-4 py-1.5 bg-well text-subtle text-xs flex items-center gap-1">
                                        <i class="fas fa-eye"></i> Detalle
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-sheet p-10 rounded-2xl text-center shadow">
                <p class="font-bold text-subtle">No hay clientes aún</p>
            </div>
        @endforelse
    </div>

</div>
@endsection

@section('styles')
<style>
    /* Table specific styles index */
    .table-premium th { text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; color: var(--label); font-weight: 700; padding: 12px 16px; border-bottom: 2px solid var(--line); }
    .table-premium td { padding: 16px; border-bottom: 1px solid var(--line); vertical-align: middle; }
    .row-hover:hover { background-color: var(--shell); }
    
    .badge { padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; border: 1px solid transparent; }
    .badge.pend { background: var(--field); color: var(--tint); border-color: var(--line); }
    .badge.aprob { background: #172923; color: var(--good); border-color: var(--line); }
    .badge.rech { background: #302025; color: var(--bad); border-color: var(--line); }
    .badge.def { background: var(--line); color: var(--muted); border-color: var(--line); }
</style>
@endsection

@section('scripts')
<script>
function toggleAccordion(id) {
    const el = document.getElementById(id);
    if (el) {
        el.classList.toggle('hidden');
    }
}
</script>
@endsection
