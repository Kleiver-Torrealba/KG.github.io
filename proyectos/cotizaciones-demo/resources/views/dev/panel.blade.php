@extends('dev.layouts.dev')

@section('title', 'Panel de Desarrollador')
@section('breadcrumb-dev', 'panel')

@section('content')

{{-- Botones de Acceso Rápido y Header Nav --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
    <h2 style="color:var(--text); font-weight:900; font-size:1.3rem; margin:0;">
        Información del Sistema
    </h2>
    <a href="{{ route('admin.dashboard') }}" class="dev-btn dev-btn-primary" style="font-size:12px; padding:8px 16px;">
        <i class="fas fa-lock-open" style="margin-right:6px;"></i> Ver Panel Administrativo
    </a>
    
    <form action="{{ route('dev.formatear') }}" method="POST" id="format-form" onsubmit="return handleFormat(event)">
        @csrf
        <input type="hidden" name="password_confirm" id="password_confirm">
        <button type="submit" class="dev-btn" style="background:var(--bad); color:white; font-size:12px; padding:8px 16px; border:none; border-radius:6px; font-weight:800; cursor:pointer;">
            <i class="fas fa-radiation" style="margin-right:6px;"></i> FORMATEAR SISTEMA
        </button>
    </form>
</div>

<script>
function handleFormat(e) {
    if(!confirm("⚠️ ADVERTENCIA CRÍTICA ⚠️\n\n¿Estás absolutamente seguro de formatear el sistema?\n\n- Se borrarán TODOS los datos (Cotizaciones, Productos, Clientes, Inversiones).\n- Se eliminarán todos los usuarios excepto tú.\n- Se creará un nuevo Admin (admin@example.test / DemoAdmin2026!).")) {
        return false;
    }
    
    let pass = prompt("Por seguridad extrema, ingresa TU CONTRASEÑA de desarrollador para autorizar el formateo:");
    if(!pass) return false;

    document.getElementById('password_confirm').value = pass;
    return true;
}
</script>

{{-- Header grid --}}
<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1.25rem; margin-bottom:1.75rem;">

    {{-- Stat: Usuarios --}}
    <div class="dev-stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;color:var(--muted);">Usuarios Registrados</span>
            <i class="fas fa-users" style="color:var(--plum);font-size:12px;"></i>
        </div>
        <p style="font-size:2rem;font-weight:900;color:white;line-height:1;">{{ $totalUsuarios }}</p>
        <p style="font-size:10px;color:var(--muted);margin-top:4px;font-family:'JetBrains Mono',monospace;">users.count</p>
    </div>

    {{-- Stat: Cotizaciones --}}
    <div class="dev-stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;color:var(--muted);">Cotizaciones</span>
            <i class="fas fa-file-invoice" style="color:var(--good);font-size:12px;"></i>
        </div>
        <p style="font-size:2rem;font-weight:900;color:white;line-height:1;">{{ $totalCotizaciones }}</p>
        <p style="font-size:10px;color:var(--muted);margin-top:4px;font-family:'JetBrains Mono',monospace;">cotizaciones.count</p>
    </div>

    {{-- Stat: Clientes --}}
    <div class="dev-stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;color:var(--muted);">Clientes</span>
            <i class="fas fa-address-book" style="color:var(--tint);font-size:12px;"></i>
        </div>
        <p style="font-size:2rem;font-weight:900;color:white;line-height:1;">{{ $totalClientes }}</p>
        <p style="font-size:10px;color:var(--muted);margin-top:4px;font-family:'JetBrains Mono',monospace;">clientes.count</p>
    </div>

    {{-- Stat: Productos --}}
    <div class="dev-stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;color:var(--muted);">Productos</span>
            <i class="fas fa-box-open" style="color:var(--tint);font-size:12px;"></i>
        </div>
        <p style="font-size:2rem;font-weight:900;color:white;line-height:1;">{{ $totalProductos }}</p>
        <p style="font-size:10px;color:var(--muted);margin-top:4px;font-family:'JetBrains Mono',monospace;">productos.count</p>
    </div>

    {{-- Stat: Inversiones --}}
    <div class="dev-stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;color:var(--muted);">Inversiones</span>
            <i class="fas fa-piggy-bank" style="color:var(--plum);font-size:12px;"></i>
        </div>
        <p style="font-size:2rem;font-weight:900;color:white;line-height:1;">{{ $totalInversiones }}</p>
        <p style="font-size:10px;color:var(--muted);margin-top:4px;font-family:'JetBrains Mono',monospace;">inversiones.count</p>
    </div>

    {{-- Stat: Backups --}}
    <div class="dev-stat-card" style="border-color:{{ $totalBackups > 0 ? 'rgba(158,123,159,0.35)' : 'rgba(158,123,159,0.15)' }}">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;color:var(--muted);">Backups</span>
            <i class="fas fa-shield-alt" style="color:var(--bad);font-size:12px;"></i>
        </div>
        <p style="font-size:2rem;font-weight:900;color:white;line-height:1;">{{ $totalBackups }}</p>
        <p style="font-size:10px;color:var(--muted);margin-top:4px;font-family:'JetBrains Mono',monospace;">backups.count</p>
    </div>
</div>

{{-- Bottom section: recent actions + deleted records --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">

    {{-- Últimas acciones --}}
    <div class="dev-card" style="overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid rgba(158,123,159,0.12);display:flex;justify-content:space-between;align-items:center;">
            <p style="font-weight:800;font-size:13px;color:var(--text);">
                <i class="fas fa-history" style="color:var(--plum);margin-right:6px;"></i>
                Últimas Acciones
            </p>
            <a href="{{ route('dev.backups') }}" class="dev-btn dev-btn-primary" style="font-size:11px;padding:4px 10px;">
                Ver todo 
            </a>
        </div>
        <div>
            @forelse($ultimasAcciones as $b)
            <div style="padding:12px 20px;border-bottom:1px solid rgba(158,123,159,0.05);display:flex;align-items:center;gap:12px;">
                <div style="width:28px;height:28px;border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0;
                    background:{{ $b->accion === 'deleted' ? 'rgba(244,63,94,0.12)' : ($b->accion === 'created' ? 'rgba(16,185,129,0.12)' : 'rgba(245,158,11,0.12)') }};">
                    <i class="fas {{ $b->accion === 'deleted' ? 'fa-trash' : ($b->accion === 'created' ? 'fa-plus' : 'fa-edit') }}"
                       style="font-size:10px;color:{{ $b->accion === 'deleted' ? 'var(--bad)' : ($b->accion === 'created' ? 'var(--good)' : 'var(--tint)') }};"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <p style="font-size:12px;font-weight:700;color:var(--text);">
                        <span style="color:var(--tint);">{{ ucfirst($b->tabla) }}</span> #{{ $b->registro_id }}
                        <span class="badge {{ $b->accion === 'deleted' ? 'badge-red' : ($b->accion === 'created' ? 'badge-green' : 'badge-amber') }}" style="margin-left:6px;font-size:9px;">{{ $b->accion }}</span>
                    </p>
                    <p style="font-size:10px;color:var(--muted);font-family:'JetBrains Mono',monospace;margin-top:2px;">{{ $b->autor_nombre ?? 'system' }} · {{ $b->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @empty
            <div style="padding:2rem;text-align:center;color:var(--muted);font-size:12px;">Sin actividad registrada.</div>
            @endforelse
        </div>
    </div>

    {{-- Registros eliminados --}}
    <div class="dev-card" style="overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid rgba(158,123,159,0.12);">
            <p style="font-weight:800;font-size:13px;color:var(--text);">
                <i class="fas fa-trash-restore" style="color:var(--bad);margin-right:6px;"></i>
                Restauración de Datos
            </p>
            <p style="font-size:11px;color:var(--muted);margin-top:3px;">Registros eliminados que pueden restaurarse</p>
        </div>
        <div style="max-height:320px;overflow-y:auto;">
            @forelse($eliminados as $b)
            @php $datos = is_array($b->datos) ? $b->datos : json_decode($b->datos, true); @endphp
            <div style="padding:12px 20px;border-bottom:1px solid rgba(158,123,159,0.05);display:flex;align-items:center;gap:10px;">
                <div style="flex:1;min-width:0;">
                    <p style="font-size:12px;font-weight:700;color:var(--bad);font-family:'JetBrains Mono',monospace;">{{ $b->tabla }}::{{ $b->registro_id }}</p>
                    @if(!empty($datos['nombre']) || !empty($datos['name']))
                    <p style="font-size:11px;color:var(--text);margin-top:2px;">{{ $datos['nombre'] ?? $datos['name'] ?? '—' }}</p>
                    @endif
                    <p style="font-size:10px;color:var(--muted);margin-top:2px;">{{ $b->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <form action="{{ route('dev.restaurar', $b->id) }}" method="POST" onsubmit="return confirm('¿Restaurar?')">
                    @csrf
                    <button type="submit" class="dev-btn dev-btn-green" style="font-size:10px;padding:4px 10px;">
                        <i class="fas fa-undo"></i> Restaurar
                    </button>
                </form>
            </div>
            @empty
            <div style="padding:2rem;text-align:center;">
                <i class="fas fa-shield-check" style="font-size:2rem;color:var(--good);opacity:0.4;display:block;margin-bottom:8px;"></i>
                <p style="color:var(--muted);font-size:12px;font-family:'JetBrains Mono',monospace;">// no deleted records found</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- 🔐 SEGURIDAD DE CONEXIÓN (NUEVO) --}}
<div style="margin-top:1.5rem; display:grid; grid-template-columns: 2fr 1fr; gap:1.25rem;">
    
    {{-- Monitoreo de Conexiones Activas --}}
    <div class="dev-card" style="overflow:hidden;">
        <div style="padding:16px 20px; border-bottom:1px solid rgba(0,255,255,0.1); background:rgba(158,123,159,0.03); display:flex; justify-content:space-between; align-items:center;">
            <div>
                <p style="font-weight:800; font-size:13px; color:var(--text); text-transform:uppercase; letter-spacing:0.05em;">
                    <i class="fas fa-satellite-dish" style="color:var(--cyan); margin-right:8px;"></i> Radar de Conexiones
                </p>
                <p style="font-size:10px; color:var(--muted); margin-top:2px;">Dispositivos accediendo al sistema en tiempo real</p>
            </div>
            <div class="badge badge-indigo" style="font-size:10px;">
                {{ count($sesiones) }} ACTIVAS
            </div>
        </div>
        <div style="max-height:450px; overflow-y:auto;">
            <table class="dev-table" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="text-align:left;">Dirección IP</th>
                        <th style="text-align:left;">Usuario</th>
                        <th style="text-align:left;">Navegador / SO</th>
                        <th style="text-align:center;">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sesiones as $s)
                    <tr>
                        <td>
                            <span class="mono" style="color:{{ $s->ip_address === request()->ip() ? 'var(--green)' : 'white' }}; font-weight:700;">
                                {{ $s->ip_address }}
                                @if($s->ip_address === request()->ip())
                                    <span style="font-size:9px; color:var(--green); margin-left:4px;">(TU IP)</span>
                                @endif
                            </span>
                        </td>
                        <td>
                            @if($s->user_name)
                                <div style="display:flex; align-items:center; gap:6px;">
                                    <div style="width:20px; height:20px; border-radius:4px; background:var(--indigo); display:flex; align-items:center; justify-content:center; font-size:9px; font-weight:900; color:white;">
                                        {{ substr($s->user_name, 0, 1) }}
                                    </div>
                                    <div style="line-height:1.2;">
                                        <p style="font-size:11px; font-weight:700; color:var(--text);">{{ $s->user_name }}</p>
                                        <p style="font-size:9px; color:var(--muted);">{{ $s->user_email }}</p>
                                    </div>
                                </div>
                            @else
                                <span class="badge" style="background:rgba(255,255,255,0.05); color:var(--muted);">Invitado</span>
                            @endif
                        </td>
                        <td>
                            <p style="font-size:10px; color:var(--muted); max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $s->user_agent }}">
                                {{ $s->user_agent }}
                            </p>
                        </td>
                        <td style="text-align:center;">
                            @if($s->ip_address !== request()->ip())
                            <form action="{{ route('dev.block_ip') }}" method="POST" onsubmit="return confirm('¿Bloquear acceso total para la IP {{ $s->ip_address }}?')">
                                @csrf
                                <input type="hidden" name="ip" value="{{ $s->ip_address }}">
                                <button type="submit" class="dev-btn-red" style="padding:4px 8px; font-size:10px; border-radius:4px;">
                                    <i class="fas fa-ban"></i> Bloquear
                                </button>
                            </form>
                            @else
                            <span class="badge badge-green" style="font-size:8px;">Seguro</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Lista Negra de IPs --}}
    <div class="dev-card" style="overflow:hidden; border-color:rgba(244,63,94,0.2);">
        <div style="padding:16px 20px; border-bottom:1px solid rgba(244,63,94,0.1); background:rgba(244,63,94,0.03);">
            <p style="font-weight:800; font-size:13px; color:var(--red); text-transform:uppercase; letter-spacing:0.05em;">
                <i class="fas fa-user-slash" style="margin-right:8px;"></i> Lista Negra
            </p>
            <p style="font-size:10px; color:var(--muted); margin-top:2px;">IPs con acceso prohibido al servidor</p>
        </div>
        <div style="padding:15px;">
            @forelse($blockedIps as $b)
            <div style="background:rgba(244,63,94,0.05); border:1px solid rgba(244,63,94,0.1); border-radius:8px; padding:10px; margin-bottom:10px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <p class="mono" style="font-size:12px; font-weight:800; color:white;">{{ $b->ip_address }}</p>
                    <p style="font-size:9px; color:var(--muted); margin-top:2px;">{{ $b->created_at->diffForHumans() }}</p>
                </div>
                <form action="{{ route('dev.unblock_ip', $b->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dev-btn-green" style="padding:4px 8px; font-size:10px; border-radius:4px;">
                        <i class="fas fa-unlock"></i>
                    </button>
                </form>
            </div>
            @empty
            <div style="text-align:center; padding:2rem; opacity:0.5;">
                <i class="fas fa-shield-check" style="font-size:2rem; color:var(--green); display:block; margin-bottom:10px;"></i>
                <p style="font-size:11px; color:var(--muted); font-family:'JetBrains Mono',monospace;">// No hay IPs bloqueadas</p>
            </div>
            @endforelse
        </div>
    </div>

</div>

{{-- System info --}}
<div class="dev-card" style="padding:1.25rem;margin-top:1.25rem;display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;">
    @foreach([
        ['label' => 'Laravel', 'value' => app()->version(), 'icon' => 'fa-code-branch'],
        ['label' => 'PHP', 'value' => PHP_VERSION, 'icon' => 'fa-php'],
        ['label' => 'DB Driver', 'value' => config('database.default'), 'icon' => 'fa-database'],
        ['label' => 'Server Time', 'value' => now()->format('d/m/Y H:i:s'), 'icon' => 'fa-clock'],
    ] as $info)
    <div style="background:rgba(158,123,159,0.05);border:1px solid rgba(158,123,159,0.1);border-radius:8px;padding:12px 14px;">
        <p style="font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:0.1em;font-family:'JetBrains Mono',monospace;margin-bottom:4px;">
            <i class="fas {{ $info['icon'] }}" style="margin-right:4px;"></i>{{ $info['label'] }}
        </p>
        <p style="font-weight:800;color:var(--text);font-size:13px;font-family:'JetBrains Mono',monospace;">{{ $info['value'] }}</p>
    </div>
    @endforeach
</div>

@endsection
