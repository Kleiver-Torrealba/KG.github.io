@extends('admin.layouts.admin')

@section('title', 'Crear Usuario')

@section('content')
<div class="gradient-header pb-32 pt-10 px-6">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-3xl md:text-5xl font-semibold text-white flex items-center justify-center gap-4">
            <span class="bg-field p-3 rounded-2xl backdrop-blur-md italic">A+</span>
            Nuevo Usuario
        </h1>
        <p class="text-petal mt-4 font-medium text-lg opacity-90">Registra un nuevo miembro en el equipo administrativo.</p>
    </div>
</div>

<div class="max-w-2xl mx-auto -mt-20 px-6 mb-20">
    <div class="card-premium p-8 md:p-12 border border-line  relative overflow-hidden">
        
        <!-- Decoración -->
        

        @if ($errors->any())
            <div class="mb-8 p-4 bg-bad-bg border border-line text-bad rounded-2xl">
                <div class="flex items-center gap-2 font-semibold mb-2">
                    <i class="fas fa-exclamation-triangle"></i> Verifica los datos:
                </div>
                <ul class="list-disc list-inside text-sm font-bold opacity-80">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.usuarios.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid md:grid-cols-2 gap-6">
                {{-- Nombre --}}
                <div class="space-y-2">
                    <label class="text-xs font-semibold text-subtle uppercase tracking-widest ml-1">Nombre Completo</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-subtle"><i class="fas fa-user"></i></span>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="input-premium pl-11 bg-well border-line focus:bg-sheet transition-all font-bold" 
                               placeholder="Ej. Juan Pérez">
                    </div>
                </div>

                {{-- Email --}}
                <div class="space-y-2">
                    <label class="text-xs font-semibold text-subtle uppercase tracking-widest ml-1">Correo Institucional</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-subtle"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="input-premium pl-11 bg-well border-line focus:bg-sheet transition-all font-bold"
                               placeholder="usuario@empresa.com">
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                {{-- Teléfono --}}
                <div class="space-y-2">
                    <label class="text-xs font-semibold text-subtle uppercase tracking-widest ml-1">Teléfono de Contacto</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-subtle"><i class="fas fa-phone-alt"></i></span>
                        <input type="text" name="telefono" value="{{ old('telefono') }}" required
                               class="input-premium pl-11 bg-well border-line focus:bg-sheet transition-all font-bold"
                               placeholder="0412 000 0000">
                    </div>
                </div>

                {{-- Rol --}}
                <div class="space-y-2">
                    <label class="text-xs font-semibold text-subtle uppercase tracking-widest ml-1">Rol en el Sistema</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-subtle"><i class="fas fa-user-shield"></i></span>
                        <select name="role_id" required class="input-premium pl-11 bg-well border-line focus:bg-sheet font-bold appearance-none">
                            <option value="">Seleccione un nivel...</option>
                            @php
                                $roles = auth()->user()->role_id == 99 ? \App\Models\Role::all() : \App\Models\Role::where('id', '!=', 99)->get();
                            @endphp
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->nombre }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-subtle text-xs pointer-events-none"></i>
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                {{-- Contraseña --}}
                <div class="space-y-2">
                    <label class="text-xs font-semibold text-subtle uppercase tracking-widest ml-1">Contraseña de Acceso</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-subtle"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" required
                               class="input-premium pl-11 bg-well border-line focus:bg-sheet transition-all font-bold"
                               placeholder="Mínimo 6 caracteres">
                    </div>
                </div>

                {{-- N° de Vendedor --}}
                <div class="space-y-2">
                    <label class="text-xs font-semibold text-subtle uppercase tracking-widest ml-1">Código / N° de Vendedor</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-subtle"><i class="fas fa-hashtag"></i></span>
                        <input type="text" name="numero_vendedor" value="{{ old('numero_vendedor') }}"
                               class="input-premium pl-11 bg-well border-line focus:bg-sheet transition-all font-bold"
                               placeholder="(Opcional) Auto-generado">
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col md:flex-row gap-4">
                <button type="submit" class="btn-premium flex-1 py-4 bg-active text-white  shadow-none flex items-center justify-center gap-3 active:scale-95 transition-all">
                    <i class="fas fa-save text-lg"></i>
                    <span class="font-semibold uppercase tracking-wider">Crear Usuario</span>
                </button>
                
                <a href="{{ route('admin.usuarios.index') }}" class="btn-premium flex-1 py-4 bg-sheet text-subtle border border-line text-center hover:bg-well active:scale-95 transition-all font-semibold uppercase tracking-wider">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('styles')
<style>
    .gradient-header { background:var(--field); }
    .input-premium {
        width: 100%;
        border-radius: 12px;
        padding-top: 12px;
        padding-bottom: 12px;
        padding-right: 16px;
        font-size: 0.95rem;
        outline: none;
        border: 1px solid;
    }
</style>
@endsection
