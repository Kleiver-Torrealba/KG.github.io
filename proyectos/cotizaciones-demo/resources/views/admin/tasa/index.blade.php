@extends('admin.layouts.admin')

@section('title', 'Tasas y Vigencias | Cotizaciones Demo')

@section('content')
<style>
    :root {
        --primary: var(--plum);
        --secondary: var(--plum);
        --accent: var(--tint);
    }
    .glass-panel {
        background:var(--panel);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
    }
    .gradient-text {
        background:var(--field);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .tasa-card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(220, 232, 223, 0.8);
    }
    .tasa-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.1);
        border-color: var(--primary);
    }
    .input-premium-focus {
        transition: all 0.3s ease;
    }
    .input-premium-focus:focus {
        box-shadow: 0 0 0 4px rgba(158,123,159, 0.15);
        border-color: var(--primary);
        transform: scale(1.01);
    }
</style>

<div class="max-w-7xl mx-auto px-6 pt-12 pb-24">
    
    <!-- HEADER SECTON -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8 mb-12">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-field text-petal text-[10px] font-semibold uppercase tracking-[0.2em] mb-4">
                <i class="fas fa-sync-alt "></i> Panel de Control Financiero
            </div>
            <h1 class="text-4xl md:text-5xl font-semibold text-ink tracking-tight">Tasas y <span class="gradient-text">Vigencias</span></h1>
            <p class="text-subtle font-medium text-lg mt-2">Control centralizado de conversión de divisas y márgenes de validez.</p>
        </div>
        
        @if(session('success'))
            <div class="bg-good-bg text-white px-6 py-4 rounded-2xl  shadow-none flex items-center gap-4 animate-fade-in-right">
                <div class="w-8 h-8 rounded-full bg-field flex items-center justify-center">
                    <i class="fas fa-check"></i>
                </div>
                <span class="font-bold tracking-tight">{{ session('success') }}</span>
            </div>
        @endif
    </div>

    @php
        $base = $tasas['BASE']?->tasa_base ?? 0;
    @endphp

    <div class="grid lg:grid-cols-3 gap-8">
        
        <!-- SIDEBAR: VISUALIZACIÓN EN TIEMPO REAL -->
        <div class="lg:col-span-1 space-y-6">
            <h3 class="text-xs font-semibold text-subtle uppercase tracking-[0.2em] px-1">Valores Actuales</h3>
            
            @foreach($tasas as $tipo => $tasa)
                @php
                    $nombre = match($tipo) {
                        'BASE' => 'Tasa Operativa',
                        'VERDADERA' => 'Tasa BCV (Oficial)',
                        default => "Vigencia $tipo"
                    };
                    $icon = match($tipo) {
                        'BASE' => 'fa-hand-holding-dollar',
                        'VERDADERA' => 'fa-building-columns',
                        default => 'fa-hourglass-half'
                    };
                    $color = match($tipo) {
                        'BASE' => 'indigo',
                        'VERDADERA' => 'emerald',
                        default => 'slate'
                    };
                @endphp
                
                <div class="card-premium p-5 tasa-card bg-sheet relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 opacity-[0.03] text-6xl">
                        <i class="fas {{ $icon }}"></i>
                    </div>
                    
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-10 h-10 rounded-xl bg-{{ $color }}-50 text-{{ $color }}-600 flex items-center justify-center text-lg">
                            <i class="fas {{ $icon }}"></i>
                        </div>
                        <span class="text-[10px] font-semibold text-subtle uppercase tracking-widest">{{ $nombre }}</span>
                    </div>

                    @if($tasa)
                        <div>
                            @if(in_array($tipo, ['24H','5D','15D','30D']) && $base)
                                @php
                                    $porcentaje = $tasa->porcentaje_real;
                                    $valorCalculado = round($base * ($porcentaje / 100), 4);
                                    $porcentaje_formateado = rtrim(rtrim(number_format($porcentaje, 4, ',', '.'), '0'), ',');
                                @endphp
                                <div class="flex items-baseline gap-2">
                                    <span class="text-3xl font-semibold text-ink tracking-tighter">{{ number_format($valorCalculado, 2, ',', '.') }}</span>
                                    <span class="text-xs font-bold text-subtle">Bs</span>
                                </div>
                                <div class="mt-2 flex items-center gap-2">
                                    <span class="text-[10px] font-bold text-{{ $color }}-600 bg-{{ $color }}-50 px-2 py-0.5 rounded-full border border-{{ $color }}-100">
                                        +{{ $porcentaje_formateado }}%
                                    </span>
                                    <span class="text-[9px] text-subtle font-bold uppercase tracking-tighter">Sobre base</span>
                                </div>
                            @else
                                <div class="flex items-baseline gap-2">
                                    <span class="text-3xl font-semibold text-ink tracking-tighter">
                                        {{ number_format($tipo === 'BASE' ? $tasa->tasa_base : $tasa->usd_to_bs, 2, ',', '.') }}
                                    </span>
                                    <span class="text-xs font-bold text-subtle">Bs</span>
                                </div>
                            @endif
                            <div class="mt-4 pt-4 border-t border-line flex items-center justify-between">
                                <span class="text-[9px] text-subtle font-bold uppercase tracking-widest">Sincronizado</span>
                                <span class="text-[9px] text-subtle font-bold">{{ \Carbon\Carbon::parse($tasa->fecha)->diffForHumans() }}</span>
                            </div>
                        </div>
                    @else
                        <div class="py-4">
                            <span class="text-sm font-bold text-caption italic">No configurada</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- MAIN PANEL: FORMULARIO DE ACTUALIZACIÓN -->
        <div class="lg:col-span-2">
            <div class="glass-panel rounded-[20px] overflow-hidden border border-line ">
                <div class="bg-field p-8 text-white relative">
                    <div class="absolute top-0 right-0 p-10 opacity-10 pointer-events-none">
                        <i class="fas fa-gears text-8xl"></i>
                    </div>
                    <h2 class="text-2xl font-semibold tracking-tight mb-2">Editor Maestro de Divisas</h2>
                    <p class="text-subtle text-sm font-medium">Actualiza los valores base y ajusta los márgenes dinámicos del sistema.</p>
                </div>

                <form action="{{ route('admin.tasa.actualizar') }}" method="POST" class="p-10 space-y-12">
                    @csrf

                    <!-- SECCIÓN TASAS BASE -->
                    <div class="grid md:grid-cols-2 gap-10">
                        <!-- Tasa BASE -->
                        <div class="space-y-4">
                            <label class="flex items-center gap-3 text-xs font-semibold text-subtle uppercase tracking-[0.2em] ml-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-active shadow-[0_0_10px_rgba(13, 148, 136,0.5)]"></span>
                                Tasa de Venta (Base)
                            </label>
                            <div class="relative group">
                                <div class="absolute left-6 top-1/2 -translate-y-1/2 text-2xl group-focus-within:scale-110 transition-transform"><i class="fas fa-money-bill-wave" aria-hidden="true"></i></div>
                                <input type="number" step="0.000001" name="tasas[BASE]" value="{{ $tasas['BASE']?->tasa_base ?? '' }}" required
                                       class="w-full pl-20 pr-8 py-6 rounded-3xl bg-well border-2 border-line text-2xl font-semibold text-ink input-premium-focus uppercase tracking-tight"
                                       placeholder="0,00">
                                <div class="absolute right-6 top-1/2 -translate-y-1/2 font-semibold text-caption pointer-events-none text-sm">Bs / $</div>
                            </div>
                            <p class="text-[10px] text-subtle font-bold leading-relaxed px-2 italic">
                                * Este valor define el precio de venta estándar para sus cotizaciones.
                            </p>
                        </div>

                        <!-- Tasa BCV -->
                        <div class="space-y-4">
                            <label class="flex items-center gap-3 text-xs font-semibold text-subtle uppercase tracking-[0.2em] ml-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-good-bg shadow-[0_0_10px_rgba(16,185,129,0.5)]"></span>
                                Tasa BCV Oficial
                            </label>
                            <div class="relative group">
                                <div class="absolute left-6 top-1/2 -translate-y-1/2 text-2xl group-focus-within:scale-110 transition-transform"><i class="fas fa-building-columns" aria-hidden="true"></i></div>
                                <input type="number" step="0.000001" name="tasas[VERDADERA]" value="{{ $tasas['VERDADERA']?->usd_to_bs ?? '' }}" required
                                       class="w-full pl-20 pr-8 py-6 rounded-3xl bg-well border-2 border-line text-2xl font-semibold text-ink input-premium-focus uppercase tracking-tight"
                                       placeholder="0,00">
                                <div class="absolute right-6 top-1/2 -translate-y-1/2 font-semibold text-caption pointer-events-none text-sm">Bs / $</div>
                            </div>
                            <p class="text-[10px] text-subtle font-bold leading-relaxed px-2 italic">
                                * Valor oficial del Banco Central de Venezuela para reportes.
                            </p>
                        </div>
                    </div>

                    <!-- SECCIÓN MÁRGENES -->
                    <div class="pt-8 border-t border-line">
                        <div class="flex items-center justify-between mb-8">
                            <label class="flex items-center gap-3 text-xs font-semibold text-subtle uppercase tracking-[0.2em] ml-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-active"></span>
                                Configuración de Márgenes por Plazo
                            </label>
                            <span class="text-[10px] font-bold text-subtle bg-well px-3 py-1 rounded-full border border-line">Cálculo: (Base * %)</span>
                        </div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            @foreach(['24H','5D','15D','30D'] as $tipo)
                                <div class="space-y-3 p-4 rounded-3xl bg-well border border-line hover:bg-sheet hover: hover:shadow-none transition-all">
                                    <label class="text-[10px] font-semibold text-subtle uppercase tracking-widest block text-center">{{ $tipo }}</label>
                                    <div class="relative">
                                        <input type="number" step="0.0001" name="tasas[porcentaje_{{ $tipo }}]" value="{{ $tasas[$tipo]?->porcentaje_real ?? '' }}" required
                                               class="w-full text-center py-4 rounded-2xl bg-sheet border-2 border-line text-xl font-semibold text-petal focus:ring-0 focus:border-line outline-none transition-all">
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-petal font-semibold text-xs">%</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- BOTÓN ACCIÓN -->
                    <div class="pt-6">
                        <button type="submit" 
                                class="w-full group bg-field text-white p-6 rounded-3xl  shadow-none hover:bg-field transition-all flex items-center justify-center gap-4 active:scale-[0.98]">
                            <span class="text-lg font-semibold uppercase tracking-widest">CAMBIAR TASA</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
