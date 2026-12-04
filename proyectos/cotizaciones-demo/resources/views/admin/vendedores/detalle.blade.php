@extends('admin.layouts.admin')

@section('title', 'Detalle Vendedor')

@section('content')
<div class="max-w-7xl mx-auto px-6 pt-10">

    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.vendedores.historial') }}" class="btn-premium bg-sheet border border-line text-subtle px-4 py-2 text-sm">
             Volver
        </a>
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl overflow-hidden border-2 border-line">
                @if($vendedor->foto)
                    <img src="{{ asset('storage/'.$vendedor->foto) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-xl font-semibold text-white" style="background:var(--field)">{{ strtoupper(substr($vendedor->name,0,1)) }}</div>
                @endif
            </div>
            <div>
                <h1 class="text-2xl font-semibold text-ink">{{ $vendedor->name }}</h1>
                <p class="text-subtle text-sm">Vendedor #{{ $vendedor->numero_vendedor }} · Registro de actividad completa</p>
            </div>
        </div>
    </div>

    {{-- Resumen --}}
    <div class="grid grid-cols-3 gap-5 mb-8">
        <div class="rounded-[20px] p-6 text-white" style="background:var(--field); box-shadow: 0 10px 25px rgba(16,185,129,0.3)">
            <p class="text-good text-xs font-bold uppercase mb-1">Cotizaciones Aprobadas</p>
            <p class="text-4xl font-semibold">{{ $totalAprobadas }}</p>
        </div>
        <div class="rounded-[20px] p-6 text-white" style="background:var(--field); box-shadow: 0 10px 25px rgba(244,63,94,0.3)">
            <p class="text-bad text-xs font-bold uppercase mb-1">Cotizaciones Rechazadas</p>
            <p class="text-4xl font-semibold">{{ $totalRechazadas }}</p>
        </div>
        <div class="rounded-[20px] p-6 text-white" style="background:var(--field); box-shadow: 0 10px 25px rgba(158,123,159,0.3)">
            <p class="text-petal text-xs font-bold uppercase mb-1">Monto Total Aprobado</p>
            <p class="text-3xl font-semibold">$ {{ number_format($montoAprobado, 2) }}</p>
        </div>
    </div>

    {{-- TABLA 1: Cotizaciones propias que fueron procesadas --}}
    <div class="card-premium overflow-hidden mb-8">
        <div class="px-6 py-5 border-b border-line flex items-center gap-3">
            <span class="text-petal text-lg"><i class="fas fa-file-invoice-dollar"></i></span>
            <div>
                <h2 class="font-semibold text-ink">Cotizaciones Propias del Vendedor ({{ $misCotizaciones->total() }})</h2>
                <p class="text-xs text-subtle font-medium">Cotizaciones creadas por {{ $vendedor->name }} que fueron aprobadas o rechazadas</p>
            </div>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-well">
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">#Cot</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Cliente</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Total USD</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Resultado</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Decidido por</th>
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">Fecha</th>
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
                                <i class="fas fa-check-circle"></i> APROBADA
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-bad-bg text-bad">
                                <i class="fas fa-times-circle"></i> RECHAZADA
                            </span>
                            @if($cot->motivo_rechazo)
                                <p class="text-xs text-subtle mt-1">{{ $cot->motivo_rechazo }}</p>
                            @endif
                        @endif
                    </td>
                    <td class="px-6 py-4 text-subtle text-xs font-medium">
                        @if($cot->aprobador)
                            <span class="font-bold text-ink">{{ $cot->aprobador->name }}</span>
                            <span class="text-subtle ml-1">({{ $cot->accion_por_rol === 'admin' ? 'Admin' : 'Vendedor' }})</span>
                        @else
                            <span class="text-caption">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-subtle font-medium">
                        @if($cot->aprobado_rechazado_at)
                            <span class="font-bold text-ink">{{ \Carbon\Carbon::parse($cot->aprobado_rechazado_at)->format('d/m/Y') }}</span>
                            <span class="text-subtle"> {{ \Carbon\Carbon::parse($cot->aprobado_rechazado_at)->format('H:i') }}</span>
                        @else
                            {{ $cot->updated_at->format('d/m/Y H:i') }}
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-subtle font-semibold">Este vendedor no tiene cotizaciones procesadas aún.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">{{ $misCotizaciones->links() }}</div>
    </div>

    {{-- TABLA 2: Cotizaciones que este vendedor aprobó/rechazó como decisor --}}
    <div class="card-premium overflow-hidden mb-10">
        <div class="px-6 py-5 border-b border-line flex items-center gap-3">
            <span class="text-petal text-lg"><i class="fas fa-gavel"></i></span>
            <div>
                <h2 class="font-semibold text-ink">Decisiones Tomadas por este Vendedor ({{ $accionesComoAprobador->total() }})</h2>
                <p class="text-xs text-subtle font-medium">Cotizaciones que {{ $vendedor->name }} aprobó o rechazó (como aprobador)</p>
            </div>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-well">
                    <th class="text-left px-6 py-4 text-subtle font-bold text-xs uppercase">#Cot</th>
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
                    <td class="px-6 py-4 text-subtle">{{ $cot->vendedor?->name ?? '—' }}</td>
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
                            @if($cot->motivo_rechazo)
                                <p class="text-xs text-subtle mt-1">{{ $cot->motivo_rechazo }}</p>
                            @endif
                        @endif
                    </td>
                    <td class="px-6 py-4 text-subtle font-medium">
                        @if($cot->aprobado_rechazado_at)
                            <span class="font-bold text-ink">{{ \Carbon\Carbon::parse($cot->aprobado_rechazado_at)->format('d/m/Y') }}</span>
                            <span class="text-subtle"> {{ \Carbon\Carbon::parse($cot->aprobado_rechazado_at)->format('H:i') }}</span>
                        @else
                            {{ $cot->updated_at->format('d/m/Y H:i') }}
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-subtle font-semibold">Este vendedor no ha tomado decisiones sobre cotizaciones.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">{{ $accionesComoAprobador->links() }}</div>
    </div>
</div>
@endsection
