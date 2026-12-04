@extends('dev.layouts.dev')

@section('title', 'Backups del Sistema')
@section('breadcrumb-dev', 'backups')

@section('content')
<div class="max-w-7xl mx-auto px-6 pt-10">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('dev.panel') }}" class="btn-premium bg-sheet border border-line text-subtle px-4 py-2 text-sm">
                 Panel Dev
            </a>
            <div>
                <h1 class="text-2xl font-semibold text-ink">Historial de Backups</h1>
                <p class="text-subtle text-sm font-medium">Registro de todos los cambios críticos del sistema</p>
            </div>
        </div>
        <a href="{{ route('dev.exportar') }}" class="btn-premium px-5 py-3 text-sm text-white" style="background:var(--field);">
            <i class="fas fa-download"></i> Exportar JSON Completo
        </a>
    </div>

    {{-- Filtros --}}
    <form method="GET" class="card-premium p-5 mb-6 flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-xs font-bold text-subtle uppercase mb-1">Tabla</label>
            <select name="tabla" class="border border-line rounded-xl px-4 py-2 text-sm font-semibold outline-none focus:ring-2 focus:ring-plum">
                <option value="">— Todas —</option>
                @foreach($tablas as $tabla)
                    <option value="{{ $tabla }}" {{ request('tabla') == $tabla ? 'selected' : '' }}>{{ ucfirst($tabla) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-subtle uppercase mb-1">Acción</label>
            <select name="accion" class="border border-line rounded-xl px-4 py-2 text-sm font-semibold outline-none focus:ring-2 focus:ring-plum">
                <option value="">— Todas —</option>
                <option value="created" {{ request('accion') == 'created' ? 'selected' : '' }}>Creado</option>
                <option value="updated" {{ request('accion') == 'updated' ? 'selected' : '' }}>Actualizado</option>
                <option value="deleted" {{ request('accion') == 'deleted' ? 'selected' : '' }}>Eliminado</option>
            </select>
        </div>
        <button type="submit" class="btn-premium px-5 py-2 text-sm text-white" style="background:var(--field);">
            <i class="fas fa-filter"></i> Filtrar
        </button>
        <a href="{{ route('dev.backups') }}" class="btn-premium px-4 py-2 text-sm bg-sheet border border-line text-subtle">
            <i class="fas fa-times"></i> Limpiar
        </a>
    </form>

    {{-- Tabla --}}
    <div class="card-premium overflow-hidden mb-10">
        <div class="px-6 py-4 border-b border-line flex justify-between items-center">
            <h2 class="font-semibold text-ink">{{ $backups->total() }} registros encontrados</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-line bg-well">
                        <th class="text-left px-5 py-3 text-subtle font-bold text-xs uppercase">#</th>
                        <th class="text-left px-5 py-3 text-subtle font-bold text-xs uppercase">Tabla</th>
                        <th class="text-left px-5 py-3 text-subtle font-bold text-xs uppercase">Reg. ID</th>
                        <th class="text-left px-5 py-3 text-subtle font-bold text-xs uppercase">Acción</th>
                        <th class="text-left px-5 py-3 text-subtle font-bold text-xs uppercase">Autor</th>
                        <th class="text-left px-5 py-3 text-subtle font-bold text-xs uppercase">Fecha</th>
                        <th class="text-left px-5 py-3 text-subtle font-bold text-xs uppercase"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($backups as $b)
                    <tr class="border-b border-line hover:bg-well transition-colors">
                        <td class="px-5 py-3 text-subtle font-mono text-xs">{{ $b->id }}</td>
                        <td class="px-5 py-3 font-bold text-petal">{{ ucfirst($b->tabla) }}</td>
                        <td class="px-5 py-3 font-mono text-sm text-subtle">#{{ $b->registro_id }}</td>
                        <td class="px-5 py-3">
                            @php
                                $colors = ['deleted' => 'rose', 'created' => 'emerald', 'updated' => 'amber'];
                                $icons  = ['deleted' => 'fa-trash', 'created' => 'fa-plus', 'updated' => 'fa-edit'];
                                $c = $colors[$b->accion] ?? 'slate';
                                $ic = $icons[$b->accion] ?? 'fa-circle';
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-{{ $c }}-100 text-{{ $c }}-700">
                                <i class="fas {{ $ic }}"></i> {{ ucfirst($b->accion) }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-subtle font-semibold">{{ $b->autor_nombre ?? '—' }}</td>
                        <td class="px-5 py-3 text-subtle text-xs font-medium whitespace-nowrap">
                            {{ $b->created_at->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="px-5 py-3">
                            @if($b->accion === 'deleted')
                            <form action="{{ route('dev.restaurar', $b->id) }}" method="POST" onsubmit="return confirm('¿Restaurar este registro?')">
                                @csrf
                                <button type="submit" class="btn-premium px-3 py-1.5 text-xs text-white" style="background:var(--field);">
                                    <i class="fas fa-undo"></i> Restaurar
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-5 py-12 text-center text-subtle font-semibold">No hay backups registrados aún.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $backups->links() }}</div>
    </div>
</div>
@endsection
