@extends('admin.layouts.admin')

@section('title', 'Gestión de Clientes')

@section('content')
<div class="max-w-7xl mx-auto px-6 pt-10">

    <!-- CABECERA -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-semibold text-ink tracking-tight">Clientes</h1>
            <p class="text-subtle font-medium">Administra la base de datos de tus clientes.</p>
        </div>
        <a href="{{ route('admin.clientes.create') }}" class="btn-premium px-6 py-3 bg-active text-white  shadow-none flex items-center justify-center gap-2">
            <i class="fas fa-plus"></i> Nuevo Cliente
        </a>
    </div>

    <!-- TABLA DE CLIENTES -->
    <div class="card-premium border border-line p-0 overflow-hidden  shadow-none">
        <div class="overflow-x-auto">
            <table class="min-w-full table-premium">
                <thead class="bg-well border-b border-line">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-subtle uppercase tracking-widest">Nombre / Razón Social</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-subtle uppercase tracking-widest">Cédula / RIF</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-subtle uppercase tracking-widest">Contacto</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-subtle uppercase tracking-widest">Ubicación</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-subtle uppercase tracking-widest">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line bg-sheet">
                    @forelse($clientes as $key => $grupo)
                        @php 
                            $principal = $grupo->first(); 
                            $duplicados = $grupo->slice(1);
                            $tieneDuplicados = $duplicados->count() > 0;
                        @endphp
                        
                        {{-- FILA PRINCIPAL --}}
                        <tr class="hover:bg-well transition-colors group {{ $tieneDuplicados ? 'cursor-pointer' : '' }}" 
                            @if($tieneDuplicados) onclick="toggleAccordion('cliente-{{ $principal->id }}')" @endif>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-field text-petal flex items-center justify-center font-bold text-sm border border-line">
                                        {{ substr($principal->nombre, 0, 1) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <div class="text-sm font-bold text-ink">{{ $principal->nombre }}</div>
                                        @if($tieneDuplicados)
                                            <span class="text-[9px] font-semibold uppercase text-petal bg-field px-2 py-0.5 rounded-full border border-line mt-1 w-fit">
                                                <i class="fas fa-copy mr-1"></i> {{ $duplicados->count() }} Registros Duplicados
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-subtle">
                                <div class="flex items-center gap-2">
                                    {{ $principal->cedula ?: '---' }}
                                    @if($tieneDuplicados)
                                        <i class="fas fa-chevron-down text-[10px] text-caption transition-transform group-hover:text-petal" id="icon-{{ $principal->id }}"></i>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-xs font-bold text-ink">{{ $principal->email }}</div>
                                <div class="text-xs text-subtle font-medium">{{ $principal->telefono }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full bg-well text-subtle text-[10px] font-semibold uppercase tracking-wider">
                                    {{ $principal->estado ?: 'Sin asignar' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.clientes.edit', $principal) }}" class="p-2 bg-field text-petal rounded-lg hover:bg-active hover:text-white transition-all shadow-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.clientes.destroy', $principal) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 bg-bad-bg text-bad rounded-lg hover:bg-bad-bg hover:text-white transition-all shadow-sm" onclick="event.stopPropagation(); return confirm('¿Seguro que deseas eliminar este cliente?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- FILAS DE DUPLICADOS (ACORDEÓN) --}}
                        @if($tieneDuplicados)
                            @foreach($duplicados as $dup)
                                <tr id="cliente-{{ $principal->id }}" class="hidden bg-well border border-line transition-all duration-300 animate-fade-in-down">
                                    <td class="px-6 py-4 whitespace-nowrap pl-12">
                                        <div class="flex items-center gap-3 opacity-60">
                                            <div class="w-8 h-8 rounded-full bg-well text-subtle flex items-center justify-center font-bold text-[10px] border border-line">
                                                <i class="fas fa-link"></i>
                                            </div>
                                            <div class="text-sm font-bold text-subtle">{{ $dup->nombre }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-subtle pl-12">
                                        {{ $dup->cedula ?: '---' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap opacity-60 pl-12">
                                        <div class="text-xs font-bold text-ink">{{ $dup->email }}</div>
                                        <div class="text-xs text-subtle font-medium">{{ $dup->telefono }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap opacity-60">
                                        <span class="px-3 py-1 rounded-full bg-well text-subtle text-[10px] font-semibold uppercase tracking-wider">
                                            {{ $dup->estado ?: 'Sin asignar' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('admin.clientes.edit', $dup) }}" class="p-2 text-petal hover:text-petal transition-all">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.clientes.destroy', $dup) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-bad hover:text-bad transition-all" onclick="return confirm('¿Seguro que deseas eliminar este registro duplicado?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif

                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center gap-4">
                                    <i class="fas fa-users text-caption text-6xl"></i>
                                    <div class="text-subtle font-bold">No hay clientes registrados aún.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function toggleAccordion(id) {
    const rows = document.querySelectorAll(`[id="${id}"]`);
    const icon = document.getElementById('icon-' + id.split('-')[1]);
    
    rows.forEach(row => {
        row.classList.toggle('hidden');
    });
    
    if (icon) {
        icon.classList.toggle('rotate-180');
        icon.classList.toggle('text-petal');
    }
}
</script>

<style>
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-down {
    animation: fadeInDown 0.3s ease-out forwards;
}
.rotate-180 {
    transform: rotate(180deg);
}
</style>
@endsection
