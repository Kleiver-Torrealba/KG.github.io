@extends('admin.layouts.admin')

@section('title', 'Gestión de Categorías')

@section('content')
<div class="gradient-header pb-32 pt-10 px-6">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
        <div>
            <h1 class="text-3xl md:text-4xl font-semibold text-white flex items-center gap-3">
                <span class="bg-field p-2 rounded-xl backdrop-blur-sm"><i class="fas fa-tag" aria-hidden="true"></i></span>
                Categorías de Productos
            </h1>
            <p class="text-petal mt-2 font-medium opacity-90">Organiza tus productos para una mejor gestión de cotizaciones e inventario.</p>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ route('admin.productos.index') }}" 
               class="btn-premium bg-field text-white border border-line px-6 py-3 flex items-center gap-2 hover:bg-field backdrop-blur-sm">
                 Volver a Productos
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto -mt-20 px-6">
    
    @if(session('success'))
        <div class="mb-6 p-4 bg-good-bg border border-line text-good rounded-2xl flex items-center gap-3 animate-fade-in-down shadow-sm">
            <span class="bg-good-bg text-white p-1 rounded-full text-xs">✓</span>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-bad-bg border border-line text-bad rounded-2xl flex items-center gap-3 animate-fade-in-down shadow-sm">
            <span class="bg-bad-bg text-white p-1 rounded-full text-xs">!</span>
            <span class="font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Formulario de Creación --}}
        <div class="lg:col-span-1">
            <div class="card-premium p-8 sticky top-24">
                <h3 class="text-lg font-semibold text-ink mb-6 flex items-center gap-2">
                    <i class="fas fa-plus-circle text-petal"></i> Nueva Categoría
                </h3>
                
                <form action="{{ route('admin.categorias.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-subtle uppercase tracking-widest mb-2">Nombre de la Categoría</label>
                        <input type="text" name="nombre" required placeholder="Ej: Laptops, Accesorios..."
                               class="w-full input-premium bg-well border-line focus:bg-sheet">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-subtle uppercase tracking-widest mb-2">Descripción (Opcional)</label>
                        <textarea name="descripcion" rows="3" placeholder="Breve descripción..."
                                  class="w-full input-premium bg-well border-line focus:bg-sheet"></textarea>
                    </div>
                    
                    <button type="submit" class="w-full btn-premium bg-active text-white py-4  shadow-none mt-2">
                        <i class="fas fa-save mr-2"></i> Guardar Categoría
                    </button>
                </form>
            </div>
        </div>

        {{-- Listado de Categorías --}}
        <div class="lg:col-span-2">
            <div class="card-premium overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full table-premium">
                        <thead class="bg-well">
                            <tr>
                                <th class="px-6 py-4 text-left">Nombre</th>
                                <th class="px-6 py-4 text-left">Slug</th>
                                <th class="px-6 py-4 text-center">Productos</th>
                                <th class="px-6 py-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line bg-sheet">
                            @forelse($categorias as $categoria)
                            <tr class="hover:bg-well transition-colors group">
                                <form action="{{ route('admin.categorias.update', $categoria) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    
                                    <td class="px-6 py-4">
                                        <input type="text" name="nombre" value="{{ $categoria->nombre }}" 
                                               class="bg-transparent border-transparent focus:border-line focus:ring-0 font-bold text-ink p-1 rounded-lg w-full">
                                    </td>
                                    <td class="px-6 py-4 text-sm font-mono text-subtle">{{ $categoria->slug }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-field text-petal border border-line">
                                            {{ $categoria->productos_count }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button type="submit" title="Guardar cambios" class="p-2 text-petal hover:bg-field rounded-lg">
                                                <i class="fas fa-save"></i>
                                            </button>
                                            
                                            @if($categoria->productos_count == 0)
                                            <form action="{{ route('admin.categorias.destroy', $categoria) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar esta categoría?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Eliminar" class="p-2 text-bad hover:bg-bad-bg rounded-lg">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </form>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-subtle">
                                    <i class="fas fa-tag text-4xl mb-3 opacity-20 block"></i>
                                    No hay categorías registradas.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .gradient-header { background:var(--field); }
    .table-premium th { text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; color: var(--muted); font-weight: 800; border-bottom: 2px solid var(--line); }
    .input-premium { border-radius: 12px; padding: 10px 15px; border: 1.5px solid var(--line); transition: all 0.2s; outline: none; }
    .input-premium:focus { border-color: var(--plum); box-shadow: 0 0 0 4px rgba(158,123,159, 0.1); }
</style>
@endsection
