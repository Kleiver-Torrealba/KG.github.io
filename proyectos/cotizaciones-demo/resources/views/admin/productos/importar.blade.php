@extends('admin.layouts.admin')

@section('title', 'Importar Productos')

@section('content')
<div class="gradient-header pb-32 pt-10 px-6">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-3xl md:text-5xl font-semibold text-white flex items-center justify-center gap-4">
            <span class="bg-field p-3 rounded-2xl backdrop-blur-md"><i class="fas fa-file-import" aria-hidden="true"></i></span>
            Importar Productos
        </h1>
        <p class="text-petal mt-4 font-medium text-lg opacity-90">Actualiza tu inventario masivamente mediante archivos Excel.</p>
    </div>
</div>

<div class="max-w-xl mx-auto -mt-20 px-6 mb-20">
    <div class="card-premium p-8 md:p-10 border border-line  relative overflow-hidden">
        
        <!-- Decoración -->
        

        @if(session('success'))
            <div class="mb-8 p-4 bg-good-bg border border-line text-good rounded-2xl flex items-center gap-3 -short">
                <i class="fas fa-check-circle text-xl"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-8 p-4 bg-bad-bg border border-line text-bad rounded-2xl">
                <div class="flex items-center gap-2 font-semibold mb-2">
                    <i class="fas fa-exclamation-triangle"></i> Errores detectados:
                </div>
                <ul class="list-disc list-inside text-sm font-bold opacity-80">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.productos.procesarImport') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <div x-data="{ fileName: '' }">
                <label class="text-xs font-semibold text-subtle uppercase tracking-widest mb-3 block ml-1">Archivo de Datos (Excel)</label>
                
                <label for="archivo_excel" class="group relative block cursor-pointer border-2 border-dashed border-line rounded-3xl p-10 text-center hover:border-line hover:bg-well transition-all duration-300">
                    <div class="mb-4">
                        <i class="fas fa-cloud-upload-alt text-5xl text-caption group-hover:text-petal transition-colors"></i>
                    </div>
                    
                    <p class="text-subtle font-bold" x-text="fileName ? fileName : 'Arrastra el archivo aquí o haz clic'">
                        Arrastra el archivo aquí o haz clic
                    </p>
                    <p class="text-xs text-subtle mt-2 font-medium">Formatos compatibles: .xlsx, .xls</p>

                    <input id="archivo_excel" type="file" name="archivo" accept=".xlsx,.xls" required class="hidden" 
                           @change="fileName = $event.target.files[0].name">
                </label>
            </div>

            <div class="flex flex-col gap-4">
                <button type="submit" class="btn-premium w-full py-4 bg-active text-white text-lg  shadow-none flex items-center justify-center gap-3 active:scale-95 transition-transform">
                    <i class="fas fa-file-import text-xl"></i>
                    <span class="font-semibold uppercase tracking-wider">Iniciar Importación</span>
                </button>
                
                <a href="{{ route('admin.productos.index') }}" class="w-full py-4 text-center text-subtle font-bold hover:text-subtle transition-colors text-sm uppercase tracking-widest">
                     Volver al listado
                </a>
            </div>
        </form>

        <!-- INFO BOX -->
        <div class="mt-10 pt-8 border-t border-line">
            <h4 class="text-[10px] font-semibold text-subtle uppercase tracking-[0.2em] mb-4 text-center">Estructura del Excel (5 Columnas)</h4>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 text-[10px] font-bold text-subtle">
                <div class="flex items-center gap-2 bg-well p-2 rounded-lg border border-line">
                    <span class="w-5 h-5 bg-field text-petal rounded-md flex items-center justify-center">A</span> CODIGO
                </div>
                <div class="flex items-center gap-2 bg-well p-2 rounded-lg border border-line">
                    <span class="w-5 h-5 bg-field text-petal rounded-md flex items-center justify-center">B</span> NOMBRE
                </div>
                <div class="flex items-center gap-2 bg-well p-2 rounded-lg border border-line">
                    <span class="w-5 h-5 bg-field text-petal rounded-md flex items-center justify-center">C</span> GRUPO
                </div>
                <div class="flex items-center gap-2 bg-well p-2 rounded-lg border border-line">
                    <span class="w-5 h-5 bg-field text-petal rounded-md flex items-center justify-center">D</span> SUB-GRUPO 1
                </div>
                <div class="flex items-center gap-2 bg-well p-2 rounded-lg border border-line">
                    <span class="w-5 h-5 bg-field text-petal rounded-md flex items-center justify-center">E</span> PRECIO
                </div>
            </div>
            <p class="mt-4 text-[10px] text-subtle text-center italic">
                * El GRUPO se usará para crear o asignar la Categoría automáticamente.
            </p>

            <div class="mt-6 flex justify-center">
                <a href="{{ route('admin.productos.plantilla') }}" class="inline-flex items-center gap-2 bg-good-bg text-good hover:bg-good-bg hover:text-good font-bold py-2 px-4 rounded-xl text-xs transition-colors border border-line">
                    <i class="fas fa-file-download border-r border-line pr-2"></i>
                    Descargar Plantilla de Ejemplo (.xlsx)
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .gradient-header { background:var(--field); }
    .-short { animation: bounce 1s ease-in-out; }
    @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
</style>
@endsection
