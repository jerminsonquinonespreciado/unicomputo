<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1 class="mb-4">Editar Producto</h1>

    <form action="{{ route('productos.update', $producto->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Código</label>
            <input
                type="text"
                name="codigo"
                class="form-control"
                value="{{ $producto->codigo }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input
                type="text"
                name="nombre"
                class="form-control"
                value="{{ $producto->nombre }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input
                type="number"
                name="precio"
                class="form-control"
                value="{{ $producto->precio }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Cantidad</label>
            <input
                type="number"
                name="cantidad"
                class="form-control"
                value="{{ $producto->cantidad }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Categoría</label>
            <input
                type="text"
                name="categoria"
                class="form-control"
                value="{{ $producto->categoria }}"
                required>
        </div>

        <button type="submit" class="btn btn-warning">
            Actualizar Producto
        </button>

        <a href="{{ route('productos.index') }}" class="btn btn-secondary">
            Volver
        </a>

    </form>

</div>

</body>
</html>