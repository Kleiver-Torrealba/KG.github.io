@extends('admin.layouts.admin')

@section('title', 'Editar Cliente | Demo')

@section('content')
<div class="max-w-4xl mx-auto px-6 pt-10 pb-20">

    <!-- CABECERA -->
    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-8 animate-fade-in">
        <div class="flex items-center gap-6">
            <div class="relative">
                <div class="absolute -inset-1 bg-gradient-to-tr from-sheet to-well rounded-[20px] blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                <div class="relative w-20 h-20 bg-sheet rounded-[20px]  flex items-center justify-center text-4xl text-petal border border-line">
                    <i class="fas fa-user-gear"></i>
                </div>
                <div class="absolute -bottom-1 -right-1 w-8 h-8 bg-good-bg rounded-full border-4 border-line flex items-center justify-center text-white text-[10px]">
                    <i class="fas fa-check"></i>
                </div>
            </div>
            <div>
                <nav class="flex items-center gap-2 mb-2">
                    <a href="{{ route('admin.clientes.index') }}" class="text-[10px] font-semibold text-subtle uppercase tracking-widest hover:text-petal transition-colors">Clientes</a>
                    <i class="fas fa-chevron-right text-[8px] text-caption"></i>
                    <span class="text-[10px] font-semibold text-petal uppercase tracking-widest">Edición de Perfil</span>
                </nav>
                <h1 class="text-4xl font-semibold text-ink tracking-tight leading-none mb-2">Editar Cliente</h1>
                <p class="text-subtle font-bold flex items-center gap-2">
                    <span class="text-petal">{{ $cliente->nombre }}</span> 
                    <span class="w-1 h-1 rounded-full bg-field"></span>
                    <span class="text-xs uppercase tracking-tighter opacity-70">ID: #{{ $cliente->id }}</span>
                </p>
            </div>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.clientes.index') }}" class="btn-premium px-6 py-3.5 bg-sheet border-2 border-line text-subtle hover:border-line hover:text-petal shadow-sm text-sm">
                 Volver
            </a>
        </div>
    </div>

    @php
        $cedula = $cliente->cedula;
        $prefix = 'V';
        $identifier = $cedula;
        if (str_contains($cedula ?? '', '-')) {
            $parts = explode('-', $cedula);
            $prefix = $parts[0];
            $identifier = $parts[1] ?? '';
        }
    @endphp

    {{-- Errores de validación --}}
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

    <form action="{{ route('admin.clientes.update', $cliente) }}" method="POST" class="space-y-8" id="client-form">
        @csrf
        @method('PUT')

        <!-- CARD PRINCIPAL -->
        <div class="card-premium p-1 md:p-1 border-none  shadow-none relative overflow-hidden group">
            <div class="bg-sheet p-8 md:p-12 rounded-[23px] relative overflow-hidden">
                <!-- Premium Decoration -->
                
                

            <div class="relative z-10 space-y-10">

                <!-- Sección: Identidad -->
                <div>
                    <h3 class="text-xs font-semibold text-petal uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="w-6 h-px bg-field"></span> Identidad Comercial
                    </h3>
                    <div class="grid md:grid-cols-2 gap-8">

                        <div class="md:col-span-2">
                            <label class="text-[10px] font-semibold text-subtle uppercase tracking-[0.2em] mb-3 block ml-1 group-focus-within:text-petal transition-colors">
                                Nombre o Razón Social <span class="text-petal">*</span>
                            </label>
                            <div class="relative group/input">
                                <div class="absolute left-5 top-1/2 -translate-y-1/2 text-caption group-focus-within/input:text-petal transition-colors">
                                    <i class="fas fa-building text-sm"></i>
                                </div>
                                <input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" required
                                    class="w-full bg-well border-2 border-line rounded-2xl py-4.5 pl-14 pr-6 text-base font-bold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus: focus:shadow-none transition-all outline-none"
                                    placeholder="Ej. Corporación Horizonte, C.A.">
                            </div>
                            @error('nombre')
                                <p class="mt-1.5 ml-1 text-xs text-bad font-semibold flex items-center gap-1.5">
                                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-[10px] font-semibold text-subtle uppercase tracking-[0.2em] mb-3 block ml-1 group-focus-within:text-petal transition-colors">
                                Identificación (Cédula/RIF)
                            </label>
                            <div class="flex gap-3">
                                <div class="relative">
                                    <select name="prefix" id="prefix" class="w-24 bg-well border-2 border-line rounded-2xl py-4 px-4 font-semibold text-ink appearance-none focus:bg-sheet focus:border-line outline-none transition-all cursor-pointer text-center">
                                        <option value="V" {{ $prefix == 'V' ? 'selected' : '' }}>V</option>
                                        <option value="J" {{ $prefix == 'J' ? 'selected' : '' }}>J</option>
                                        <option value="G" {{ $prefix == 'G' ? 'selected' : '' }}>G</option>
                                        <option value="E" {{ $prefix == 'E' ? 'selected' : '' }}>E</option>
                                        <option value="P" {{ $prefix == 'P' ? 'selected' : '' }}>P</option>
                                    </select>
                                    <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-caption text-[10px]">
                                        <i class="fas fa-chevron-down"></i>
                                    </div>
                                </div>
                                <input type="text" id="identifier" value="{{ old('_identifier', $identifier) }}"
                                    class="flex-1 bg-well border-2 border-line rounded-2xl py-4.5 px-6 font-semibold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus: focus:shadow-none transition-all outline-none tracking-[0.15em] text-base"
                                    placeholder="12345678">
                                <input type="hidden" name="cedula" id="cedula_hidden" value="{{ old('cedula', $cliente->cedula) }}">
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-semibold text-subtle uppercase tracking-[0.2em] mb-3 block ml-1 group-focus-within:text-petal transition-colors">
                                Estado / Región <span class="text-petal">*</span>
                            </label>
                            <div class="relative group/input">
                                <div class="absolute left-5 top-1/2 -translate-y-1/2 text-caption group-focus-within/input:text-petal transition-colors text-sm">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <select name="estado" class="w-full bg-well border-2 border-line rounded-2xl py-4.5 pl-14 pr-10 font-bold text-ink appearance-none focus:bg-sheet focus:border-line focus: focus:shadow-none transition-all cursor-pointer outline-none text-base">
                                    <option value="">Selecciona ubicación...</option>
                                    @php
                                        $estados = ["Amazonas", "Anzoátegui", "Apure", "Aragua", "Barinas", "Bolívar", "Carabobo", "Cojedes", "Delta Amacuro", "Distrito Capital", "Falcón", "Guárico", "Lara", "Mérida", "Miranda", "Monagas", "Nueva Esparta", "Portuguesa", "Sucre", "Táchira", "Trujillo", "Vargas", "Yaracuy", "Zulia"];
                                    @endphp
                                    @foreach($estados as $est)
                                        <option value="{{ $est }}" {{ old('estado', $cliente->estado) == $est ? 'selected' : '' }}>{{ $est === 'Vargas' ? 'La Guaira (Vargas)' : $est }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-caption text-[10px]">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                        </div>
                            @error('estado')
                                <p class="mt-1.5 ml-1 text-xs text-bad font-semibold flex items-center gap-1.5">
                                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>
                </div>

                <!-- Sección: Contacto -->
                <div>
                    <h3 class="text-xs font-semibold text-petal uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="w-6 h-px bg-field"></span> Información de Contacto
                    </h3>
                    <div class="grid md:grid-cols-2 gap-8">

                        {{-- Email --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Correo Electrónico
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <input type="email" name="email" value="{{ old('email', $cliente->email) }}"
                                    class="w-full bg-well border {{ $errors->has('email') ? 'border-line bg-bad-bg' : 'border-line' }} rounded-2xl py-4 pl-12 pr-6 font-bold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none"
                                    placeholder="contacto@empresa.com">
                            </div>
                            @error('email')
                                <p class="mt-1.5 ml-1 text-xs text-bad font-semibold flex items-center gap-1.5">
                                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Teléfono --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Teléfono Móvil / Fijo <span class="text-bad">*</span>
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}"
                                    class="w-full bg-well border {{ $errors->has('telefono') ? 'border-line bg-bad-bg' : 'border-line' }} rounded-2xl py-4 pl-12 pr-6 font-bold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none"
                                    placeholder="0412-1234567">
                            </div>
                            @error('telefono')
                                <p class="mt-1.5 ml-1 text-xs text-bad font-semibold flex items-center gap-1.5">
                                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>
                </div>

                <!-- Sección: Ubicación -->
                <div>
                    <h3 class="text-xs font-semibold text-petal uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="w-6 h-px bg-field"></span> Dirección Completa
                    </h3>
                    <div>
                        <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                            Ubicación Completa
                            <span class="ml-2 text-caption font-normal normal-case tracking-normal">Ej: Calle, Urb., sector, municipio, ciudad</span>
                        </label>
                        <div class="relative group">
                            <div class="absolute left-4 top-5 text-caption group-focus-within:text-petal transition-colors">
                                <i class="fas fa-map-pin"></i>
                            </div>
                            <textarea name="ubicacion" rows="3"
                                class="w-full bg-well border {{ $errors->has('ubicacion') ? 'border-line bg-bad-bg' : 'border-line' }} rounded-2xl py-4 pl-12 pr-6 font-semibold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none resize-none"
                                placeholder="Av. Principal, Edif. Torre Norte, Piso 3, Oficina 301, Municipio Chacao, Caracas, Miranda">{{ old('ubicacion', $cliente->ubicacion) }}</textarea>
                        </div>
                        @error('ubicacion')
                            <p class="mt-1.5 ml-1 text-xs text-bad font-semibold flex items-center gap-1.5">
                                <i class="fas fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-2 ml-1 text-xs text-subtle">Escribe la dirección completa: calle, avenida, edificio, piso, municipio y ciudad.</p>
                    </div>
                </div>

            </div>

            <!-- Botones -->
            <div class="mt-16 pt-12 border-t-2 border-line flex flex-col sm:flex-row justify-end gap-5">
                <a href="{{ route('admin.clientes.index') }}" class="px-10 py-4.5 rounded-[1.25rem] font-semibold text-subtle hover:bg-well transition-all text-center uppercase tracking-widest text-[10px]">
                    Cancelar Operación
                </a>
                <button type="submit" class="group px-12 py-4.5 bg-gradient-to-r from-sheet to-well text-white rounded-[1.25rem] font-semibold  shadow-none hover:shadow-none hover:scale-[1.03] active:scale-[0.97] transition-all flex items-center justify-center gap-4">
                    <span class="w-8 h-8 rounded-lg bg-field flex items-center justify-center group-hover:rotate-12 transition-transform">
                        <i class="fas fa-save text-sm"></i>
                    </span>
                    <span class="uppercase tracking-widest text-[11px]">Guardar Cambios</span>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const phoneInput = document.querySelector('input[name="telefono"]');
        const identifierInput = document.getElementById('identifier');
        const prefixSelect = document.getElementById('prefix');
        const cedulaHidden = document.getElementById('cedula_hidden');
        const clientForm = document.getElementById('client-form');

        // Restringir a números solamente (Cédula/RIF)
        identifierInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Máscara y restricción para Teléfono (0000-0000000)
        phoneInput.addEventListener('input', function(e) {
            let value = this.value.replace(/[^0-9]/g, '');
            if (value.length > 4) {
                value = value.slice(0, 4) + '-' + value.slice(4, 11);
            }
            this.value = value;
        });

        // Sincronizar Cédula/RIF al enviar
        clientForm.addEventListener('submit', function() {
            const prefix = prefixSelect.value;
            const identifier = identifierInput.value;
            if (identifier) {
                // Se agrega guion según nueva solicitud
                cedulaHidden.value = prefix + '-' + identifier;
            }
        });

        // Animación de foco en móvil
        document.querySelectorAll('input, select, textarea').forEach(el => {
            el.addEventListener('focus', () => {
                if (window.innerWidth < 768) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        });
    });
</script>
@endsection
