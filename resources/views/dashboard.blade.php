<x-app-layout>
    <x-slot name="header">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="brand-pill px-3 py-2 rounded-pill fw-semibold">Sistema de inventario · Laravel</span>
                <h1 class="display-6 section-title mt-3 mb-2">Bienvenido al panel de Unicomputo</h1>
                <p class="text-secondary mb-0">Administra tus productos, consulta existencias y mantén tu inventario organizado desde una interfaz clara, moderna y lista para entregar.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('productos.index') }}" class="btn btn-primary btn-lg px-4">Ir al módulo de productos</a>
            </div>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="content-card p-4 h-100">
                <div class="icon-dot mb-3">1</div>
                <h5 class="fw-bold">CRUD completo</h5>
                <p class="text-secondary mb-0">Crea, consulta, edita y elimina productos con formularios claros y validación de datos.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card p-4 h-100">
                <div class="icon-dot mb-3">2</div>
                <h5 class="fw-bold">Acceso protegido</h5>
                <p class="text-secondary mb-0">Solo usuarios autenticados pueden administrar el inventario, tal como lo pide la evaluación.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card p-4 h-100">
                <div class="icon-dot mb-3">3</div>
                <h5 class="fw-bold">API en JSON</h5>
                <p class="text-secondary mb-0">La ruta <code>/api/productos</code> devuelve todos los productos en formato JSON para cumplir el requisito del examen.</p>
            </div>
        </div>
    </div>
</x-app-layout>
