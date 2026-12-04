@extends('admin.layouts.admin')

@section('title', 'Baja de Usuarios | Zona Restringida')

@section('content')
<div class="vr-header-zone gradient-header pb-32 pt-10 px-6 relative overflow-hidden" style="background:var(--field);">
    <!-- VR Glow effects -->
    
    
    <!-- Grid overlay -->
    

    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6 relative z-10 text-white">
        <div>
            <h1 class="text-3xl md:text-5xl font-semibold flex items-center gap-4 tracking-tight">
                <div class="relative">
                    
                    <span class="relative bg-field border border-line text-bad p-3 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-radiation"></i>
                    </span>
                </div>
                Eliminar usuarios
            </h1>
            <p class="text-subtle mt-4 font-medium opacity-90 font-mono text-sm tracking-widest pl-1 border-l-2 border-line ml-2">La eliminación de una cuenta es permanente.</p>
        </div>
        
        <a href="{{ route('admin.dashboard') }}" class="vr-btn-back">
             Volver al resumen
        </a>
    </div>
</div>

<div class="max-w-7xl mx-auto -mt-16 px-6 mb-20 relative z-20">
    
    @if(session('success'))
        <div class="mb-8 p-4 bg-good-bg border border-line text-good rounded-2xl flex items-center gap-3 backdrop-blur-md shadow-[0_0_30px_rgba(16,185,129,0.15)] animate-fade-in-down mx-auto max-w-2xl justify-center">
            <span class="bg-good-bg text-white w-6 h-6 flex items-center justify-center rounded-full text-xs shadow-[0_0_10px_rgba(16,185,129,0.5)]">✓</span>
            <span class="font-bold tracking-wide">{{ session('success') }}</span>
        </div>
    @endif

    <div class="vr-card border border-line rounded-[20px] overflow-hidden backdrop-blur-2xl bg-well shadow-[0_20px_50px_rgba(0,0,0,0.5),inset_0_1px_0_rgba(255,255,255,0.1)] p-1.5 relative group">
        <!-- Floating highlight on hover -->
        <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>

        <div class="overflow-x-auto rounded-[1.75rem] bg-well border border-black/50">
            <table class="min-w-full table-auto">
                <thead class="bg-black/40 border-b border-line text-subtle uppercase text-[10px] tracking-[0.2em] font-mono">
                    <tr>
                        <th class="px-8 py-6 text-left font-semibold">ID</th>
                        <th class="px-8 py-6 text-left font-semibold">Usuario</th>
                        <th class="px-8 py-6 text-left font-semibold">Correo</th>
                        <th class="px-8 py-6 text-center font-semibold flex items-center justify-center gap-2">
                            <i class="fas fa-exclamation-triangle text-bad"></i> Acción
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-caption">
                    @forelse($usuarios as $usuario)
                        <tr class="hover:bg-bad-bg transition-all duration-300">
                            <td class="px-8 py-5 font-mono text-xs text-subtle">
                                SYS_<span class="text-petal font-bold">{{ str_pad($usuario->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-sheet to-black border border-line flex items-center justify-center text-white font-semibold text-sm shadow-[0_0_15px_rgba(255,255,255,0.03)] relative overflow-hidden">
                                        {{ substr($usuario->name, 0, 1) }}
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                                    </div>
                                    <span class="font-bold text-caption tracking-wide">{{ $usuario->name }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <span class="px-3 py-1 bg-well border border-line rounded-lg text-xs font-medium text-subtle font-mono tracking-wide">{{ $usuario->email }}</span>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}" method="POST" onsubmit="return confirm('ALERTA DE SEGURIDAD\n\n¿Estás seguro de iniciar la purga de los datos de este usuario? Esta acción es absoluta e irreversible en el sistema.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="vr-btn-danger group/btn">
                                        <i class="fas fa-times-hexagon text-bad group-hover/btn:text-bad group-hover/btn:rotate-90 transition-all duration-300"></i> 
                                        <span>Eliminar</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-32 text-center">
                                <div class="flex flex-col items-center opacity-40">
                                    <div class="relative mb-6">
                                        
                                        <i class="fas fa-hologram text-6xl text-white relative z-10 "></i>
                                    </div>
                                    <p class="text-sm font-mono tracking-[0.3em] pl-2 text-white">No hay usuarios para eliminar.</p>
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
