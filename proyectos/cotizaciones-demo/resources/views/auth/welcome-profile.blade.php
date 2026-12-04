@extends('admin.layouts.admin')
@section('title','Mi perfil')
@section('content')
<div class="profile-card">
    <div class="gradient-header">
        <h1 class="text-2xl font-semibold mb-1">¡Hola, {{ explode(' ', $user->name)[0] }}!</h1>
        <p class="text-petal font-medium">Personaliza tu cuenta con una foto</p>
    </div>

    <div class="p-8 pt-0">
        <div class="avatar-preview" id="preview-box">
            @if($user->foto)
                <img src="{{ asset('storage/' . $user->foto) }}" id="preview-img">
            @else
                <span id="initial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                <img src="" id="preview-img" class="hidden">
            @endif
        </div>

        <form method="POST" action="{{ route('welcome.profile.upload') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            
            <div class="file-input-wrapper">
                <input type="file" name="foto" id="foto-input" accept="image/*" required>
                <div class="custom-file-btn">
                    <i class="fas fa-camera text-xl"></i>
                    <span id="file-name">Seleccionar imagen</span>
                </div>
            </div>

            <div class="flex flex-col gap-3 pt-2">
                <button type="submit" class="w-full py-4 bg-active text-white font-bold rounded-2xl  shadow-none hover:bg-active transition-all active:scale-95">
                    Actualizar Foto de Perfil
                </button>
                
                @php
                    $dashboardRoute = $user->role_id == 1 ? route('admin.dashboard') : route('cotizaciones.index');
                @endphp
                
                <a href="{{ $dashboardRoute }}" class="w-full py-3 text-center text-subtle font-semibold hover:text-ink transition-colors">
                    Continuar al Dashboard
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
@section('scripts')
<script>
    const input = document.getElementById('foto-input');
    const fileName = document.getElementById('file-name');
    const previewImg = document.getElementById('preview-img');
    const initial = document.getElementById('initial');
    const previewBox = document.getElementById('preview-box');

    input.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            fileName.textContent = this.files[0].name;
            
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
                if(initial) initial.classList.add('hidden');
                previewBox.style.borderRadius = '50%';
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
</script>
@endsection
