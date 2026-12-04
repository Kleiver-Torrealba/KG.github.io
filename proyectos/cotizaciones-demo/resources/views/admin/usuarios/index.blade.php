@extends('admin.layouts.admin')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="gradient-header pb-32 pt-10 px-6">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
        <div>
            <h1 class="text-3xl md:text-4xl font-semibold text-white flex items-center gap-3">
                <span class="bg-field p-2 rounded-xl backdrop-blur-sm"><i class="fas fa-users" aria-hidden="true"></i></span>
                Gestión de Usuarios
            </h1>
            <p class="text-petal mt-2 font-medium opacity-90">Controla el acceso al sistema y asigna roles administrativos.</p>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ route('admin.usuarios.create') }}" 
               class="btn-premium bg-sheet text-petal px-6 py-3 flex items-center gap-2  hover:bg-field">
                <i class="fas fa-user-plus"></i> Crear Nuevo Usuario
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto -mt-20 px-6 mb-20">
    
    @if(session('success'))
        <div class="mb-6 p-4 bg-good-bg border border-line text-good rounded-2xl flex items-center gap-3 animate-fade-in-down">
            <span class="bg-good-bg text-white p-1 rounded-full text-xs">✓</span>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="card-premium overflow-hidden border border-line ">
        <div class="overflow-x-auto">
            <table class="min-w-full table-premium">
                <thead class="bg-well text-subtle">
                    <tr>
                        <th class="px-6 py-4 text-left">Usuario</th>
                        <th class="px-6 py-4 text-left">Contacto</th>
                        <th class="px-6 py-4 text-center">Rol de Acceso</th>
                        <th class="px-6 py-4 text-center">Fecha Registro</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line bg-sheet">
                @forelse($usuarios as $usuario)
                    <tr class="hover:bg-field transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sheet to-well flex items-center justify-center text-white font-semibold text-lg overflow-hidden  shadow-none">
                                    @if($usuario->foto)
                                        <img src="{{ asset('storage/' . $usuario->foto) }}" alt="Avatar" class="w-full h-full object-cover">
                                    @else
                                        {{ substr($usuario->name, 0, 1) }}
                                    @endif
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-bold text-ink text-base leading-tight">{{ $usuario->name }}</span>
                                    <span class="text-xs text-subtle font-medium">{{ $usuario->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-subtle flex items-center gap-2">
                                <i class="fas fa-phone-alt text-caption text-xs"></i>
                                {{ $usuario->telefono ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $roleClass = match($usuario->role_id) {
                                    1 => 'bg-field text-petal border-line',
                                    2 => 'bg-good-bg text-good border-line',
                                    default => 'bg-well text-subtle border-line'
                                };
                            @endphp
                            <span class="inline-flex items-center px-4 py-1 rounded-full text-xs font-semibold uppercase tracking-widest border {{ $roleClass }}">
                                {{ $usuario->role->nombre ?? 'Sin Rol' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-xs font-bold text-subtle">{{ optional($usuario->created_at)->format('d/m/Y') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.usuarios.edit', $usuario) }}" 
                                   class="p-2.5 bg-field text-petal rounded-xl hover:bg-active hover:text-white transition-all border border-line shadow-sm" title="Editar Usuario">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(auth()->id() !== $usuario->id)
                                    <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-bad-bg text-bad rounded-xl hover:bg-bad-bg hover:text-white transition-all border border-line shadow-sm" title="Eliminar Usuario">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center opacity-40">
                                <i class="fas fa-users-slash text-6xl mb-4"></i>
                                <p class="text-xl font-bold text-subtle">No se encontraron usuarios</p>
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

@section('styles')
<style>
    .gradient-header { background:var(--field); }
    .table-premium th { text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.1em; font-weight: 800; }
</style>
@endsection
