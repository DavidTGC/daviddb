@extends('layout')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-5">
        <h1 class="h2 mb-0 text-gray-800 fw-bold">Panel de Control</h1>
        <span class="d-none d-sm-inline-block text-muted">Bienvenido al DB David</span>
    </div>

    <div class="dashboard-grid">
        
        <!-- Tarjeta Extra Grande: Clientes -->
        <div class="dashboard-card dashboard-card-xl">
            <div class="card card-feature border-0 shadow-lg h-100 hover-card">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-gradient-primary mb-3">Gestión Comercial</span>
                        <h3 class="card-title fw-bold mb-3">Clientes</h3>
                        <p class="card-text text-muted">Administra tu cartera de clientes y contactos con facilidad. Seguimiento de transacciones y comunicación efectiva.</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <a href="{{ route('clientes.index') }}" class="btn btn-gradient-primary btn-lg">
                            <i class="bi bi-arrow-right me-2"></i>Acceder
                        </a>
                        <i class="bi bi-people-fill" style="font-size: 4rem; opacity: 0.1;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta Grande: Productos -->
        <div class="dashboard-card dashboard-card-lg">
            <div class="card card-feature border-0 shadow-lg h-100 hover-card">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-gradient-success mb-3">Inventario</span>
                        <h4 class="card-title fw-bold mb-3">Productos</h4>
                        <p class="card-text text-muted">Control de stock y disponibilidad del catálogo.</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <a href="{{ route('productos.index') }}" class="btn btn-gradient-success btn-sm">
                            <i class="bi bi-arrow-right me-2"></i>Ver Catálogo
                        </a>
                        <i class="bi bi-box-seam" style="font-size: 3rem; opacity: 0.1;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta Grande: Proveedores -->
        <div class="dashboard-card dashboard-card-lg">
            <div class="card card-feature border-0 shadow-lg h-100 hover-card">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-gradient-info mb-3">Logística</span>
                        <h4 class="card-title fw-bold mb-3">Proveedores</h4>
                        <p class="card-text text-muted">Gestión de empresas suministradoras.</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <a href="{{ route('proveedores.index') }}" class="btn btn-outline-info btn-sm">
                            <i class="bi bi-arrow-right me-1"></i>Ver
                        </a>
                        <i class="bi bi-truck" style="font-size: 3rem; opacity: 0.1;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta Mediana: Empleados -->
        <div class="dashboard-card dashboard-card-md">
            <div class="card card-feature border-0 shadow-lg h-100 hover-card">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-gradient-warning mb-2">RRHH</span>
                        <h5 class="card-title fw-bold mb-2">Empleados</h5>
                        <p class="card-text small text-muted">Gestionar personal.</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('empleados.index') }}" class="btn btn-outline-warning btn-sm">
                            <i class="bi bi-arrow-right me-1"></i>Ver
                        </a>
                        <i class="bi bi-person-badge" style="font-size: 2rem; opacity: 0.1;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta Mediana: Categorías -->
        <div class="dashboard-card dashboard-card-md">
            <div class="card card-feature border-0 shadow-lg h-100 hover-card">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-gradient-secondary mb-2">Config</span>
                        <h5 class="card-title fw-bold mb-2">Categorías</h5>
                        <p class="card-text small text-muted">Organizar productos.</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-right me-1"></i>Ver
                        </a>
                        <i class="bi bi-tags-fill" style="font-size: 2rem; opacity: 0.1;"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection