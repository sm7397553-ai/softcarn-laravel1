<div class="form-group"><label>Nombre</label><input name="nombre" value="{{ old('nombre', $producto->nombre ?? '') }}" required maxlength="80"></div>
    <div class="form-group"><label>Categoría</label><select name="id_categoria" required>
      @foreach($categorias as $c)<option value="{{ $c->id_categoria }}" @selected(old('id_categoria', $producto->id_categoria ?? null) == $c->id_categoria)>{{ $c->nombre }}</option>@endforeach</select></div>
    <div class="form-group"><label>Tipo de medida</label><select name="id_tipo_medida" required>
      @foreach($tipos as $t)<option value="{{ $t->id_tipo_medida }}" @selected(old('id_tipo_medida', $producto->id_tipo_medida ?? null) == $t->id_tipo_medida)>{{ $t->nombre }}</option>@endforeach</select></div>
    <div class="form-group"><label>Precio</label><input type="number" step="0.01" min="0" name="precio" value="{{ old('precio', $producto->precio ?? '') }}" required></div>