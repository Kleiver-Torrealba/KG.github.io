@extends('admin.layouts.admin')

@section('title', 'Editar Producto | Cotizaciones Demo')

@section('content')
<div class="max-w-4xl mx-auto px-6 pt-10 pb-20">

    <!-- CABECERA -->
    <div class="mb-10 flex items-center justify-between">
        <div class="flex items-center gap-5">
            <a href="{{ route('admin.productos.index') }}" class="w-12 h-12 rounded-2xl bg-sheet border border-line text-subtle flex items-center justify-center hover:bg-well hover:text-petal hover:border-line transition-all shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-semibold text-ink tracking-tight leading-none">Editar Producto</h1>
                <p class="text-subtle font-medium mt-2">Modifica los detalles del producto: <strong>{{ $producto->nombre }}</strong></p>
            </div>
        </div>
        <div class="hidden md:block">
            <div class="w-16 h-16 bg-field rounded-3xl flex items-center justify-center text-3xl text-petal shadow-inner">
                <i class="fas fa-edit"></i>
            </div>
        </div>
    </div>

    {{-- Errores --}}
    @if ($errors->any())
        <div class="mb-6 bg-bad-bg border border-line rounded-2xl p-5 flex gap-4 items-start">
            <div class="w-10 h-10 rounded-xl bg-bad-bg flex items-center justify-center text-bad shrink-0">
                <i class="fas fa-triangle-exclamation"></i>
            </div>
            <div>
                <p class="font-semibold text-bad mb-2">Por favor, corrige los siguientes errores:</p>
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm text-bad flex items-center gap-2">
                            <i class="fas fa-circle text-[6px] text-bad"></i> {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.productos.update', $producto) }}" method="POST" enctype="multipart/form-data" class="space-y-8" id="producto-form">
        @csrf
        @method('PUT')

        <div class="card-premium p-8 md:p-10 border border-line relative overflow-hidden">
            
            

            <div class="relative z-10 space-y-10">

                <!-- ── IDENTIFICACIÓN ── -->
                <div>
                    <h3 class="text-xs font-semibold text-petal uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="w-6 h-px bg-field"></span> Identificación del Producto
                    </h3>
                    <div class="grid md:grid-cols-2 gap-8">

                        {{-- Nombre --}}
                        <div class="md:col-span-2">
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Nombre del Producto <span class="text-bad">*</span>
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-tag"></i>
                                </div>
                                <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required
                                    class="w-full bg-well border {{ $errors->has('nombre') ? 'border-line bg-bad-bg' : 'border-line' }} rounded-2xl py-4 pl-12 pr-6 text-lg font-bold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none"
                                    placeholder="Ej. Llanta Radial 195/65 R15">
                            </div>
                            @error('nombre')
                                <p class="mt-1.5 ml-1 text-xs text-bad font-semibold flex items-center gap-1.5"><i class="fas fa-circle-exclamation"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Código --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Código
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-barcode"></i>
                                </div>
                                <input type="text" name="codigo" value="{{ old('codigo', $producto->codigo) }}"
                                    class="w-full bg-well border {{ $errors->has('codigo') ? 'border-line bg-bad-bg' : 'border-line' }} rounded-2xl py-4 pl-12 pr-6 font-mono font-bold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none"
                                    placeholder="Ej. LLT-195-65-15">
                            </div>
                            @error('codigo') <p class="mt-1.5 ml-1 text-xs text-bad font-semibold flex items-center gap-1.5"><i class="fas fa-circle-exclamation"></i> {{ $message }}</p> @enderror
                        </div>

                        {{-- SKU --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                SKU
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-qrcode"></i>
                                </div>
                                <input type="text" name="sku" value="{{ old('sku', $producto->sku) }}"
                                    class="w-full bg-well border border-line rounded-2xl py-4 pl-12 pr-6 font-mono font-bold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none"
                                    placeholder="Ej. SKU-00123">
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ── CATEGORIZACIÓN ── -->
                <div>
                    <h3 class="text-xs font-semibold text-petal uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="w-6 h-px bg-field"></span> Categorización
                    </h3>
                    <div class="grid md:grid-cols-3 gap-8">

                        {{-- Categoría --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Categoría <span class="text-bad">*</span>
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-tags"></i>
                                </div>
                                <select name="categoria_id" class="w-full bg-well border border-line rounded-2xl py-4 pl-12 pr-6 font-bold text-ink focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none appearance-none cursor-pointer">
                                    <option value="">-- Seleccionar Categoría --</option>
                                    @foreach($categorias as $cat)
                                        <option value="{{ $cat->id }}" {{ old('categoria_id', $producto->categoria_id) == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-caption">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Grupo --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Grupo (Opcional)
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-layer-group"></i>
                                </div>
                                <input type="text" name="grupo" value="{{ old('grupo', $producto->grupo) }}"
                                    class="w-full bg-well border border-line rounded-2xl py-4 pl-12 pr-6 font-bold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none"
                                    placeholder="Ej. LLANTAS">
                            </div>
                        </div>

                        {{-- Sub-grupo 1 --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Sub-grupo 1
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-sitemap"></i>
                                </div>
                                <input type="text" name="sub_grupo_1" value="{{ old('sub_grupo_1', $producto->sub_grupo_1) }}"
                                    class="w-full bg-well border border-line rounded-2xl py-4 pl-12 pr-6 font-bold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none"
                                    placeholder="Ej. RADIALES">
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ── CAMPOS ADICIONALES ── -->
                <div>
                    <h3 class="text-xs font-semibold text-petal uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="w-6 h-px bg-field"></span> Especificaciones Técnicas
                    </h3>
                    <div class="grid md:grid-cols-3 gap-8">
                        {{-- Modelo --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Modelo
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-cube"></i>
                                </div>
                                <input type="text" name="modelo" value="{{ old('modelo', $producto->modelo) }}"
                                    class="w-full bg-well border border-line rounded-2xl py-4 pl-12 pr-6 font-bold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none"
                                    placeholder="Ej. Serie X200">
                            </div>
                        </div>

                        {{-- RIN --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                RIN
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-circle-dot"></i>
                                </div>
                                <input type="text" name="rin" value="{{ old('rin', $producto->rin) }}"
                                    class="w-full bg-well border border-line rounded-2xl py-4 pl-12 pr-6 font-bold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none"
                                    placeholder="Ej. R15">
                            </div>
                        </div>

                        {{-- CEX --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                CEX
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-hashtag"></i>
                                </div>
                                <input type="text" name="cex" value="{{ old('cex', $producto->cex) }}"
                                    class="w-full bg-well border border-line rounded-2xl py-4 pl-12 pr-6 font-bold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none"
                                    placeholder="Ej. CEX-001">
                            </div>
                        </div>

                        {{-- Imagen --}}
                        <div class="md:col-span-2">
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Imagen del Producto
                            </label>
                            
                            @if($producto->imagen)
                                <div class="mb-4 relative group w-32 h-32">
                                    <img src="{{ asset('storage/' . $producto->imagen) }}" class="w-full h-full object-cover rounded-2xl border border-line shadow-sm">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity rounded-2xl flex items-center justify-center text-white text-xs font-bold">
                                        Imagen Actual
                                    </div>
                                </div>
                            @endif

                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-image"></i>
                                </div>
                                <input type="file" name="imagen" accept="image/*"
                                    class="w-full bg-well border {{ $errors->has('imagen') ? 'border-line bg-bad-bg' : 'border-line' }} rounded-2xl py-3.5 pl-12 pr-6 font-bold text-ink focus:bg-sheet focus:border-line transition-all outline-none">
                            </div>
                            <p class="mt-1.5 ml-1 text-[10px] text-subtle font-medium">Deje vacío para mantener la imagen actual.</p>
                            @error('imagen') <p class="mt-1.5 ml-1 text-xs text-bad font-semibold flex items-center gap-1.5"><i class="fas fa-circle-exclamation"></i> {{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- ── PRECIOS E INVENTARIO ── -->
                <div>
                    <h3 class="text-xs font-semibold text-petal uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="w-6 h-px bg-field"></span> Precios e Inventario
                    </h3>
                    <div class="grid md:grid-cols-2 gap-8">

                        {{-- Cantidad --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Cantidad en Stock <span class="text-bad">*</span>
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-boxes-stacked"></i>
                                </div>
                                <input type="number" name="cantidad" value="{{ old('cantidad', $producto->cantidad) }}" min="0" required
                                    class="w-full bg-well border {{ $errors->has('cantidad') ? 'border-line bg-bad-bg' : 'border-line' }} rounded-2xl py-4 pl-12 pr-6 text-lg font-semibold text-ink focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none">
                            </div>
                        </div>

                        {{-- Precio --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Precio de Venta (USD) <span class="text-bad">*</span>
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-petal group-focus-within:text-petal transition-colors font-semibold text-sm">
                                    $
                                </div>
                                <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio) }}" min="0" required
                                    class="w-full bg-well border {{ $errors->has('precio') ? 'border-line bg-bad-bg' : 'border-line' }} rounded-2xl py-4 pl-10 pr-6 font-semibold text-petal focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none">
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ── ESTADO ── -->
                <div class="flex items-center gap-4 p-5 bg-well rounded-2xl border border-line">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="hidden" name="activo" value="0">
                        <input type="checkbox" name="activo" value="1" id="activo" {{ old('activo', $producto->activo) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-well peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-plum rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-line after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-sheet after:border-line after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-active"></div>
                    </label>
                    <div>
                        <label for="activo" class="font-semibold text-ink cursor-pointer">Producto Activo</label>
                        <p class="text-xs text-subtle mt-0.5">Los productos inactivos no aparecen en las cotizaciones</p>
                    </div>
                </div>

            </div>

            <!-- Botones -->
            <div class="mt-12 pt-10 border-t border-line flex flex-col sm:flex-row justify-end gap-4">
                <a href="{{ route('admin.productos.index') }}" class="px-8 py-4 rounded-2xl font-semibold text-subtle hover:bg-well transition-all text-center">
                    Cancelar
                </a>
                <button type="submit" class="group px-10 py-4 bg-active text-white rounded-2xl font-semibold  shadow-none hover:bg-active hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-3">
                    <i class="fas fa-save opacity-50 group-hover:opacity-100 transition-opacity"></i>
                    Guardar Cambios
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
