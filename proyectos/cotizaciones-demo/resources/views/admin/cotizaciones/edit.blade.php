@extends('admin.layouts.admin')

@section('title', 'Editar Cotización #' . $cotizacion->id)

@section('content')
@php
$productosData = collect($productos)->map(fn($p) => [
    'id' => $p->id,
    'nombre' => $p->nombre,
    'precio_usd' => (float) ($p->precio_usd ?? $p->precio ?? 0),
])->toArray();

$productosActuales = $cotizacion->productos->map(fn($p) => [
    'id' => $p->id,
    'cantidad' => $p->pivot->cantidad,
    'precio_unitario_usd' => (float) $p->pivot->precio_unitario_usd,
    'item_numero' => $p->pivot->item_numero,
])->toArray();
@endphp

<div class="max-w-7xl mx-auto px-6 pt-10">

  <!-- TITULO -->
  <div class="mb-8 flex items-center gap-4">
    <div class="bg-active p-4 rounded-2xl  shadow-none text-white flex items-center justify-center">
        <i class="fas fa-edit text-2xl"></i>
    </div>
    <div>
        <h1 class="text-2xl md:text-3xl font-semibold text-ink tracking-tight">Editar Cotización #{{ $cotizacion->id }}</h1>
        <p class="text-subtle font-medium mt-1">Actualiza los detalles del presupuesto o añade nuevos artículos.</p>
    </div>
  </div>

  <form action="{{ route('cotizaciones.update', $cotizacion->id) }}" method="POST" id="cot-form" class="space-y-6">
    @csrf
    @method('PUT')
    <input type="hidden" name="action" id="form-action" value="guardar">

    @if ($errors->any())
        <div class="bg-bad-bg text-bad p-4 rounded-xl mb-6 border border-line shadow-sm">
            <div class="flex items-center gap-2 font-bold mb-2">
                <i class="fas fa-exclamation-circle"></i> Por favor, corrige los siguientes errores:
            </div>
            <ul class="list-disc pl-5 text-sm font-medium">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- CLIENTE Y CONF -->
    <div class="card-premium border border-line p-6 md:p-8 relative">
      <!-- Decoración fondo -->
      
      
      <h2 class="text-lg font-bold text-ink mb-5 flex items-center gap-2">
        <span class="text-petal"><i class="fas fa-user-circle"></i></span> Datos de la Cotización
      </h2>
      
      <div class="grid md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
          <label class="text-xs font-bold text-subtle uppercase tracking-wider mb-2 block">Seleccionar Cliente</label>
          <div class="relative custom-select-container" x-data='{ 
              open: false, 
              search: "", 
              selected: "{{ $cotizacion->cliente->nombre ?? $cotizacion->cliente_nombre }}", 
              selectedId: "{{ $cotizacion->cliente_id }}",
              options: {!! json_encode($clientes->map(fn($c) => ['id' => $c->id, 'nombre' => $c->nombre, 'cedula' => $c->cedula, 'telefono' => $c->telefono])) !!},
              filteredOptions() {
                  if (this.search === "") return this.options;
                  const s = this.search.toLowerCase();
                  return this.options.filter(o => 
                      o.nombre.toLowerCase().includes(s) || 
                      (o.cedula && o.cedula.toLowerCase().includes(s)) ||
                      (o.telefono && o.telefono.toLowerCase().includes(s))
                  );
              },
              select(opt) {
                  this.selected = opt.nombre;
                  this.selectedId = opt.id;
                  this.open = false;
                  this.search = "";
                  // Activar evento de cambio manual para el controlador de "nuevo cliente"
                  const el = document.getElementById("cliente_id_hidden");
                  el.value = opt.id;
                  el.dispatchEvent(new Event("change"));
              }
          }'>
              <!-- Gatillo del Selector -->
              <div @click="open = !open" class="input-premium flex items-center justify-between cursor-pointer bg-sheet">
                  <span x-text="selected || 'Seleccionar existente...'" :class="selected ? 'text-ink font-bold' : 'text-subtle'"></span>
                  <i class="fas fa-search text-xs opacity-30"></i>
              </div>

              <!-- Menu Desplegable -->
              <div x-show="open" @click.away="open = false" x-cloak 
                  class="absolute z-50 w-full mt-2 bg-sheet rounded-2xl  border border-line overflow-hidden animate-in">
                  
                  <div class="p-3 border-b border-line bg-well">
                      <input type="text" x-model="search" placeholder="Buscar cliente..." 
                          class="w-full bg-sheet border border-line rounded-xl px-4 py-2 text-sm focus:border-line outline-none">
                  </div>

                  <div class="max-h-60 overflow-y-auto">
                      <template x-for="opt in filteredOptions()" :key="opt.id">
                          <div @click="select(opt)" 
                              class="px-4 py-3 hover:bg-well cursor-pointer border-b border-line last:border-0 transition-colors group">
                              <div class="flex flex-col">
                                  <span class="text-sm font-bold text-ink group-hover:text-petal" x-text="opt.nombre"></span>
                                  <div class="flex gap-3 mt-0.5">
                                      <span class="text-[10px] text-subtle font-bold" x-show="opt.cedula" x-text="'ID ' + opt.cedula"></span>
                                      <span class="text-[10px] text-subtle font-bold" x-show="opt.telefono" x-text="'Tel. ' + opt.telefono"></span>
                                  </div>
                              </div>
                          </div>
                      </template>
                      <div x-show="filteredOptions().length === 0" class="p-4 text-center text-xs text-subtle font-medium">
                          No se encontraron clientes.
                      </div>
                  </div>

                  <div class="p-3 bg-field">
                      <button type="button" @click="selected = 'Crear nuevo cliente'; selectedId = 'nuevo'; open = false; const el = document.getElementById('cliente_id_hidden'); el.value = 'nuevo'; el.dispatchEvent(new Event('change'));" 
                          class="w-full py-2 bg-active text-white rounded-xl text-xs font-semibold  shadow-none uppercase tracking-widest">
                          Crear Nuevo Cliente
                      </button>
                  </div>
              </div>

              <!-- Input Real Oculto -->
              <input type="hidden" name="cliente_id" id="cliente_id_hidden" value="{{ $cotizacion->cliente_id }}" required>
          </div>
        </div>
        
        <div>
          <label class="text-xs font-bold text-subtle uppercase tracking-wider mb-2 block">Moneda Base</label>
          <div class="relative">
              <select name="moneda_base" id="moneda_base" class="input-premium appearance-none pr-10">
                <option value="usd" {{ $cotizacion->moneda_base == 'usd' ? 'selected' : '' }}>Dólares (USD)</option>
                <option value="bs" {{ $cotizacion->moneda_base == 'bs' ? 'selected' : '' }}>Bolívares (Bs)</option>
              </select>
              <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-subtle">
                  <i class="fas fa-chevron-down text-xs"></i>
              </div>
          </div>
        </div>
        
        <!-- INPUT OCULTO para USD: siempre envia BCV -->
        <input type="hidden" name="tipo_tasa" id="tipo_tasa_usd_hidden" value="BCV" {{ $cotizacion->moneda_base == 'usd' ? '' : 'disabled' }}>

        <div id="tasa-plazo-wrap" style="{{ $cotizacion->moneda_base == 'usd' ? 'display: none;' : '' }}">
          <label class="text-xs font-bold text-subtle uppercase tracking-wider mb-2 block">Tasa / Plazo de Validez</label>
          <div class="relative">
              <select name="tipo_tasa" id="tipo_tasa" class="input-premium appearance-none pr-10" {{ $cotizacion->moneda_base == 'usd' ? 'disabled' : '' }}>
                @foreach($tasas as $tipo => $valor)
                    @if(in_array($tipo, ['BCV', '24H', '5D', '15D', '30D']))
                        <option value="{{ $tipo }}" data-valor="{{ $valor }}"
                            data-group="{{ $tipo === 'BCV' ? 'usd' : 'bs' }}"
                            {{ $cotizacion->tipo_tasa == $tipo ? 'selected' : '' }}>
                            @if($tipo === 'BCV')
                                BCV (Tasa Oficial: {{ number_format($valor, 4, ',', '.') }} Bs/$)
                            @else
                                {{ $tipo }} ({{ number_format($valor, 2, ',', '.') }} Bs)
                            @endif
                        </option>
                    @endif
                @endforeach
              </select>
              <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-subtle">
                  <i class="fas fa-chevron-down text-xs"></i>
              </div>
          </div>

          <!-- MENSAJE DE VALIDEZ -->
          <div id="validez-box" class="hidden mt-3 text-xs bg-field text-petal p-2 rounded-lg border border-line flex items-center gap-2">
              <i class="fas fa-info-circle"></i>
              <span><span id="validez-text"></span> <span class="font-bold" id="validez-fecha"></span></span>
          </div>
        </div>
      </div>

      <!-- NUEVO CLIENTE (Oculto) -->
      <div id="nuevo-cliente-fields" class="hidden mt-6 bg-sheet p-8 rounded-3xl border-2 border-line  shadow-none relative overflow-hidden">
        
        
        <h3 class="text-sm font-semibold text-petal mb-6 flex items-center gap-3 uppercase tracking-wider relative z-10">
            <span class="w-8 h-8 rounded-lg bg-active text-white flex items-center justify-center  shadow-none">
                <i class="fas fa-user-plus text-xs"></i>
            </span>
            Registrar Nuevo Cliente
        </h3>

        <div class="relative z-10 grid md:grid-cols-3 gap-6 mb-6">
          <div class="group">
            <label class="text-[10px] font-bold text-subtle uppercase tracking-widest mb-2 block ml-1 group-focus-within:text-petal transition-colors">Nombre / Razón Social *</label>
            <div class="relative">
                <i class="fas fa-building absolute left-4 top-1/2 -translate-y-1/2 text-caption text-sm"></i>
                <input type="text" name="nuevo_cliente[nombre]" class="input-premium bg-well pl-10 border-line focus:bg-sheet focus:border-line font-bold text-ink" placeholder="Ej. Inversiones VZ, C.A.">
            </div>
          </div>
          <div class="group">
            <label class="text-[10px] font-bold text-subtle uppercase tracking-widest mb-2 block ml-1 group-focus-within:text-petal transition-colors">Email / Correo</label>
            <div class="relative">
                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-caption text-sm"></i>
                <input type="email" name="nuevo_cliente[email]" class="input-premium bg-well pl-10 border-line focus:bg-sheet focus:border-line font-bold text-ink" placeholder="ejemplo@correo.com">
            </div>
          </div>
          <div class="group">
            <label class="text-[10px] font-bold text-subtle uppercase tracking-widest mb-2 block ml-1 group-focus-within:text-petal transition-colors">Teléfono / Celular</label>
            <div class="relative">
                <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-caption text-sm"></i>
                <input type="text" name="nuevo_cliente[telefono]" class="input-premium bg-well pl-10 border-line focus:bg-sheet focus:border-line font-bold text-ink" placeholder="0412-0000000">
            </div>
          </div>
        </div>

        <div class="relative z-10 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="group">
            <label class="text-[10px] font-bold text-subtle uppercase tracking-widest mb-2 block ml-1 group-focus-within:text-petal transition-colors">Cédula / RIF</label>
            <div class="flex gap-2">
                <select id="new_client_prefix" class="input-premium bg-well w-20 text-center font-semibold border-line focus:bg-sheet focus:border-line">
                    <option value="V">V</option>
                    <option value="J">J</option>
                    <option value="G">G</option>
                    <option value="E">E</option>
                </select>
                <input type="text" id="new_client_identifier" class="input-premium bg-well flex-1 font-semibold border-line focus:bg-sheet focus:border-line" placeholder="12345678">
                <input type="hidden" name="nuevo_cliente[cedula]" id="new_client_cedula_hidden">
            </div>
          </div>
          <div class="group">
            <label class="text-[10px] font-bold text-subtle uppercase tracking-widest mb-2 block ml-1 group-focus-within:text-petal transition-colors">Estado (Venezuela)</label>
            <div class="relative">
                <i class="fas fa-map-marker-alt absolute left-4 top-1/2 -translate-y-1/2 text-caption text-sm"></i>
                <select name="nuevo_cliente[estado]" class="input-premium bg-well pl-10 font-bold border-line focus:bg-sheet focus:border-line appearance-none">
                    <option value="">Seleccione un estado...</option>
                    @php
                        $estados = ["Amazonas", "Anzoátegui", "Apure", "Aragua", "Barinas", "Bolívar", "Carabobo", "Cojedes", "Delta Amacuro", "Distrito Capital", "Falcón", "Guárico", "Lara", "Mérida", "Miranda", "Monagas", "Nueva Esparta", "Portuguesa", "Sucre", "Táchira", "Trujillo", "Vargas", "Yaracuy", "Zulia"];
                    @endphp
                    @foreach($estados as $est)
                        <option value="{{ $est }}">{{ $est === 'Vargas' ? 'La Guaira (Vargas)' : $est }}</option>
                    @endforeach
                </select>
                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-[10px] text-caption pointer-events-none"></i>
            </div>
          </div>
          <div class="md:col-span-2 lg:col-span-1 group">
            <label class="text-[10px] font-bold text-subtle uppercase tracking-widest mb-2 block ml-1 group-focus-within:text-petal transition-colors">Ubicación / Dirección</label>
            <div class="relative">
                <i class="fas fa-map-pin absolute left-4 top-1/2 -translate-y-1/2 text-caption text-sm"></i>
                <input type="text" name="nuevo_cliente[ubicacion]" class="input-premium bg-well pl-10 border-line focus:bg-sheet focus:border-line font-bold text-ink" placeholder="Ej. Calle 5, Local 2, Sector San Jose">
            </div>
          </div>
        </div>
      </div>
      
      <div class="mt-6">
        <label class="text-xs font-bold text-subtle uppercase tracking-wider mb-2 block">Comentarios u Observaciones (Opcional)</label>
        <textarea name="comentarios" rows="2" class="input-premium resize-none" placeholder="Escribe aquí cualquier detalle adicional para el cliente...">{{ $cotizacion->comentarios }}</textarea>
      </div>
    </div>

    <!-- PRODUCTOS Y CAJA DE TOTALES -->
    <div class="grid lg:grid-cols-3 gap-6 items-start">
        
        <!-- PANEL IZQUIERDO: PRODUCTOS Y DESCUENTOS -->
        <div class="lg:col-span-2 space-y-6">
            <div class="card-premium border border-line p-6 overflow-hidden">
              <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-5 gap-4">
                <h2 class="text-lg font-bold text-ink flex items-center gap-2">
                  <span class="text-petal"><i class="fas fa-boxes"></i></span> Lista de Productos
                </h2>
                <button type="button" id="btn-add" class="btn-premium bg-field text-petal border border-line hover:bg-active hover:text-white px-4 py-2 text-sm flex items-center gap-2 w-full sm:w-auto justify-center">
                  <i class="fas fa-plus"></i> Añadir Producto
                </button>
              </div>
              
              <div class="overflow-x-auto">
                <table class="min-w-full table-premium">
                  <thead class="bg-well border-b border-line">
                    <tr>
                      <th class="text-center w-16">Item</th>
                      <th class="text-left">Producto Seleccionado</th>
                      <th class="text-right w-24">Precio</th>
                      <th class="text-center w-24">Cant.</th>
                      <th class="text-right w-28">Subtotal</th>
                      <th class="text-center w-16">Quitar</th>
                    </tr>
                  </thead>
                  <tbody id="productos-body" class="text-sm text-ink font-medium divide-y divide-line"></tbody>
                </table>
              </div>
            </div>
            
            <!-- PANEL DESCUENTOS Y EXENTOS-->
            <div class="card-premium border border-line p-6 flex flex-col md:flex-row gap-6">
              <div class="flex-1">
                <label class="text-xs font-bold text-subtle uppercase tracking-wider mb-2 flex items-center gap-2">
                    <i class="fas fa-percentage text-good"></i> Descuento
                </label>
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <input type="number" name="descuento_valor" id="descuento" value="{{ $cotizacion->descuento }}" min="0" step="any" class="input-premium pr-8 text-lg font-bold text-ink">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-subtle font-bold" id="descuento-simbolo">{{ $cotizacion->descuento_tipo === 'porcentaje' ? '%' : ($cotizacion->moneda_base === 'usd' ? '$' : 'Bs') }}</span>
                    </div>
                    <select name="descuento_tipo" id="descuento_tipo" class="input-premium w-32 font-bold text-subtle">
                        <option value="porcentaje" {{ $cotizacion->descuento_tipo === 'porcentaje' ? 'selected' : '' }}>Porcentaje (%)</option>
                        <option value="monto" {{ $cotizacion->descuento_tipo === 'monto' ? 'selected' : '' }}>Monto Fijo</option>
                    </select>
                </div>
              </div>
              <div class="flex-1">
                <label class="text-xs font-bold text-subtle uppercase tracking-wider mb-2 flex items-center gap-2">
                    <i class="fas fa-ban text-bad"></i> Montos Exentos (<span class="moneda-label">USD</span>)
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-subtle font-bold moneda-simbolo">{{ $cotizacion->moneda_base === 'usd' ? '$' : 'Bs' }}</span>
                    <input type="number" name="no_grabadas" id="no_grabadas" value="{{ $cotizacion->no_grabadas }}" min="0" step="any" class="input-premium pl-8 text-lg font-bold text-ink">
                </div>
              </div>
            </div>
        </div>

        <!-- PANEL DERECHO: TOTALES -->
        <div class="card-premium border border-line p-0 overflow-hidden sticky top-24">
            <div class="bg-gradient-to-r from-sheet to-well p-5 text-white">
                <h3 class="font-bold text-lg flex items-center gap-2 tracking-wide"><i class="fas fa-calculator text-petal"></i> Resumen del Pedido</h3>
            </div>
            <div class="p-6">
              <table class="w-full text-base">
                <tbody class="divide-y divide-line">
                  <tr>
                    <td class="py-3 text-subtle font-medium">Sub-total</td>
                    <td class="py-3 text-right font-bold text-ink"><span id="subtotal">0.00</span></td>
                  </tr>
                  <tr>
                    <td class="py-3 text-subtle font-medium">Descuento aplicado</td>
                    <td class="py-3 text-right font-bold text-good">-<span id="descuento-total">0.00</span></td>
                  </tr>
                  <tr>
                    <td class="py-3 text-subtle font-medium">Base Imponible</td>
                    <td class="py-3 text-right font-bold text-ink"><span id="base-imponible">0.00</span></td>
                  </tr>
                  <tr>
                    <td class="py-3 text-subtle font-medium">IVA (16%)</td>
                    <td class="py-3 text-right font-bold text-bad">+<span id="iva-total">0.00</span></td>
                  </tr>
                  <tr>
                    <td class="py-3 text-subtle font-medium">Exentos / No gravados</td>
                    <td class="py-3 text-right font-bold text-ink">+<span id="no-grabadas-total">0.00</span></td>
                  </tr>
                </tbody>
              </table>

              <div class="mt-4 pt-5 border-t-2 border-line flex justify-between items-center">
                  <span class="text-xs font-semibold uppercase tracking-widest text-subtle">Importe Total</span>
                  <span class="text-3xl font-semibold text-ink tracking-tight" id="total-general">0.00</span>
              </div>
            </div>
            
            <!-- ACCIONES -->
            <div class="bg-well border-t border-line p-6 flex flex-col gap-3">
              <button type="submit" onclick="document.getElementById('form-action').value='guardar_pdf'"
                class="btn-premium w-full py-3.5 bg-gradient-to-r from-sheet to-well text-white text-base  shadow-none flex items-center justify-center gap-2">
                <i class="fas fa-file-pdf"></i> Actualizar y Generar PDF
              </button>
              
              <div class="flex gap-3">
                  <button type="submit" onclick="document.getElementById('form-action').value='guardar'" class="btn-premium flex-1 py-3 bg-active text-white  shadow-none flex items-center justify-center gap-2 text-sm">
                    <i class="fas fa-save"></i> Guardar Cambios
                  </button>
                  <a href="{{ route('cotizaciones.pendientes') }}" class="btn-premium flex-1 py-3 bg-sheet border border-line text-subtle hover:bg-well text-center flex items-center justify-center gap-2 text-sm">
                     Volver
                  </a>
              </div>
            </div>
        </div>

    </div>
  </form>
</div>
@endsection

@section('styles')
<style>
    /* Modern Inputs */
    .input-premium {
        width: 100%;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 0.6rem 1rem;
        transition: all 0.2s;
        outline: none;
        background: var(--shell);
        font-size: 0.9rem;
    }
    .input-premium:focus {
        border-color: var(--plum);
        background: var(--panel);
        box-shadow: 0 0 0 4px rgba(158,123,159, 0.1);
    }
    
    .table-premium th { text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; color: var(--label); font-weight: 700; padding: 12px 16px; }
    .table-premium td { padding: 12px 16px; border-top: 1px solid var(--line); }
</style>
@endsection

@section('scripts')
<script>
const productosData = @json($productosData);
const productosActuales = @json($productosActuales);
const tbody = document.getElementById('productos-body');
const monedaSelect = document.getElementById('moneda_base');
const tipoTasaSelect = document.getElementById('tipo_tasa');
const descuentoInput = document.getElementById('descuento');
const descuentoTipoSelect = document.getElementById('descuento_tipo');
const descuentoSimbolo = document.getElementById('descuento-simbolo');
const noGrabadasInput = document.getElementById('no_grabadas');
const monedaLabel = document.querySelector('.moneda-label');
const monedaSimbolo = document.querySelector('.moneda-simbolo');

const subtotalElem = document.getElementById('subtotal');
const descuentoTotalElem = document.getElementById('descuento-total');
const noGrabadasTotalElem = document.getElementById('no-grabadas-total');
const baseImponibleElem = document.getElementById('base-imponible');
const ivaElem = document.getElementById('iva-total');
const totalGeneralElem = document.getElementById('total-general');

let index = 0;

// Mostrar campos de cliente nuevo
document.getElementById('cliente_id_hidden').addEventListener('change', e => {
  const isNuevo = e.target.value === 'nuevo';
  document.getElementById('nuevo-cliente-fields').classList.toggle('hidden', !isNuevo);
  
  // Requerir el nombre si es un nuevo cliente
  const inputNombre = document.querySelector('input[name="nuevo_cliente[nombre]"]');
  if(inputNombre) inputNombre.required = isNuevo;
});

// Concatenar Cédula/RIF en envío y aplicar máscaras
document.getElementById('cot-form').addEventListener('submit', function() {
    const prefix = document.getElementById('new_client_prefix')?.value;
    const identifier = document.getElementById('new_client_identifier')?.value;
    const hidden = document.getElementById('new_client_cedula_hidden');
    if (prefix && identifier && hidden) {
        hidden.value = prefix + '-' + identifier; // Se agrega guion según nueva solicitud
    }
});

// Mascaras y restricciones para nuevo cliente
document.addEventListener('DOMContentLoaded', function() {
    const newPhoneInput = document.querySelector('input[name="nuevo_cliente[telefono]"]');
    const newIdentifierInput = document.getElementById('new_client_identifier');

    if (newPhoneInput) {
        newPhoneInput.addEventListener('input', function(e) {
            let value = this.value.replace(/[^0-9]/g, '');
            if (value.length > 4) {
                value = value.slice(0, 4) + '-' + value.slice(4, 11);
            }
            this.value = value;
        });
    }

    if (newIdentifierInput) {
        newIdentifierInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
});

// Crear fila de producto
function crearFila(productoId = null, cantidad = 1, item_numero = null) {
  const tr = document.createElement('tr');
  tr.classList.add('producto-row', 'hover:bg-well', 'transition-colors');

  const finalItemNumero = item_numero !== null ? item_numero : (index + 1);

  tr.innerHTML = `
    <td class="text-center font-mono text-subtle font-bold"><input type="text" name="productos[index_marker][item_numero]" class="w-12 text-center input-premium !p-1 !rounded-md bg-sheet border-line text-ink" value="${finalItemNumero}"></td>
    <td>
      <select name="productos[index_marker][id]" required class="input-premium !py-2 !px-3 font-semibold text-ink">
        <option value="">Seleccione o busque un producto...</option>
        ${productosData.map(p => `<option value="${p.id}" data-price="${p.precio_usd}" ${productoId == p.id ? 'selected' : ''}>${p.nombre} ($${p.precio_usd.toFixed(2)})</option>`).join('')}
      </select>
    </td>
    <td class="text-right precio-text font-semibold text-subtle tracking-tight">$0.00</td>
    <td class="text-center">
        <input type="number" name="productos[index_marker][cantidad]" value="${cantidad}" min="1" class="w-16 input-premium !p-1 text-center font-bold text-ink !rounded-md mx-auto block">
    </td>
    <td class="text-right subtotal-text font-semibold text-petal tracking-tight text-base">$0.00</td>
    <td class="text-center">
        <button type="button" class="w-8 h-8 rounded-full bg-bad-bg text-bad hover:bg-bad-bg hover:text-white transition-colors flex items-center justify-center mx-auto" title="Quitar item">
            <i class="fas fa-times"></i>
        </button>
    </td>
  `;

  // Reemplazar index_marker por el index actual
  tr.innerHTML = tr.innerHTML.replace(/index_marker/g, index);

  tbody.appendChild(tr);

  const select = tr.querySelector('select');
  const input = tr.querySelector('input[type="number"]');
  const btnEliminar = tr.querySelector('button');

  select.addEventListener('change', () => updateFila(tr));
  input.addEventListener('input', () => updateFila(tr));
  btnEliminar.addEventListener('click', () => { tr.remove(); calcularTotales(); reindexarFilas(); });

  updateFila(tr);
  index++;
}

// Reindexar filas a eliminar 
function reindexarFilas() {
    const filas = tbody.querySelectorAll('.producto-row');
    filas.forEach((tr, i) => {
        tr.querySelector('input[type="text"]').value = i + 1;
    });
}

// Actualiza fila
function updateFila(tr) {
  const select = tr.querySelector('select');
  const cantidad = parseInt(tr.querySelector('input[type="number"]').value) || 0;
  const precioUsd = parseFloat(select.selectedOptions[0]?.dataset.price || 0);
  const tasa = parseFloat(tipoTasaSelect.selectedOptions[0]?.dataset.valor || 1);

  const subtotalUsd = precioUsd * cantidad;
  const subtotalBs = subtotalUsd * tasa;

  tr.querySelector('.precio-text').textContent =
    monedaSelect.value === 'usd'
      ? `$${precioUsd.toFixed(2)}`
      : `Bs ${ (precioUsd * tasa).toFixed(2) }`;

  tr.querySelector('.subtotal-text').textContent =
    monedaSelect.value === 'usd'
      ? `$${subtotalUsd.toFixed(2)}`
      : `Bs ${subtotalBs.toFixed(2)}`;

  calcularTotales();
}

// Calcular totales
function calcularTotales() {
  let subtotal = 0;
  const tasa = parseFloat(tipoTasaSelect.selectedOptions[0]?.dataset.valor || 1);

  document.querySelectorAll('.producto-row').forEach(tr => {
    const select = tr.querySelector('select');
    const cantidad = parseInt(tr.querySelector('input[type="number"]').value) || 0;
    const precioUsd = parseFloat(select.selectedOptions[0]?.dataset.price || 0);

    const subtotalUsd = precioUsd * cantidad;

    subtotal += monedaSelect.value === 'usd'
      ? subtotalUsd
      : subtotalUsd * tasa;
  });

  const descuentoValor = parseFloat(descuentoInput.value) || 0;
  const descuentoTipo = descuentoTipoSelect.value;
  let descuentoCalc = 0;

  if (descuentoTipo === 'porcentaje') {
    descuentoCalc = subtotal * (descuentoValor / 100);
  } else {
    descuentoCalc = descuentoValor;
  }

  const baseImponible = subtotal - descuentoCalc;
  const iva = baseImponible * 0.16;

  // NO GRABADAS SIEMPRE EN USD (en input)
  const noGrabadasUsd = parseFloat(noGrabadasInput.value) || 0;

  // DEPENDIENDO DE LA MONEDA SE CONVIERTE PARA SUMAR
  const noGrabadasMostrar =
    monedaSelect.value === 'usd'
      ? noGrabadasUsd
      : noGrabadasUsd * tasa;

  const total = baseImponible + iva + noGrabadasMostrar;

  const formato = monedaSelect.value === 'usd' ? '$' : 'Bs ';

  subtotalElem.textContent = formato + subtotal.toFixed(2);
  descuentoTotalElem.textContent = formato + descuentoCalc.toFixed(2);
  noGrabadasTotalElem.textContent = formato + noGrabadasMostrar.toFixed(2);
  baseImponibleElem.textContent = formato + baseImponible.toFixed(2);
  ivaElem.textContent = formato + iva.toFixed(2);
  totalGeneralElem.textContent = formato + total.toFixed(2);
}

// Eventos
document.getElementById('btn-add').addEventListener('click', () => crearFila());
descuentoInput.addEventListener('input', calcularTotales);
descuentoTipoSelect.addEventListener('change', () => {
    const isPorcentaje = descuentoTipoSelect.value === 'porcentaje';
    const moneda = monedaSelect.value === 'usd' ? '$' : 'Bs';
    descuentoSimbolo.textContent = isPorcentaje ? '%' : moneda;
    calcularTotales();
});
noGrabadasInput.addEventListener('input', calcularTotales);

monedaSelect.addEventListener('change', () => {
  const isUsd = monedaSelect.value === 'usd';
  const isPorcentaje = descuentoTipoSelect.value === 'porcentaje';

  if(monedaSimbolo) monedaSimbolo.textContent = isUsd ? '$' : 'Bs';
  if(descuentoSimbolo) {
      if(isPorcentaje) {
          descuentoSimbolo.textContent = '%';
      } else {
          descuentoSimbolo.textContent = isUsd ? '$' : 'Bs';
      }
  }
  filtrarTipoTasa();
  document.querySelectorAll('.producto-row').forEach(tr => updateFila(tr));
  actualizarValidez();
  calcularTotales();
});

tipoTasaSelect.addEventListener('change', () => {
  document.querySelectorAll('.producto-row').forEach(tr => updateFila(tr));
  actualizarValidez();
  calcularTotales();
});

// VALIDEZ
const validezBox   = document.getElementById('validez-box');
const validezText  = document.getElementById('validez-text');
const validezFecha = document.getElementById('validez-fecha');

function actualizarValidez() {
  const moneda = monedaSelect.value;
  const plazo  = tipoTasaSelect.value;

  if (moneda !== 'bs') {
    validezBox.classList.add('hidden');
    return;
  }

  let dias = 0;
  if (plazo === '24H') dias = 1;
  if (plazo === '5D')  dias = 5;
  if (plazo === '15D') dias = 15;
  if (plazo === '30D') dias = 30;

  if (!dias) {
    validezBox.classList.add('hidden');
    return;
  }

  const hoy = new Date();
  hoy.setDate(hoy.getDate() + dias);

  const fecha = hoy.toLocaleDateString('es-VE', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  });

  validezText.textContent  = 'La cotización será válida hasta el';
  validezFecha.textContent = fecha;

  validezBox.classList.remove('hidden');
}

// Inicializar productos actuales
if (productosActuales.length > 0) {
    productosActuales.forEach(p => {
        crearFila(p.id, p.cantidad, p.item_numero);
    });
} else {
    crearFila();
}

actualizarValidez();
calcularTotales();

// Filtrar opciones de tipo_tasa según la moneda
function filtrarTipoTasa() {
  const isUsd = monedaSelect.value === 'usd';
  const wrap = document.getElementById('tasa-plazo-wrap');
  const hiddenBcv = document.getElementById('tipo_tasa_usd_hidden');

  if (isUsd) {
    wrap.style.display = 'none';
    tipoTasaSelect.disabled = true;
    if (hiddenBcv) hiddenBcv.disabled = false;
  } else {
    wrap.style.display = '';
    tipoTasaSelect.disabled = false;
    if (hiddenBcv) hiddenBcv.disabled = true;

    const opciones = tipoTasaSelect.querySelectorAll('option');
    let primeraVisible = null;
    opciones.forEach(opt => {
      opt.hidden = (opt.dataset.group !== 'bs');
      if (!opt.hidden && !primeraVisible) primeraVisible = opt;
    });
    // Si la opción actual quedó oculta, seleccionar la primera visible
    const actual = tipoTasaSelect.selectedOptions[0];
    if (actual && actual.hidden && primeraVisible) {
      tipoTasaSelect.value = primeraVisible.value;
    }
  }
  calcularTotales();
}

filtrarTipoTasa();
</script>
@endsection
