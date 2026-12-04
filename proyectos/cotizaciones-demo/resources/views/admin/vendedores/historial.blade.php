@extends('admin.layouts.admin')

@section('title', 'Historial de Vendedores')

@section('content')
<div class="max-w-7xl mx-auto px-6 pt-10">

    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.dashboard') }}" class="btn-premium bg-sheet border border-line text-subtle px-4 py-2 text-sm hover:bg-well">
             Dashboard
        </a>
        <div>
            <h1 class="text-2xl font-semibold text-ink">Historial de Vendedores</h1>
            <p class="text-subtle text-sm font-medium">Monitoreo de acciones de cada vendedor del equipo</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">
        @forelse($vendedores as $vendedor)
        <div class="card-premium p-6 flex flex-col gap-4">
            {{-- Foto y nombre --}}
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl overflow-hidden shrink-0 border-2 border-line">
                    @if($vendedor->foto)
                        <img src="{{ asset('storage/'.$vendedor->foto) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-xl font-semibold text-white" style="background:var(--field)">
                            {{ strtoupper(substr($vendedor->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <div>
                    <p class="font-semibold text-ink">{{ $vendedor->name }}</p>
                    <p class="text-xs text-subtle font-semibold">#{{ $vendedor->numero_vendedor }} · {{ $vendedor->email }}</p>
                </div>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-good-bg rounded-xl p-3 text-center">
                    <p class="text-2xl font-semibold text-good">{{ $vendedor->aprobadas_count }}</p>
                    <p class="text-xs font-bold text-good uppercase">Aprobadas</p>
                </div>
                <div class="bg-bad-bg rounded-xl p-3 text-center">
                    <p class="text-2xl font-semibold text-bad">{{ $vendedor->rechazadas_count }}</p>
                    <p class="text-xs font-bold text-bad uppercase">Rechazadas</p>
                </div>
            </div>

            <a href="{{ route('admin.vendedores.detalle', $vendedor) }}" class="btn-premium w-full py-3 text-sm text-white text-center" style="background:var(--field);">
                <i class="fas fa-search"></i> Ver Detalle Completo
            </a>
        </div>
        @empty
        <div class="col-span-3 card-premium p-12 text-center text-subtle font-semibold">
            No hay vendedores registrados aún.
        </div>
        @endforelse
    </div>

</div>
@endsection
