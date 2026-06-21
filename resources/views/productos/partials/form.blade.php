<div class="col-md-6">
    <label class="form-label fw-semibold">Código</label>
    <input type="text" name="codigo" value="{{ old('codigo', $producto->codigo ?? '') }}" class="form-control" placeholder="Ej: P-001" required>
</div>
<div class="col-md-6">
    <label class="form-label fw-semibold">Categoría</label>
    <input type="text" name="categoria" value="{{ old('categoria', $producto->categoria ?? '') }}" class="form-control" placeholder="Ej: Accesorios" required>
</div>
<div class="col-12">
    <label class="form-label fw-semibold">Nombre del producto</label>
    <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre ?? '') }}" class="form-control" placeholder="Ej: Mouse inalámbrico" required>
</div>
<div class="col-md-6">
    <label class="form-label fw-semibold">Precio</label>
    <div class="input-group">
        <span class="input-group-text rounded-start-4">$</span>
        <input type="number" step="0.01" min="0" name="precio" value="{{ old('precio', $producto->precio ?? '') }}" class="form-control" placeholder="0" required>
    </div>
</div>
<div class="col-md-6">
    <label class="form-label fw-semibold">Cantidad</label>
    <input type="number" min="0" name="cantidad" value="{{ old('cantidad', $producto->cantidad ?? '') }}" class="form-control" placeholder="0" required>
</div>
<div class="col-12 d-flex flex-wrap gap-2 pt-2">
    <button type="submit" class="btn btn-primary px-4">{{ ($modo ?? 'crear') === 'editar' ? 'Guardar cambios' : 'Registrar producto' }}</button>
    <a href="{{ route('productos.index') }}" class="btn btn-light border px-4">Cancelar</a>
</div>
