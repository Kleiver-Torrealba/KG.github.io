@extends('admin.layouts.admin')

@section('title', 'Inversiones y Gastos')

@section('content')
<div class="max-w-7xl mx-auto px-6 pt-10">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-semibold text-ink flex items-center gap-2">
                <i class="fas fa-piggy-bank text-petal"></i> Inversiones y Gastos
            </h1>
            <p class="text-subtle text-sm font-medium mt-1">Registra los gastos del negocio para calcular la ganancia neta real.</p>
        </div>
    </div>

    {{-- Resumen --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
        <div class="rounded-[20px] p-6 text-white" style="background:var(--field); box-shadow: 0 10px 25px rgba(158,123,159,0.3);">
            <p class="text-petal text-xs font-bold uppercase mb-2">Total Invertido USD</p>
            <p class="text-3xl font-semibold">$ {{ number_format($totalUsd, 2) }}</p>
        </div>
        <div class="rounded-[20px] p-6 text-white" style="background:var(--field); box-shadow: 0 10px 25px rgba(16, 40, 32,0.3);">
            <p class="text-subtle text-xs font-bold uppercase mb-2">Total Invertido Bs</p>
            <p class="text-3xl font-semibold">{{ number_format($totalBs, 2) }} <span class="text-lg font-bold opacity-60">Bs</span></p>
        </div>
        <div class="card-premium p-6 flex items-center justify-center">
            <a href="{{ route('admin.estadisticas.index') }}" class="btn-premium px-6 py-3 text-white text-sm" style="background:var(--field);">
                <i class="fas fa-chart-line"></i> Ver Estadísticas Completas
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Formulario de nueva inversión --}}
        <div class="card-premium p-6">
            <h2 class="font-semibold text-ink mb-5 flex items-center gap-2">
                <i class="fas fa-plus-circle text-petal"></i> Registrar Inversión
            </h2>

            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-good-bg text-good font-semibold text-sm flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.inversiones.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-subtle mb-1 uppercase tracking-wide">Descripción *</label>
                    <input type="text" name="descripcion" required placeholder="Ej: Compra de equipos de oficina"
                        class="w-full border border-line rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-plum focus:border-transparent outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-subtle mb-1 uppercase tracking-wide">Monto USD *</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-subtle font-bold">$</span>
                        <input type="number" name="monto_usd" required min="0" step="0.01" placeholder="0.00"
                            class="w-full border border-line rounded-xl px-4 py-3 pl-8 text-sm font-semibold focus:ring-2 focus:ring-plum focus:border-transparent outline-none transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-subtle mb-1 uppercase tracking-wide">Categoría *</label>
                    <select name="categoria" required class="w-full border border-line rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-plum outline-none transition-all">
                        @foreach(\App\Models\Inversion::$categorias as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-subtle mb-1 uppercase tracking-wide">Fecha *</label>
                    <input type="date" name="fecha" required value="{{ now()->format('Y-m-d') }}"
                        class="w-full border border-line rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-plum outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-subtle mb-1 uppercase tracking-wide">Notas (opcional)</label>
                    <textarea name="notas" rows="3" placeholder="Información adicional..."
                        class="w-full border border-line rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-plum outline-none transition-all resize-none"></textarea>
                </div>
                <button type="submit" class="btn-premium w-full py-3 text-white text-sm" style="background:var(--field);">
                    <i class="fas fa-save"></i> Guardar Inversión
                </button>
            </form>
        </div>

        {{-- Lista de inversiones --}}
        <div class="lg:col-span-2 card-premium overflow-hidden">
            <div class="px-6 py-5 border-b border-line flex justify-between items-center">
                <h2 class="font-semibold text-ink">Historial de Inversiones</h2>
                <span class="text-xs text-subtle font-semibold">{{ $inversiones->total() }} registros</span>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-line bg-well">
                        <th class="text-left px-5 py-4 text-subtle font-bold text-xs uppercase">Descripción</th>
                        <th class="text-left px-5 py-4 text-subtle font-bold text-xs uppercase">Categoría</th>
                        <th class="text-left px-5 py-4 text-subtle font-bold text-xs uppercase">Monto</th>
                        <th class="text-left px-5 py-4 text-subtle font-bold text-xs uppercase">Fecha</th>
                        <th class="text-left px-5 py-4 text-subtle font-bold text-xs uppercase"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inversiones as $inv)
                    <tr class="border-b border-line hover:bg-well transition-colors">
                        <td class="px-5 py-4">
                            <p class="font-semibold text-ink">{{ $inv->descripcion }}</p>
                            @if($inv->notas)
                                <p class="text-xs text-subtle mt-0.5">{{ Str::limit($inv->notas, 40) }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-field text-petal">
                                {{ \App\Models\Inversion::$categorias[$inv->categoria] ?? ucfirst($inv->categoria) }}
                            </span>
                        </td>
                        <td class="px-5 py-4 font-bold text-petal">$ {{ number_format($inv->monto_usd, 2) }}</td>
                        <td class="px-5 py-4 text-subtle font-medium">{{ $inv->fecha->format('d/m/Y') }}</td>
                        <td class="px-5 py-4">
                            <form action="{{ route('admin.inversiones.destroy', $inv) }}" method="POST" onsubmit="return confirm('¿Eliminar esta inversión?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-bad-bg text-bad hover:bg-bad-bg transition-colors flex items-center justify-center">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-subtle font-semibold">No hay inversiones registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-5 py-4">{{ $inversiones->links() }}</div>
        </div>
    </div>

</div>
@endsection
