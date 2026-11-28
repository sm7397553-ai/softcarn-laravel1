@extends('layouts.app')
@section('title', 'Registrar venta')
@section('content')
<form method="POST" action="{{ route('ventas.store') }}" id="formVenta">@csrf
<div class="panel"><h2>Agregar productos</h2>
  <div class="row">
    <div class="form-group"><label>Producto</label><select id="selProd">
      @foreach($productos as $p)
        <option value="{{ $p->id_producto }}" data-precio="{{ $p->precio }}" data-stock="{{ $p->stock_actual }}" data-medida="{{ $p->tipoMedida->nombre }}">{{ $p->nombre }} (${{ number_format($p->precio, 0, ',', '.') }}/{{ $p->tipoMedida->nombre }} · stock {{ rtrim(rtrim($p->stock_actual, '0'), '.') }})</option>
      @endforeach</select></div>
    <div class="form-group"><label>Cantidad</label><input type="number" id="cant" step="0.001" min="0.001" value="1"></div>
    <div class="form-group"><label>&nbsp;</label><button type="button" class="btn btn-secondary" id="btnAdd">Agregar</button></div>
  </div>
  <table class="data-table"><thead><tr><th>Producto</th><th>Cant.</th><th>Subtotal</th><th></th></tr></thead><tbody id="carrito"></tbody></table>
</div>
<div class="panel"><h2>Facturación</h2>
  <div class="row">
    <div class="form-group"><label>Cliente (opcional)</label><select name="id_cliente"><option value="">Cliente ocasional</option>
      @foreach($clientes as $c)<option value="{{ $c->id_cliente }}">{{ $c->nombre }} {{ $c->documento ? '· '.$c->documento : '' }}</option>@endforeach</select></div>
    <div class="form-group"><label>Descuento ($)</label><input type="number" name="descuento" id="desc" min="0" step="0.01" value="0"></div>
  </div>
  <p>Subtotal: <b id="tSub">$0</b> · IVA 19%: <b id="tIva">$0</b> · Total: <b id="tTot" style="font-size:1.3rem">$0</b></p>
  <button class="btn btn-primary" id="btnVender">Registrar venta</button>
</div>
</form>
@endsection
@push('scripts')
<script>
  const IVA = {{ $iva }}, items = [], $ = id => document.getElementById(id);
  const money = n => '$' + Math.round(n).toLocaleString('es-CO');
  function pintar() {
    let sub = 0;
    $('carrito').innerHTML = items.map((it, i) => { sub += it.precio * it.cant;
      return `<tr><td>${it.nombre}<input type="hidden" name="items[${i}][id_producto]" value="${it.id}"><input type="hidden" name="items[${i}][cantidad]" value="${it.cant}"></td>
        <td>${it.cant} ${it.medida}</td><td>${money(it.precio * it.cant)}</td><td><button type="button" class="btn-sm" onclick="quitar(${i})">Quitar</button></td></tr>`; }).join('')
      || '<tr><td colspan="4" style="text-align:center">Carrito vacío</td></tr>';
    const d = Math.min(parseFloat($('desc').value) || 0, sub), iva = (sub - d) * IVA;
    $('tSub').textContent = money(sub); $('tIva').textContent = money(iva); $('tTot').textContent = money(sub - d + iva);
  }
  function quitar(i) { items.splice(i, 1); pintar(); }
  $('btnAdd').onclick = () => {
    const o = $('selProd').selectedOptions[0], cant = parseFloat($('cant').value);
    if (!o || !(cant > 0)) return Swal.fire({icon:'warning', title:'Cantidad inválida', confirmButtonColor:'#9B1B1B'});
    const ya = items.find(x => x.id == o.value), total = (ya ? ya.cant : 0) + cant;
    if (total > parseFloat(o.dataset.stock)) return Swal.fire({icon:'error', title:'Stock insuficiente', text:'Disponible: ' + o.dataset.stock, confirmButtonColor:'#9B1B1B'});
    if (ya) ya.cant = total; else items.push({id:o.value, nombre:o.text.split(' (')[0], precio:parseFloat(o.dataset.precio), cant, medida:o.dataset.medida});
    pintar();
  };
  $('desc').oninput = pintar;
  $('formVenta').onsubmit = e => { if (!items.length) { e.preventDefault(); Swal.fire({icon:'warning', title:'Agrega al menos un producto', confirmButtonColor:'#9B1B1B'}); } };
  pintar();
</script>
@endpush
