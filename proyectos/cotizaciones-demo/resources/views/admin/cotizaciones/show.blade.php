@extends('admin.layouts.admin')

@section('title', 'Detalle de Cotización #' . $cotizacion->id)

@section('content')
<div class="gradient-header pb-32 pt-10 px-6">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="px-3 py-1 rounded-full text-[10px] font-semibold uppercase tracking-widest 
                    @if($cotizacion->estado === 'aprobada') bg-good-bg text-white @elseif($cotizacion->estado === 'pendiente') bg-active text-white @else bg-bad-bg text-white @endif">
                    {{ $cotizacion->estado }}
                </span>
                <span class="text-white/60 text-sm font-bold">Emitida el {{ $cotizacion->created_at->format('d/m/Y') }}</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-semibold text-white flex items-center gap-3">
                <span class="bg-field p-2 rounded-xl backdrop-blur-sm"><i class="fas fa-file-invoice" aria-hidden="true"></i></span>
                Cotización #{{ $id_format = str_pad($cotizacion->id, 5, '0', STR_PAD_LEFT) }}
            </h1>
            <p class="text-petal mt-2 font-medium opacity-90 italic">"{{ $cotizacion->comentarios ?: 'Sin comentarios adicionales' }}"</p>
        </div>
        
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('cotizaciones.pdf', $cotizacion->id) }}" target="_blank" class="btn-premium bg-sheet text-bad px-6 py-3  flex items-center gap-2 hover:bg-bad-bg border-none">
                <i class="fas fa-file-pdf"></i> Exportar PDF
            </a>
            <a href="{{ route('cotizaciones.edit', $cotizacion->id) }}" class="btn-premium bg-active text-white px-6 py-3  flex items-center gap-2 hover:bg-active border-none">
                <i class="fas fa-edit"></i> Editar
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto -mt-24 px-6 mb-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        {{-- COLUMNA INFO CLIENTE --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="card-premium p-6  bg-field backdrop-blur-xl border-line relative overflow-hidden">
                <!-- Decoración -->
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-field rounded-full -z-10 opacity-50"></div>
                
                <h3 class="text-lg font-semibold text-ink mb-6 flex items-center gap-2 border-b border-line pb-3">
                    <i class="fas fa-user-tie text-petal"></i> Datos del Cliente
                </h3>
                
                <div class="space-y-5">
                    <div class="flex items-center gap-4 p-3 bg-field rounded-2xl border border-line">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-sheet to-well text-white flex items-center justify-center font-bold text-2xl  shadow-none">
                            {{ substr($cotizacion->cliente_nombre, 0, 1) }}
                        </div>
                        <div class="flex-1">
                            <span class="block font-semibold text-ink leading-tight">{{ $cotizacion->cliente_nombre }}</span>
                            <span class="text-xs text-petal font-bold uppercase tracking-widest">Cliente / Empresa</span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 gap-3">
                        <div class="group p-3 hover:bg-well rounded-xl transition-colors border border-transparent hover:border-line">
                            <p class="text-[10px] text-subtle font-bold uppercase tracking-wider mb-1">Cédula / RIF</p>
                            <div class="flex items-center gap-2 text-ink">
                                <i class="fas fa-id-card text-petal"></i>
                                <p class="text-sm font-semibold">{{ $cotizacion->cliente_cedula }}</p>
                            </div>
                        </div>

                        <div class="group p-3 hover:bg-well rounded-xl transition-colors border border-transparent hover:border-line">
                            <p class="text-[10px] text-subtle font-bold uppercase tracking-wider mb-1">Correo Electrónico</p>
                            <div class="flex items-center gap-2 text-ink">
                                <i class="fas fa-envelope text-petal"></i>
                                <p class="text-sm font-semibold break-all">{{ $cotizacion->cliente_email ?: 'No registrado' }}</p>
                            </div>
                        </div>

                        <div class="group p-3 hover:bg-well rounded-xl transition-colors border border-transparent hover:border-line">
                            <p class="text-[10px] text-subtle font-bold uppercase tracking-wider mb-1">Teléfono</p>
                            <div class="flex items-center gap-2 text-ink">
                                <i class="fas fa-phone text-petal"></i>
                                <p class="text-sm font-semibold">{{ $cotizacion->cliente_telefono ?: 'No registrado' }}</p>
                            </div>
                        </div>

                        <div class="group p-3 hover:bg-well rounded-xl transition-colors border border-transparent hover:border-line">
                            <p class="text-[10px] text-subtle font-bold uppercase tracking-wider mb-1">Estado</p>
                            <div class="flex items-center gap-2 text-ink">
                                <i class="fas fa-map-marker-alt text-petal"></i>
                                <p class="text-sm font-semibold">{{ $cotizacion->cliente_estado ?: 'No registrado' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- GESTIÓN Y VENDEDOR --}}
            <div class="card-premium p-6 bg-field text-white relative overflow-hidden ring-1 ring-white/10">
                <div class="absolute right-0 bottom-0 opacity-10 transform translate-x-4 translate-y-4">
                    <i class="fas fa-shield-alt text-8xl"></i>
                </div>
                
                <h3 class="text-lg font-semibold mb-5 flex items-center gap-2 border-b border-line pb-3">
                    <i class="fas fa-user-shield text-petal"></i> Personal a Cargo
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between bg-field p-3 rounded-xl border border-line">
                        <div>
                            <span class="block text-[10px] font-bold text-white/40 uppercase tracking-widest mb-1">Vendedor</span>
                            <span class="font-semibold text-sm">{{ $cotizacion->vendedor->name ?? 'Sistema' }}</span>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-field flex items-center justify-center">
                            <i class="fas fa-user-edit text-petal text-xs"></i>
                        </div>
                    </div>

                    @if($cotizacion->aprobador)
                    <div class="flex items-center justify-between bg-good-bg p-3 rounded-xl border border-line">
                        <div>
                            <span class="block text-[10px] font-bold text-good uppercase tracking-widest mb-1">Aprobado por</span>
                            <span class="font-semibold text-sm">{{ $cotizacion->aprobador->name }}</span>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-good-bg flex items-center justify-center">
                            <i class="fas fa-check-double text-good text-xs"></i>
                        </div>
                    </div>
                    @endif

                    <div class="flex items-center justify-between bg-field p-3 rounded-xl border border-line">
                        <div>
                            <span class="block text-[10px] font-bold text-white/40 uppercase tracking-widest mb-1">Moneda Base</span>
                            <span class="font-semibold text-sm uppercase">{{ $cotizacion->moneda_base }}</span>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-field flex items-center justify-center">
                            <i class="fas fa-coins text-petal text-xs"></i>
                        </div>
                    </div>

                    <div class="flex items-center justify-between bg-field p-3 rounded-xl border border-line">
                        <div>
                            <span class="block text-[10px] font-bold text-white/40 uppercase tracking-widest mb-1">BCV</span>
                            <span class="font-semibold text-sm">{{ number_format($cotizacion->financial_summary['tasa'], 4, ',', '.') }} Bs</span>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-field flex items-center justify-center">
                            <i class="fas fa-chart-line text-petal text-xs"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MOTIVO RECHAZO --}}
            @if($cotizacion->estado === \App\Models\Cotizacion::ESTADO_RECHAZADA)
                <div class="card-premium p-6 border border-line bg-bad-bg">
                    <h3 class="text-lg font-semibold text-bad mb-4 flex items-center gap-2">
                        <i class="fas fa-ban"></i> Motivos del Rechazo
                    </h3>
                    <div class="space-y-3">
                        <div class="p-3 bg-sheet rounded-xl shadow-sm border border-line">
                            <p class="text-[10px] text-bad font-bold uppercase tracking-wider mb-1">Motivo Principal</p>
                            <p class="text-sm font-semibold text-bad">{{ $cotizacion->motivo_rechazo ?? 'No especificado' }}</p>
                        </div>
                        @if($cotizacion->producto_rechazo)
                            <div class="p-4 bg-bad-bg rounded-xl border border-line">
                                <p class="text-[10px] text-bad font-bold uppercase tracking-wider mb-1">Producto / Servicio</p>
                                <p class="text-sm font-semibold text-bad">{{ $cotizacion->producto_rechazo }}</p>
                            </div>
                        @endif
                        @if($cotizacion->detalle_rechazo)
                            <div class="p-4 bg-field rounded-xl border border-line italic text-bad text-sm font-medium">
                                "{{ $cotizacion->detalle_rechazo }}"
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- COLUMNA DETALLE PRODUCTOS --}}
        <div class="lg:col-span-8 space-y-8">
            <div class="card-premium overflow-hidden bg-field backdrop-blur-md">
                <div class="bg-well px-6 py-5 flex justify-between items-center border-b border-line">
                    <h3 class="text-lg font-bold text-ink flex items-center gap-2">
                        <i class="fas fa-box-open text-petal"></i> Ítems en Presupuesto
                    </h3>
                    <span class="bg-active text-white px-3 py-1 rounded-full text-xs font-semibold  shadow-none">
                        {{ $cotizacion->productos->count() }} PRODUCTOS
                    </span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto border-separate border-spacing-0">
                        <thead class="bg-well text-subtle">
                            <tr>
                                <th class="px-6 py-4 text-[10px] font-semibold uppercase tracking-wider text-center w-16">#</th>
                                <th class="px-6 py-4 text-[10px] font-semibold uppercase tracking-wider text-left">Descripción del Producto</th>
                                <th class="px-6 py-4 text-[10px] font-semibold uppercase tracking-wider text-center">Cantidad</th>
                                <th class="px-6 py-4 text-[10px] font-semibold uppercase tracking-wider text-right">Precio Unit. (Ref)</th>
                                <th class="px-6 py-4 text-[10px] font-semibold uppercase tracking-wider text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach($cotizacion->productos as $index => $p)
                                    @php
                                        $pivot = $p->pivot;
                                        $tasaVerdadera = $cotizacion->tasa_verdadera_valor ?? 1;
                                        $precioBs = $pivot->precio_unitario_bs;
                                        $precioUsd = $pivot->precio_unitario_usd;
                                        $subtotalBs = $pivot->subtotal_bs;
                                        $subtotalUsd = $pivot->subtotal_usd;
                                    @endphp
                                <tr class="hover:bg-field transition-all duration-200 group">
                                    <td class="px-6 py-5 text-center">
                                        <span class="text-xs font-semibold text-caption group-hover:text-petal transition-colors">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex flex-col gap-0.5">
                                            <span class="text-[10px] font-semibold text-petal uppercase tracking-tighter">{{ $p->codigo ?: 'S/C' }}</span>
                                            <span class="font-semibold text-ink text-sm leading-tight group-hover:text-petal transition-colors">{{ $p->nombre }}</span>
                                            @if($p->modelo)
                                                <span class="text-[11px] font-medium text-subtle italic">Modelo: {{ $p->modelo }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        <div class="inline-flex items-center px-3 py-1 bg-well rounded-lg text-ink text-xs font-semibold ring-1 ring-plum">
                                            {{ $pivot->cantidad }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-right font-mono text-sm">
                                        <span class="block font-bold text-subtle">${{ number_format($precioUsd, 2, ',', '.') }}</span>
                                        <span class="block text-[10px] font-bold text-subtle">{{ number_format($precioBs, 2, ',', '.') }} Bs</span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <span class="block font-semibold text-ink text-sm">${{ number_format($subtotalUsd, 2, ',', '.') }}</span>
                                        <span class="block text-[10px] font-semibold text-petal">{{ number_format($subtotalBs, 2, ',', '.') }} Bs</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- FOOTER CON TOTALES --}}
                @php $summary = $cotizacion->financial_summary; @endphp
                <div class="bg-sheet p-8 md:p-12 border-t-4 border-line">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        {{-- Columna para Notas/Descuento info --}}
                        <div class="space-y-6">
                            @if($cotizacion->descuento > 0)
                            <div class="bg-bad-bg border border-line p-5 rounded-3xl relative overflow-hidden">
                                <div class="absolute -right-2 -bottom-2 opacity-10">
                                    <i class="fas fa-tag text-5xl"></i>
                                </div>
                                <h4 class="text-bad font-semibold text-sm uppercase tracking-wider mb-2 flex items-center gap-2">
                                    <i class="fas fa-percentage"></i> Descuento Aplicado
                                </h4>
                                <p class="text-bad text-xs font-medium leading-relaxed">
                                    Se ha aplicado un {{ $cotizacion->descuento_tipo === 'porcentaje' ? $cotizacion->descuento.'%' : 'monto directo' }} 
                                    reduciendo el costo en <span class="font-semibold text-sm">${{ number_format($summary['descuento_usd'], 2) }}</span>.
                                </p>
                            </div>
                            @endif

                            <div class="bg-field border border-line p-5 rounded-3xl">
                                <h4 class="text-petal font-semibold text-sm uppercase tracking-wider mb-2 flex items-center gap-2">
                                    <i class="fas fa-info-circle"></i> Info. de Pago
                                </h4>
                                <ul class="text-[11px] text-petal font-bold space-y-1 opacity-80 uppercase tracking-tight">
                                    <li>• Precios sujetos a cambio según tasa BCV del día.</li>
                                    <li>• Tiempo de validez según condiciones generales.</li>
                                    @if($cotizacion->no_grabadas > 0)
                                        <li>• Incluye montos exentos / no grabados.</li>
                                    @endif
                                </ul>
                            </div>
                        </div>

                        {{-- Columna para Cuentas --}}
                        <div class="space-y-4">
                            <div class="space-y-2">
                                <div class="flex justify-between items-center px-4 py-2 hover:bg-well rounded-xl transition-colors">
                                    <span class="text-xs font-bold text-subtle uppercase tracking-widest">Subtotal</span>
                                    <div class="text-right">
                                        <span class="block font-bold text-ink text-sm">${{ number_format($summary['subtotal_usd'], 2) }}</span>
                                        <span class="block text-[10px] font-bold text-subtle">{{ number_format($summary['subtotal_bs'], 2, ',', '.') }} Bs</span>
                                    </div>
                                </div>
                                
                                @if($cotizacion->descuento > 0)
                                <div class="flex justify-between items-center px-4 py-2 bg-bad-bg rounded-xl">
                                    <span class="text-xs font-bold text-bad uppercase tracking-widest">Descuento</span>
                                    <div class="text-right">
                                        <span class="block font-semibold text-bad text-sm">-${{ number_format($summary['descuento_usd'], 2) }}</span>
                                        <span class="block text-[10px] font-bold text-bad">-{{ number_format($summary['descuento_bs'], 2, ',', '.') }} Bs</span>
                                    </div>
                                </div>
                                @endif

                                <div class="flex justify-between items-center px-4 py-2 hover:bg-well rounded-xl transition-colors">
                                    <span class="text-xs font-bold text-subtle uppercase tracking-widest">Base Imponible</span>
                                    <div class="text-right">
                                        <span class="block font-bold text-ink text-sm">${{ number_format($summary['base_usd'], 2) }}</span>
                                        <span class="block text-[10px] font-bold text-subtle">{{ number_format($summary['base_bs'], 2, ',', '.') }} Bs</span>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center px-4 py-2 hover:bg-well rounded-xl transition-colors">
                                    <span class="text-xs font-bold text-subtle uppercase tracking-widest">I.V.A (16%)</span>
                                    <div class="text-right">
                                        <span class="block font-bold text-ink text-sm">${{ number_format($summary['iva_usd'], 2) }}</span>
                                        <span class="block text-[10px] font-bold text-subtle">{{ number_format($summary['iva_bs'], 2, ',', '.') }} Bs</span>
                                    </div>
                                </div>

                                @if($cotizacion->no_grabadas > 0)
                                <div class="flex justify-between items-center px-4 py-2 bg-well rounded-xl">
                                    <span class="text-xs font-bold text-subtle uppercase tracking-widest">Exento / No Grab.</span>
                                    <div class="text-right">
                                        <span class="block font-semibold text-ink text-sm">${{ number_format($summary['no_grabadas_usd'], 2) }}</span>
                                        <span class="block text-[10px] font-bold text-subtle">{{ number_format($summary['no_grabadas_bs'], 2, ',', '.') }} Bs</span>
                                    </div>
                                </div>
                                @endif

                                <div class="h-px bg-well my-6"></div>

                                <div class="bg-gradient-to-br from-sheet to-well p-6 rounded-3xl  relative overflow-hidden group">
                                    
                                    <div class="relative z-10">
                                        <div class="flex justify-between items-end mb-1">
                                            <span class="text-[10px] font-semibold text-petal uppercase tracking-[0.3em]">Total General</span>
                                            <span class="text-[10px] font-bold text-white/40 uppercase">Ref. Moneda: {{ strtoupper($cotizacion->moneda_base) }}</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-4xl font-semibold text-white tracking-tighter shrink-0">${{ number_format($summary['total_usd'], 2) }}</span>
                                            <div class="text-right">
                                                <span class="block text-xl font-semibold text-petal tracking-tighter">{{ number_format($summary['total_bs'], 2, ',', '.') }} Bs</span>
                                                <span class="block text-[9px] font-bold text-white/30 uppercase tracking-widest">Saldo en Bolívares</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .gradient-header { background:var(--field); }
    .btn-premium { border-radius: 16px; font-size: 0.875rem; font-weight: 800; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid rgba(0,0,0,0.05); }
    .btn-premium:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.2); }
    table { border-collapse: separate; border-spacing: 0; }
    th { color: var(--muted) !important; }
</style>
@endsection
