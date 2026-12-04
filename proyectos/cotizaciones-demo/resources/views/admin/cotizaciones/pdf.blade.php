<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cotización #{{ $cotizacion->id }} - {{ $cotizacion->cliente_nombre }}</title>

<style>
@page { margin: 0px; }

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 12px;
    color: #222;
}

.page-content { 
    padding: 14px 22px 0 22px;
}

/* HEADER */
.header {
    width: 100%;              
    display: table;
    margin: 0 0 25px;     
}

.logo {
    display: table-cell;
    width: 140px;
    vertical-align: middle;
}

.logo img {
    width: 130px;
    padding-right:20px;
}

.empresa {
    display: table-cell;
    padding-left: 12px;
    vertical-align: middle;
    border-left: 3px solid #604a62;
}

.empresa h2 {
    margin: 0 0 6px;
    font-size: 15px;
}

.empresa p {
    margin: 2px 0;
    font-size: 10px;
}


/* INFO */
table.info { width: 100%; margin-bottom: 18px;}
table.info td { vertical-align: top; padding: 3px; font-size: 10px; }

/* BARRA */
table.barra {
    width: 100%;
    background: #302833;
    color: #fff;
    border-collapse: collapse;
    margin-bottom: 6px;
    border-collapse: collapse; /* importante para que los bordes no se dupliquen */
}
table.barra th, table.barra td {
    padding: 7px;
    font-size: 11px;
    text-align: center;
    border: 1px solid #fff; /* aquí agregamos el borde blanco */
}

/* PRODUCTOS */
table.productos {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
table.productos th {
    background: #604a62;
    color: #fff;
    font-size: 11px;
    padding: 6px;
    border: 1px solid #999;
}
table.productos td {
    padding: 6px;
    border: 1px solid #999;
    font-size: 11px;
}

.right { text-align: right; }
.center { text-align: center; }

/* TOTALES */
.totales-wrap {
    width: 50%;
    margin-top: 20px;
    margin-left: auto;   /* 🔥 esto lo empuja a la derecha */
}

table.totales {
    width: 100%;
    border-collapse: collapse;
}
table.totales td {
    border: 1px solid #999;
    padding: 6px;
    font-size: 11px;
}
.tot-label { background: #f1edf2; font-weight: bold; }
.tot-value { text-align: right; font-weight: bold; }

/* Footer */
.footer {
    position: fixed;
    left: 0;
    bottom: -20px;
    width: 100vw;
    height: 170px;
}
.footer img {
    width: 100%;
    height: 170px;
    object-fit: cover;
}
</style>
</head>

<body>

@php
$tasaVerdadera = $cotizacion->tasa_verdadera;
$summary = $cotizacion->financial_summary;

$moneda = $cotizacion->moneda_base;
$esBs   = $moneda === 'bs';

$tasa = $summary['tasa'];
$tasaParaConversion = $tasaVerdadera;

$subtotalBs = $summary['subtotal_bs'];
$subtotalUsd = $summary['subtotal_usd'];

$descuentoBs = $summary['descuento_bs'];
$descuentoUsd = $summary['descuento_usd'];

$baseBs = $summary['base_bs'];
$baseUsd = $summary['base_usd'];

$ivaBs = $summary['iva_bs'];
$ivaUsd = $summary['iva_usd'];

$noGrabadasBs = $summary['no_grabadas_bs'];
$noGrabadasUsd = $summary['no_grabadas_usd'];

$totalBs = $summary['total_bs'];
$totalUsd = $summary['total_usd'];

/* ====== VALIDEZ DE LA COTIZACIÓN (SOLO TEXTO) ====== */
$fechaValidez = null;
$textoPlazo   = null;

if ($cotizacion->moneda_base === 'bs' && $cotizacion->tipo_tasa) {

    $textoPlazo = match ($cotizacion->tipo_tasa) {
        '24H' => '24 horas',
        '5D'  => '5 días',
        '15D' => '15 días',
        '30D' => '30 días',
        default => null,
    };

    $dias = match ($cotizacion->tipo_tasa) {
        '24H' => 1,
        '5D'  => 5,
        '15D' => 15,
        '30D' => 30,
        default => 0,
    };

    if ($dias > 0) {
        $fechaValidez = $cotizacion->created_at->copy()->addDays($dias);
    }
}
@endphp

<div class="page-content">

<!-- HEADER -->
<div class="header">
    <div class="logo">
        <img src="{{ public_path('images/logo.png') }}">
    </div>
    <div class="empresa">
        <h2>COTIZACIONES DEMO</h2>
        <p><strong>REFERENCIA:</strong> DEMO</p>
        <p><strong>DOCUMENTO DE DEMOSTRACIÓN</strong></p>
        <p><strong>DATOS DE EJEMPLO</strong></p>
    </div>
</div>

<!-- INFO -->
<table class="info">
<tr>
<td width="60%">
<p><strong>CLIENTE:</strong> {{ $cotizacion->cliente_nombre }}</p>
<p><strong>ESTADO:</strong> {{ $cotizacion->cliente_estado ?: 'N/A' }}</p>
<p><strong>UBICACIÓN:</strong> {{ $cotizacion->cliente_ubicacion ?: 'No especificada' }}</p>
<p><strong>RIF / CÉDULA:</strong> {{ $cotizacion->cedula_formateada }}</p>
<p><strong>CONTACTO:</strong> {{ $cotizacion->cliente_telefono ?: 'No registrado' }}</p>
<p><strong>CORREO:</strong> {{ $cotizacion->cliente_email ?: 'No registrado' }}</p>
</td>
<td width="40%">
<p><strong>COTIZACIÓN Nº:</strong> COT-{{ str_pad($cotizacion->id,7,'0',STR_PAD_LEFT) }}</p>
<p><strong>FECHA:</strong> {{ $cotizacion->created_at->format('d/m/Y') }}</p>
<p><strong>MONEDA:</strong> {{ strtoupper($moneda) }}</p>
</td>
</tr>
</table>

@php
    // $tasaVerdadera ya fue definido arriba
@endphp

<!-- BARRA -->
<table class="barra">
<tr>
    <th>Teléfono</th>
    <th>Ejecutivo</th>
    <th>Cód. Vendedor</th>
    <th>Condición</th>
    @if($esBs)<th>BCV</th>@endif
</tr>
<tr>
    <td>{{ $cotizacion->vendedor->telefono ?? 'N/A' }}</td>
    <td>{{ $cotizacion->vendedor->name ?? 'N/A' }}</td>
    <td>{{ isset($cotizacion->vendedor->numero_vendedor) ? str_pad(intval($cotizacion->vendedor->numero_vendedor), 3, '0', STR_PAD_LEFT) : '000' }}</td>
    <td>{{ ucfirst($cotizacion->plazo ?? 'contado') }}</td>
    @if($esBs)<td>{{ number_format($tasaVerdadera, 4, ',', '.') }}</td>@endif
</tr>
</table>

<!-- PRODUCTOS -->
<table class="productos">
@if($esBs)
<thead>
<tr>
    <th style="width:35px;">ITEM</th>
    <th style="width:75px;">CÓDIGO</th>
    <th>MATERIAL</th>
    <th style="width:85px;">PRECIO BS</th>
    <th style="width:85px;">PRECIO USD</th>
    <th style="width:45px;">CANT.</th>
    <th style="width:95px;">TOTAL BS</th>
    <th style="width:95px;">TOTAL USD</th>
</tr>
</thead>
<tbody>
@foreach($cotizacion->productos as $index => $p)
<tr>
<td>{{ $p->pivot->item_numero ?? ($index + 1) }}</td> <!-- NUMERO DE ITEM -->
<td>{{ $p->codigo ?? '-' }}</td>
<td>{{ $p->nombre }}</td>
<td class="right">Bs {{ number_format($p->pivot->precio_unitario_bs,2,',','.') }}</td>
<td class="right">$ {{ number_format($p->pivot->precio_unitario_usd,2,',','.') }}</td>
<td class="center">{{ $p->pivot->cantidad }}</td>
<td class="right">Bs {{ number_format($p->pivot->subtotal_bs,2,',','.') }}</td>
<td class="right">$ {{ number_format($p->pivot->subtotal_usd,2,',','.') }}</td>
</tr>
@endforeach
</tbody>
@else
<thead>
<tr>
    <th style="width:35px;">ITEM</th>
    <th style="width:85px;">CÓDIGO</th>
    <th>MATERIAL</th>
    <th style="width:105px;">PRECIO USD</th>
    <th style="width:45px;">CANT.</th>
    <th style="width:105px;">TOTAL USD</th>
</tr>
</thead>
<tbody>
@foreach($cotizacion->productos as $index => $p)
<tr>
<td>{{ $p->pivot->item_numero ?? ($index + 1) }}</td> <!-- NUMERO DE ITEM -->
<td>{{ $p->codigo ?? '-' }}</td>
<td>{{ $p->nombre }}</td>
<td class="right">$ {{ number_format($p->pivot->precio_unitario_usd,2,',','.') }}</td>
<td class="center">{{ $p->pivot->cantidad }}</td>
<td class="right">$ {{ number_format($p->pivot->subtotal_usd,2,',','.') }}</td>
</tr>
@endforeach
</tbody>
@endif
</table>

<!-- TOTALES -->
<div class="totales-wrap">
<table class="totales">
@if($cotizacion->moneda_base === 'bs')
<tr><td class="tot-label">SUBTOTAL</td><td class="tot-value">Bs {{ number_format($subtotalBs,2,',','.') }}</td><td class="tot-value">$ {{ number_format($subtotalUsd,2,',','.') }}</td></tr>
<tr>
    <td class="tot-label">
        DESCUENTO {{ $cotizacion->descuento_tipo === 'porcentaje' ? '(' . $cotizacion->descuento . '%)' : '' }}
    </td>
    <td class="tot-value">Bs {{ number_format($descuentoBs,2,',','.') }}</td>
    <td class="tot-value">$ {{ number_format($descuentoUsd,2,',','.') }}</td>
</tr>
<tr><td class="tot-label">BASE IMPONIBLE</td><td class="tot-value">Bs {{ number_format($baseBs,2,',','.') }}</td><td class="tot-value">$ {{ number_format($baseUsd,2,',','.') }}</td></tr>
<tr><td class="tot-label">IVA (16%)</td><td class="tot-value">Bs {{ number_format($ivaBs,2,',','.') }}</td><td class="tot-value">$ {{ number_format($ivaUsd,2,',','.') }}</td></tr>
<tr><td class="tot-label">NO GRABADAS</td><td class="tot-value">Bs {{ number_format($noGrabadasBs,2,',','.') }}</td><td class="tot-value">$ {{ number_format($noGrabadasUsd,2,',','.') }}</td></tr>
<tr><td class="tot-label">TOTAL</td><td class="tot-value">Bs {{ number_format($totalBs,2,',','.') }}</td><td class="tot-value">$ {{ number_format($totalUsd,2,',','.') }}</td></tr>
@else
<tr><td class="tot-label">SUBTOTAL</td><td class="tot-value">$ {{ number_format($subtotalUsd,2,',','.') }}</td></tr>
<tr>
    <td class="tot-label">
        DESCUENTO {{ $cotizacion->descuento_tipo === 'porcentaje' ? '(' . $cotizacion->descuento . '%)' : '' }}
    </td>
    <td class="tot-value">$ {{ number_format($descuentoUsd,2,',','.') }}</td>
</tr>
<tr><td class="tot-label">NO GRABADAS</td><td class="tot-value">$ {{ number_format($noGrabadasUsd,2,',','.') }}</td></tr>
<tr><td class="tot-label">BASE IMPONIBLE</td><td class="tot-value">$ {{ number_format($baseUsd,2,',','.') }}</td></tr>
<tr><td class="tot-label">IVA (16%)</td><td class="tot-value">$ {{ number_format($ivaUsd,2,',','.') }}</td></tr>
<tr><td class="tot-label">TOTAL</td><td class="tot-value">$ {{ number_format($totalUsd,2,',','.') }}</td></tr>
@endif
</table>
</div>

<!-- CONDICIONES COMERCIALES / NOTAS (ANTES DEL FOOTER) -->
<div style="
    margin: 26px 22px 22px 22px;   /* ⬅ arriba / derecha / abajo / izquierda */
    font-size: 10.5px;
    color: #333;
    border-top: 1px dashed #aaa;
    padding-top: 10px;
    padding-bottom: 6px;
">

    {{-- CONDICIONES COMERCIALES (SIEMPRE) --}}
    <p style="margin-bottom:6px;">
        <strong>Condiciones comerciales:</strong><br>
    </p>

    {{-- ================= BS ================= --}}
    @if($esBs && $fechaValidez && $textoPlazo)
        <p style="display:flex; justify-content:space-between; margin:0;">
            <span>
                <strong>Esta cotización es válida a: {{ $textoPlazo }}</strong><br>
            </span>
            <span style="font-weight:bold;">
                Vence el {{ $fechaValidez->format('d/m/Y') }}
            </span>
        </p>
        <p style="margin-top:4px;">
            <strong>{{ $cotizacion->comentarios }}</strong><br>
        </p>
    @endif

    {{-- ================= USD ================= --}}
    @if(!$esBs && !empty($cotizacion->comentarios))
        <p style="margin-top:4px;">
            <strong>{{ $cotizacion->comentarios }}</strong><br>
        </p>
    @endif

</div>


<!-- FOOTER -->
<div class="footer">
    <img src="{{ public_path('images/footer.png') }}">
</div>

</body>
</html>

