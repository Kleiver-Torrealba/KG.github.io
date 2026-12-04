@extends('admin.layouts.admin')

@section('title', 'Gestión de Productos')

@section('content')
<div class="gradient-header pb-32 pt-10 px-6">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
        <div>
            <h1 class="text-3xl md:text-4xl font-semibold text-white flex items-center gap-3">
                <span class="bg-field p-2 rounded-xl backdrop-blur-sm"><i class="fas fa-box" aria-hidden="true"></i></span>
                Gestión de Productos
            </h1>
            <p class="text-petal mt-2 font-medium opacity-90">Administra el inventario, precios y categorías de tus productos.</p>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ route('admin.categorias.index') }}" 
               class="btn-premium bg-active text-white px-6 py-3 flex items-center gap-2  hover:bg-active">
                <i class="fas fa-tags"></i> Gestionar Categorías
            </a>
            <a href="{{ route('admin.productos.importar') }}" 
               class="btn-premium bg-sheet text-petal px-6 py-3 flex items-center gap-2  hover:bg-field">
                <i class="fas fa-file-excel"></i> Importar Excel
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

    <div class="card-premium overflow-hidden border border-line ">
        <div class="overflow-x-auto">
            <table class="min-w-full table-premium">
                <thead class="bg-well">
                    <tr>
                        <th class="px-4 py-4 text-center w-16">Imagen</th>
                        <th class="px-4 py-4 text-left">Categoría / Grupo</th>
                        <th class="px-4 py-4 text-left">Código / ID</th>
                        <th class="px-4 py-4 text-left">Nombre del Producto</th>
                        <th class="px-4 py-4 text-center">Stock</th>
                        <th class="px-4 py-4 text-right">Costo ($)</th>
                        <th class="px-4 py-4 text-right">Precio ($)</th>
                        @if(Auth::user()->role_id != 3)
                        <th class="px-6 py-4 text-center">Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-line bg-sheet">

                {{-- ✨ FILA NUEVA: Agregar producto inline (Solo Admin) --}}
                @if(Auth::user()->role_id != 3)
                <tr class="bg-good-bg border-b-2 border-line" id="fila-nuevo-producto">
                    <td class="px-4 py-3 text-center">
                        <label class="cursor-pointer flex flex-col items-center justify-center w-12 h-12 bg-sheet border border-dashed border-line rounded-lg hover:bg-good-bg transition" title="Subir Imagen">
                            <i class="fas fa-camera text-good text-sm"></i>
                            <input type="file" name="imagen" form="form-nuevo-producto" class="hidden" accept="image/*">
                        </label>
                    </td>

                    <td class="px-4 py-3">
                        <div class="space-y-1">
                            <select name="categoria_id" form="form-nuevo-producto" class="input-mini-premium bg-sheet border-line" title="Categoría">
                                <option value="">-- Sin Categoría --</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                                @endforeach
                            </select>
                            <input name="grupo" form="form-nuevo-producto" placeholder="Grupo (opcional)"
                                   class="input-mini-premium bg-sheet border-line placeholder:text-caption" title="Grupo">
                        </div>
                    </td>

                    <td class="px-4 py-3">
                        <input name="codigo" form="form-nuevo-producto" placeholder="Código"
                               class="input-premium border-line bg-sheet hover:bg-sheet focus:bg-sheet font-mono font-bold text-subtle placeholder:text-caption">
                    </td>

                    <td class="px-4 py-3 min-w-[250px]">
                        <input name="nombre" form="form-nuevo-producto" placeholder="Nombre del producto *" required
                               class="input-premium border-line bg-sheet hover:bg-sheet focus:bg-sheet font-bold text-ink placeholder:text-caption">
                    </td>

                    <td class="px-4 py-3 text-center">
                        <input type="number" name="cantidad" form="form-nuevo-producto" value="0" min="0" required
                               class="w-20 input-premium border-line bg-sheet text-center font-semibold text-good">
                    </td>

                    <td class="px-4 py-3 text-right">
                        <div class="relative">
                            <span class="absolute left-2 top-1/2 -translate-y-1/2 text-subtle text-xs">$</span>
                            <input type="number" step="0.01" name="costo" form="form-nuevo-producto" value="0" min="0"
                                   class="w-24 input-premium border-line bg-sheet text-right font-bold text-subtle pl-4">
                        </div>
                    </td>

                    <td class="px-4 py-3 text-right">
                        <div class="relative">
                            <span class="absolute left-2 top-1/2 -translate-y-1/2 text-petal text-xs">$</span>
                            <input type="number" step="0.01" name="precio" form="form-nuevo-producto" value="0" min="0" required
                                   class="w-24 input-premium border-line bg-sheet text-right font-semibold text-petal pl-4">
                        </div>
                    </td>

                    <td class="px-6 py-3 text-center">
                        <button type="button"
                                onclick="document.getElementById('form-nuevo-producto').submit()"
                                title="Registrar producto"
                                class="p-2.5 bg-good-bg text-white rounded-xl hover:bg-good-bg transition-all shadow-sm border border-line flex items-center gap-1.5 mx-auto text-xs font-semibold">
                            <i class="fas fa-plus"></i> Agregar
                        </button>
                    </td>
                </tr>
                @endif

                @foreach($productos as $producto)
                    @if(Auth::user()->role_id == 3)
                    {{-- 🟢 MODO VENDEDOR (Sólo Lectura) --}}
                    <tr class="hover:bg-field transition-colors group">
                        <td class="px-4 py-3 text-center">
                            <div class="w-12 h-12 rounded-lg bg-well overflow-hidden mx-auto shadow-sm border border-line flex items-center justify-center">
                                @if($producto->imagen)
                                    <img src="{{ asset('storage/'.$producto->imagen) }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-box text-caption"></i>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-bold text-xs text-subtle uppercase">{{ $producto->categoria->nombre ?? 'Sin Categoría' }}</p>
                            @if($producto->grupo)
                                <p class="text-[10px] font-semibold text-petal">{{ $producto->grupo }}</p>
                            @endif
                            @if($producto->sub_grupo_1)
                                <p class="text-[9px] font-medium text-subtle mt-0.5"><i class="fas fa-caret-right mr-1"></i>{{ $producto->sub_grupo_1 }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-mono text-xs font-bold text-subtle">{{ $producto->codigo ?: 'N/A' }}</p>
                        </td>
                        <td class="px-4 py-3 min-w-[250px]">
                            <p class="font-bold text-ink text-sm">{{ $producto->nombre }}</p>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 rounded bg-well text-xs font-semibold {{ $producto->cantidad <= 0 ? 'text-bad bg-bad-bg' : 'text-good' }}">
                                {{ $producto->cantidad }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <p class="text-xs font-bold text-subtle blur-[2px] select-none">-</p>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <p class="font-semibold text-petal">${{ number_format($producto->precio, 2) }}</p>
                        </td>
                    </tr>
                    @else
                    {{-- 🔵 MODO ADMIN (Edición) --}}
                    <tr class="hover:bg-field transition-colors group">
                        <td class="px-4 py-3 text-center relative">
                            <label class="cursor-pointer group block w-12 h-12 rounded-lg overflow-hidden mx-auto shadow-inner border border-line relative bg-well" title="Cambiar Imagen">
                                @if($producto->imagen)
                                    <img src="{{ asset('storage/'.$producto->imagen) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-caption">
                                        <i class="fas fa-camera text-sm"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-black/40 hidden group-hover:flex items-center justify-center">
                                    <i class="fas fa-upload text-white text-xs"></i>
                                </div>
                                <input type="file" name="imagen" form="form-update-{{ $producto->id }}" class="hidden" accept="image/*">
                            </label>
                        </td>
                        <td class="px-4 py-3">
                                <div class="space-y-1">
                                    <select name="categoria_id" form="form-update-{{ $producto->id }}" class="input-mini-premium bg-well border-line" title="Categoría">
                                        <option value="">-- Sin Categoría --</option>
                                        @foreach($categorias as $cat)
                                            <option value="{{ $cat->id }}" {{ $producto->categoria_id == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <input name="grupo" form="form-update-{{ $producto->id }}" value="{{ $producto->grupo }}" placeholder="Grupo"
                                           class="input-mini-premium bg-well border-line" title="Grupo">
                                </div>
                        </td>

                        <td class="px-4 py-3">
                            <input name="codigo" form="form-update-{{ $producto->id }}" value="{{ $producto->codigo }}"
                                   class="input-premium border-transparent bg-transparent hover:bg-well focus:bg-sheet font-mono font-bold text-subtle">
                        </td>

                        <td class="px-4 py-3 min-w-[250px]">
                            <input name="nombre" form="form-update-{{ $producto->id }}" value="{{ $producto->nombre }}"
                                   class="input-premium border-transparent bg-transparent hover:bg-well focus:bg-sheet font-bold text-ink">
                        </td>

                        <td class="px-4 py-3 text-center">
                            <input type="number" name="cantidad" form="form-update-{{ $producto->id }}" value="{{ $producto->cantidad }}"
                                   class="w-20 input-premium border-transparent bg-transparent hover:bg-well focus:bg-sheet text-center font-semibold {{ $producto->cantidad <= 0 ? 'text-bad' : 'text-good' }}">
                        </td>

                        <td class="px-4 py-3 text-right">
                            <div class="relative">
                                <span class="absolute left-2 top-1/2 -translate-y-1/2 text-subtle text-xs">$</span>
                                <input type="number" step="0.01" name="costo" form="form-update-{{ $producto->id }}" value="{{ $producto->costo }}"
                                       class="w-24 input-premium border-transparent bg-transparent hover:bg-well focus:bg-sheet text-right font-bold text-subtle pl-4">
                            </div>
                        </td>

                        <td class="px-4 py-3 text-right">
                            <div class="relative">
                                <span class="absolute left-2 top-1/2 -translate-y-1/2 text-petal text-xs">$</span>
                                <input type="number" step="0.01" name="precio" form="form-update-{{ $producto->id }}" value="{{ $producto->precio }}"
                                       class="w-24 input-premium border-transparent bg-transparent hover:bg-well focus:bg-sheet text-right font-semibold text-petal pl-4">
                            </div>
                        </td>

                        <td class="px-6 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                        onclick="document.getElementById('form-update-{{ $producto->id }}').submit()"
                                        title="Guardar cambios"
                                        class="p-2.5 bg-field text-petal rounded-xl hover:bg-active hover:text-white transition-all shadow-sm group-hover:shadow-none border border-line">
                                    <i class="fas fa-save"></i>
                                </button>
                                
                                <button type="button"
                                        onclick="eliminarProducto({{ $producto->id }})"
                                        title="Eliminar producto"
                                        class="p-2.5 bg-bad-bg text-bad rounded-xl hover:bg-bad-bg hover:text-white transition-all shadow-sm group-hover:shadow-none border border-line">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

{{-- ✨ FORMULARIOS OCULTOS AL FINAL PARA EVITAR PROBLEMAS DE TABLAS --}}
<div style="display: none;">
    <form method="POST" action="{{ route('admin.productos.store') }}" id="form-nuevo-producto" enctype="multipart/form-data">
        @csrf
    </form>

    @foreach($productos as $producto)
        <form id="form-update-{{ $producto->id }}" method="POST" action="{{ route('admin.productos.update', $producto) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
        </form>

        <form id="form-delete-{{ $producto->id }}" method="POST" action="{{ route('admin.productos.destroy', $producto) }}">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
</div>

@section('scripts')
<script>
    function eliminarProducto(id) {
        if (confirm('¿Estás seguro de eliminar este producto? Esta acción no se puede deshacer.')) {
            document.getElementById('form-delete-' + id).submit();
        }
    }
</script>
@endsection

@section('styles')
<style>
    .gradient-header { background:var(--field); }
    .table-premium th { text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.05em; color: var(--label); font-weight: 800; }
    
    .input-premium {
        border-radius: 8px;
        padding: 8px 12px;
        transition: all 0.2s;
        outline: none;
        font-size: 0.9rem;
    }
    .input-premium:focus {
        border-color: var(--plum) !important;
        box-shadow: 0 0 0 4px rgba(158,123,159, 0.1);
    }
    
    .input-mini-premium {
        width: 100%;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid transparent;
        transition: all 0.2s;
    }
    .input-mini-premium:focus {
        border-color: var(--plum);
        background:var(--panel);
        outline: none;
    }
</style>
@endsection
