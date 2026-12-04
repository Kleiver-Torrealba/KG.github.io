@extends('admin.layouts.admin')

@section('title', 'Nuevo Cliente | Demo')

@section('content')
<div class="max-w-4xl mx-auto px-6 pt-10 pb-20">

    <!-- CABECERA -->
    <div class="mb-10 flex items-center justify-between">
        <div class="flex items-center gap-5">
            <a href="{{ route('admin.clientes.index') }}" class="w-12 h-12 rounded-2xl bg-sheet border border-line text-subtle flex items-center justify-center hover:bg-well hover:text-petal hover:border-line transition-all shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-semibold text-ink tracking-tight leading-none">Nuevo Cliente</h1>
                <p class="text-subtle font-medium mt-2">Crea un perfil profesional para tu nuevo cliente.</p>
            </div>
        </div>
        <div class="hidden md:block">
            <div class="w-16 h-16 bg-field rounded-3xl flex items-center justify-center text-3xl text-petal shadow-inner">
                <i class="fas fa-user-plus"></i>
            </div>
        </div>
    </div>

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

    <form action="{{ route('admin.clientes.store') }}" method="POST" class="space-y-8" id="client-form">
        @csrf

        <!-- CARD PRINCIPAL -->
        <div class="card-premium p-8 md:p-10 border border-line relative overflow-hidden">
            <!-- Glow background -->
            
            

            <div class="relative z-10 space-y-10">

                <!-- Sección: Identidad -->
                <div>
                    <h3 class="text-xs font-semibold text-petal uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="w-6 h-px bg-field"></span> Identidad Comercial
                    </h3>
                    <div class="grid md:grid-cols-2 gap-8">

                        {{-- Nombre --}}
                        <div class="md:col-span-2">
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Nombre o Razón Social <span class="text-bad">*</span>
                            </label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-caption group-focus-within:text-petal transition-colors">
                                    <i class="fas fa-building"></i>
                                </div>
                                <input type="text" name="nombre" value="{{ old('nombre') }}" required
                                    class="w-full bg-well border {{ $errors->has('nombre') ? 'border-line bg-bad-bg' : 'border-line' }} rounded-2xl py-4 pl-12 pr-6 text-lg font-bold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none"
                                    placeholder="Ej. Corporación Horizonte, C.A.">
                            </div>
                            @error('nombre')
                                <p class="mt-1.5 ml-1 text-xs text-bad font-semibold flex items-center gap-1.5">
                                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Cédula / RIF --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Documento de Identidad (Cédula/RIF)
                            </label>
                            <div class="flex gap-2">
                                <div class="relative">
                                    <select name="prefix" id="prefix" class="w-24 bg-well border border-line rounded-2xl py-4 px-4 font-semibold text-ink appearance-none focus:bg-sheet focus:border-line outline-none transition-all cursor-pointer">
                                        <option value="V">V-</option>
                                        <option value="J">J-</option>
                                        <option value="G">G-</option>
                                        <option value="E">E-</option>
                                        <option value="P">P-</option>
                                    </select>
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-subtle text-[10px]">
                                        <i class="fas fa-chevron-down"></i>
                                    </div>
                                </div>
                                <input type="text" id="identifier" value="{{ old('_identifier') }}"
                                    class="flex-1 bg-well border border-line rounded-2xl py-4 px-6 font-semibold text-ink placeholder:text-caption focus:bg-sheet focus:border-line focus:ring-4 focus:ring-plum transition-all outline-none"
                                    placeholder="12345678">
                                <input type="hidden" name="cedula" id="cedula_hidden" value="{{ old('cedula') }}">
                            </div>
                        </div>

                        {{-- Estado / Región --}}
                        <div>
                            <label class="text-[11px] font-bold text-subtle uppercase tracking-wider mb-2.5 block ml-1">
                                Estado / Región <span class="text-bad">*</span>
                            </label>
                            <div class="relative">
                                <select name="estado" class="w-full bg-well border {{ $errors->has('estado') ? 'border-line bg-bad-bg' : 'border-line' }} rounded-2xl py-4 px-6 font-bold text-ink appearance-none focus:bg-sheet focus:border-line outline-none transition-all cursor-pointer">
                                    <option value="">Selecciona una ubicación...</option>
                                    @php
                                        $estados = ["Amazonas", "Anzoátegui", "Apure", "Aragua", "Barinas", "Bolívar", "Carabobo", "Cojedes", "Delta Amacuro", "Distrito Capital", "Falcón", "Guárico", "Lara", "Mérida", "Miranda", "Monagas", "Nueva Esparta", "Portuguesa", "Sucre", "Táchira", "Trujillo", "Vargas", "Yaracuy", "Zulia"];
                                    @endphp
                                    @foreach($estados as $est)
                                        <option value="{{ $est }}" {{ old('estado') == $est ? 'selected' : '' }}>{{ $est === 'Vargas' ? 'La Guaira (Vargas)' : $est }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-subtle">
                                    <i class="fas fa-map-marker-alt"></i>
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
                                <input type="email" name="email" value="{{ old('email') }}"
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
                                <input type="text" name="telefono" value="{{ old('telefono') }}"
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
                                placeholder="Av. Principal, Edif. Torre Norte, Piso 3, Oficina 301, Municipio Chacao, Caracas, Miranda">{{ old('ubicacion') }}</textarea>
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
            <div class="mt-12 pt-10 border-t border-line flex flex-col sm:flex-row justify-end gap-4">
                <a href="{{ route('admin.clientes.index') }}" class="px-8 py-4 rounded-2xl font-semibold text-subtle hover:bg-well transition-all text-center">
                    Descartar
                </a>
                <button type="submit" class="group px-10 py-4 bg-active text-white rounded-2xl font-semibold  shadow-none hover:bg-active hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-3">
                    <i class="fas fa-check-circle opacity-50 group-hover:opacity-100 transition-opacity"></i>
                    Registrar Cliente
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
