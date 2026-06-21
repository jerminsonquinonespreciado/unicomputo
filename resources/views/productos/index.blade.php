<x-app-layout>
    <x-slot name="header">
        @php
            $totalProductos = $productos->count();
            $valorInventario = $productos->sum(fn($p) => $p->precio * $p->cantidad);
            $stockTotal = $productos->sum('cantidad');
            $categorias = $productos->pluck('categoria')->filter()->unique()->count();
        @endphp

        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
            <div>
                <span class="brand-pill px-3 py-2 rounded-pill fw-semibold">Gestión de productos</span>
                <h1 class="section-title mt-3 mb-2">Inventario de Unicomputo</h1>
                <p class="text-secondary mb-0">Todo el módulo quedó organizado en una sola vista: resumen, formulario de registro y tabla de administración.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ url('/api/productos') }}" target="_blank" class="btn btn-soft">Ver API JSON</a>
            </div>
        </div>

        <div class="row g-3 mt-1">
            <div class="col-md-6 col-xl-3"><div class="stat-card p-3 h-100"><small class="text-secondary d-block mb-2">Productos registrados</small><div class="fs-3 fw-bold">{{ $totalProductos }}</div></div></div>
            <div class="col-md-6 col-xl-3"><div class="stat-card p-3 h-100"><small class="text-secondary d-block mb-2">Stock total</small><div class="fs-3 fw-bold">{{ $stockTotal }}</div></div></div>
            <div class="col-md-6 col-xl-3"><div class="stat-card p-3 h-100"><small class="text-secondary d-block mb-2">Categorías</small><div class="fs-3 fw-bold">{{ $categorias }}</div></div></div>
            <div class="col-md-6 col-xl-3"><div class="stat-card p-3 h-100"><small class="text-secondary d-block mb-2">Valor inventario</small><div class="fs-5 fw-bold">$ {{ number_format($valorInventario, 0, ',', '.') }}</div></div></div>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4">
            <div class="fw-semibold mb-2">Revisa los datos del formulario:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4 align-items-start">
        <div class="col-xl-4">
            <div class="content-card p-4 sticky-xl-top" style="top: 110px;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h4 class="fw-bold mb-1">Registrar producto</h4>
                        <p class="text-secondary mb-0">Agrega un nuevo producto al inventario.</p>
                    </div>
                    <span class="soft-badge">Formulario</span>
                </div>

                <form action="{{ route('productos.store') }}" method="POST" class="row g-3">
                    @csrf
                    @include('productos.partials.form', ['producto' => null, 'modo' => 'crear'])
                </form>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="content-card p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                    <div>
                        <h4 class="fw-bold mb-1">Listado de productos</h4>
                        <p class="text-secondary mb-0">Consulta y administra todos los registros desde la misma pantalla.</p>
                    </div>
                    <span class="soft-badge">{{ $totalProductos }} elementos</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Categoría</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($productos as $producto)
                                <tr>
                                    <td><span class="fw-semibold">#{{ $producto->id }}</span></td>
                                    <td>{{ $producto->codigo }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $producto->nombre }}</div>
                                        <small class="text-secondary">Registrado en inventario</small>
                                    </td>
                                    <td>$ {{ number_format($producto->precio, 0, ',', '.') }}</td>
                                    <td>{{ $producto->cantidad }}</td>
                                    <td><span class="badge text-bg-light border">{{ $producto->categoria }}</span></td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                                            <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-sm btn-soft">Editar</a>
                                            <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este producto?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-secondary">Aún no hay productos registrados. Usa el formulario de la izquierda para crear el primero.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
