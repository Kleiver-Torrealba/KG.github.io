@extends('admin.layouts.admin')

@section('title', 'Estadísticas Financieras')

@section('content')
<div class="max-w-7xl mx-auto px-6 pt-10">

    <div class="mb-8">
        <h1 class="text-3xl font-semibold text-ink flex items-center gap-3">
            <i class="fas fa-chart-line text-petal"></i> Estadísticas Financieras
        </h1>
        <p class="text-subtle font-medium mt-1">Vista completa de ingresos, inversiones y rendimiento del equipo</p>
    </div>

    {{-- KPIs principales --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
        {{-- Ingresos --}}
        <div class="rounded-[20px] p-6 text-white relative overflow-hidden" style="background:var(--field); box-shadow: 0 10px 30px rgba(16,185,129,0.35);">
            <i class="fas fa-arrow-trend-up absolute right-4 bottom-4 text-6xl opacity-10"></i>
            <p class="text-good text-xs font-bold uppercase tracking-widest mb-2">Total Ingresos USD</p>
            <p class="text-3xl font-semibold">${{ number_format($totalIngresosUsd, 2) }}</p>
            <p class="text-good text-xs mt-1">{{ number_format($totalIngresosBs, 2) }} Bs</p>
        </div>
        {{-- Inversiones --}}
        <div class="rounded-[20px] p-6 text-white relative overflow-hidden" style="background:var(--field); box-shadow: 0 10px 30px rgba(158,123,159,0.35);">
            <i class="fas fa-piggy-bank absolute right-4 bottom-4 text-6xl opacity-10"></i>
            <p class="text-petal text-xs font-bold uppercase tracking-widest mb-2">Total Inversiones USD</p>
            <p class="text-3xl font-semibold">${{ number_format($totalInversionesUsd, 2) }}</p>
            <a href="{{ route('admin.inversiones.index') }}" class="text-petal text-xs mt-1 hover:text-white flex items-center gap-1">
                <i class="fas fa-external-link-alt text-[10px]"></i> Ver detalle
            </a>
        </div>
        {{-- Ganancia Neta --}}
        <div class="rounded-[20px] p-6 text-white relative overflow-hidden" style="background: {{ $gananciaNeta >= 0 ? 'linear-gradient(135deg, #0ea5e9, #0284c7)' : 'linear-gradient(135deg, var(--bad), #e11d48)' }}; box-shadow: 0 10px 30px rgba(14,165,233,0.3);">
            <i class="fas fa-wallet absolute right-4 bottom-4 text-6xl opacity-10"></i>
            <p class="text-petal text-xs font-bold uppercase tracking-widest mb-2">Ganancia Neta</p>
            <p class="text-3xl font-semibold">{{ $gananciaNeta >= 0 ? '+' : '' }}${{ number_format($gananciaNeta, 2) }}</p>
            <p class="text-petal text-xs mt-1">Total de pedidos aceptados</p>
        </div>
        {{-- Pérdidas (rechazadas) --}}
        <div class="rounded-[20px] p-6 text-white relative overflow-hidden" style="background:var(--field); box-shadow: 0 10px 30px rgba(245,158,11,0.3);">
            <i class="fas fa-ban absolute right-4 bottom-4 text-6xl opacity-10"></i>
            <p class="text-petal text-xs font-bold uppercase tracking-widest mb-2">Venta Perdida (Rechazada)</p>
            <p class="text-3xl font-semibold">${{ number_format($totalPerdidasUsd, 2) }}</p>
            <p class="text-petal text-xs mt-1">Cotizaciones rechazadas</p>
        </div>
    </div>

    {{-- Gráfico Mensual --}}
    <div class="card-premium p-8 mb-8">
        <h2 class="text-lg font-semibold text-ink mb-6 flex items-center gap-2">
            <i class="fas fa-chart-bar text-petal"></i> Evolución Mensual (últimos 6 meses)
        </h2>
        <canvas id="chartMensual" height="80"></canvas>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8">
        {{-- Inversiones por categoría --}}
        <div class="card-premium p-6">
            <h2 class="text-lg font-semibold text-ink mb-5 flex items-center gap-2">
                <i class="fas fa-tags text-petal"></i> Inversiones por Categoría
            </h2>
            @forelse($inversionesPorCategoria as $cat)
            @php
                $total = $totalInversionesUsd > 0 ? ($cat->total / $totalInversionesUsd) * 100 : 0;
                $catNombre = \App\Models\Inversion::$categorias[$cat->categoria] ?? ucfirst($cat->categoria);
            @endphp
            <div class="mb-4">
                <div class="flex justify-between mb-1">
                    <span class="text-sm font-bold text-ink">{{ $catNombre }}</span>
                    <span class="text-sm font-semibold text-petal">$ {{ number_format($cat->total, 2) }}</span>
                </div>
                <div class="w-full bg-well rounded-full h-2">
                    <div class="h-2 rounded-full bg-gradient-to-r from-sheet to-well" style="width: {{ min($total, 100) }}%"></div>
                </div>
                <p class="text-xs text-subtle mt-0.5">{{ number_format($total, 1) }}% del total</p>
            </div>
            @empty
            <p class="text-subtle font-semibold py-4 text-center">No hay inversiones registradas</p>
            @endforelse
            <div class="mt-4 pt-4 border-t border-line">
                <a href="{{ route('admin.inversiones.index') }}" class="btn-premium w-full py-3 text-sm text-white text-center block" style="background:var(--field);">
                    <i class="fas fa-plus"></i> Registrar Inversión
                </a>
            </div>
        </div>

        {{-- Top Vendedores --}}
        <div class="card-premium p-6">
            <h2 class="text-lg font-semibold text-ink mb-5 flex items-center gap-2">
                <i class="fas fa-trophy text-petal"></i> Top Vendedores
            </h2>
            @forelse($vendedoresTop as $i => $v)
            <div class="flex items-center gap-4 mb-4">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold shrink-0
                    {{ $i === 0 ? 'bg-field text-petal' : ($i === 1 ? 'bg-well text-subtle' : 'bg-field text-petal') }}">
                    {{ $i + 1 }}
                </div>
                <div class="w-10 h-10 rounded-xl overflow-hidden shrink-0">
                    @if($v->foto)
                        <img src="{{ asset('storage/'.$v->foto) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center font-semibold text-petal bg-field text-sm">
                            {{ strtoupper(substr($v->name,0,1)) }}
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <p class="font-bold text-ink text-sm">{{ $v->name }}</p>
                    <p class="text-xs text-subtle">{{ $v->total_cotizaciones }} cotizaciones</p>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-good text-sm">$ {{ number_format($v->total_aprobadas_usd ?? 0, 2) }}</p>
                    <p class="text-xs text-subtle">facturado</p>
                </div>
            </div>
            @empty
            <p class="text-subtle font-semibold py-4 text-center">No hay vendedores aún.</p>
            @endforelse
            <div class="mt-4 pt-4 border-t border-line">
                <a href="{{ route('admin.vendedores.historial') }}" class="btn-premium w-full py-3 text-sm text-white text-center block" style="background:var(--field);">
                    <i class="fas fa-users"></i> Ver Historial Completo
                </a>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script type="application/json" id="monthly-data">@json($meses)</script>
@vite('resources/js/statistics.js')
@endsection
