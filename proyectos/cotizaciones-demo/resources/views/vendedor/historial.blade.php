@extends('admin.layouts.admin')

@section('title', 'Mi Historial')
@section('breadcrumb', 'Historial')
@section('page-title', 'Mi Historial de Acciones')

@section('content')
<div>

    {{-- MIS ACCIONES COMO APROBADOR/RECHAZADOR --}}
    <h2 style="font-size:14px;font-weight:800;color:var(--ink);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
        <i class="fas fa-gavel" style="color:var(--plum);"></i> Cotizaciones que Yo Aprobé / Rechacé
    </h2>

    <div class="card-premium overflow-hidden mb-10">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-well">
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">#</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Cliente</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Vendedor Origen</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Total USD</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Decisión</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Fecha y Hora</th>
                </tr>
            </thead>
            <tbody>
                @forelse($accionesComoAprobador as $cot)
                <tr class="border-b border-line hover:bg-well transition-colors">
                    <td class="px-6 py-4 font-bold text-petal">#{{ $cot->id }}</td>
                    <td class="px-6 py-4 font-semibold text-ink">{{ $cot->nombre_cliente }}</td>
                    <td class="px-6 py-4 text-subtle">
                        @if($cot->vendedor)
                            <div class="flex items-center gap-2">
                                @if($cot->vendedor->foto)
                                    <img src="{{ asset('storage/'.$cot->vendedor->foto) }}" class="w-7 h-7 rounded-full object-cover border-2 border-line">
                                @else
                                    <div class="w-7 h-7 rounded-full bg-field flex items-center justify-center text-petal text-xs font-bold">{{ strtoupper(substr($cot->vendedor->name,0,1)) }}</div>
                                @endif
                                {{ $cot->vendedor->name }}
                            </div>
                        @else
                            <span class="text-subtle">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 font-bold text-ink">$ {{ number_format($cot->total_usd, 2) }}</td>
                    <td class="px-6 py-4">
                        @if($cot->estado === 'aprobada')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-good-bg text-good">
                                <i class="fas fa-check-circle"></i> APROBADA
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-bad-bg text-bad">
                                <i class="fas fa-times-circle"></i> RECHAZADA
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-subtle font-medium">
                        @if($cot->aprobado_rechazado_at)
                            {{ \Carbon\Carbon::parse($cot->aprobado_rechazado_at)->format('d/m/Y H:i') }}
                        @else
                            <span class="text-caption">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-subtle font-semibold">Aún no has tomado acciones sobre cotizaciones.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">{{ $accionesComoAprobador->links() }}</div>
    </div>

    {{-- MIS COTIZACIONES PROPIAS (aprobadas/rechazadas) --}}
    <h2 class="text-lg font-semibold text-ink mb-4 flex items-center gap-2">
        <i class="fas fa-file-invoice text-petal"></i> Mis Cotizaciones Procesadas
    </h2>
    <div class="card-premium overflow-hidden mb-10">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-well">
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">#</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Cliente</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Total USD</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Resultado</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Procesada el</th>
                </tr>
            </thead>
            <tbody>
                @forelse($misCotizaciones as $cot)
                <tr class="border-b border-line hover:bg-well transition-colors">
                    <td class="px-6 py-4 font-bold text-petal">#{{ $cot->id }}</td>
                    <td class="px-6 py-4 font-semibold text-ink">{{ $cot->nombre_cliente }}</td>
                    <td class="px-6 py-4 font-bold text-ink">$ {{ number_format($cot->total_usd, 2) }}</td>
                    <td class="px-6 py-4">
                        @if($cot->estado === 'aprobada')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-good-bg text-good">
                                <i class="fas fa-check-circle"></i> Aprobada
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-bad-bg text-bad">
                                <i class="fas fa-times-circle"></i> Rechazada
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-subtle">
                        {{ $cot->aprobado_rechazado_at ? \Carbon\Carbon::parse($cot->aprobado_rechazado_at)->format('d/m/Y H:i') : $cot->updated_at->format('d/m/Y H:i') }}
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-10 text-center text-subtle font-semibold">No tienes cotizaciones procesadas aún.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">{{ $misCotizaciones->links() }}</div>
    </div>
</div>
@endsection
