<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <div>
                <span class="brand-pill px-3 py-2 rounded-pill fw-semibold">Crear producto</span>
                <h1 class="section-title mt-3 mb-2">Nuevo registro de inventario</h1>
                <p class="text-secondary mb-0">Completa la información del producto y guárdalo en el sistema.</p>
            </div>
            <a href="{{ route('productos.index') }}" class="btn btn-soft">Volver al listado</a>
        </div>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="content-card p-4 p-lg-5">
                @if ($errors->any())
                    <div class="alert alert-danger rounded-4 border-0">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('productos.store') }}" method="POST" class="row g-3">
                    @csrf
                    @include('productos.partials.form', ['producto' => null, 'modo' => 'crear'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
