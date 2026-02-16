@extends('layout')
@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
        <h5 class="m-0 font-weight-bold text-primary">Productos</h5>
        @can('crear_productos')
        <a href="{{ route('productos.create') }}" class="btn btn-primary btn-sm btn-icon-split shadow-sm"><span class="icon text-white-50"><i class="bi bi-plus-lg"></i></span><span class="text">Nuevo</span></a>
        @endcan
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle table-striped" id="productosTable">
            <thead><tr><th>Imagen</th><th>Producto</th><th>Precio</th><th>Stock</th><th>Documento</th><th class="text-center">Acciones</th></tr></thead>
            <tbody>
                @foreach($productos as $p)
                <tr>
                    <td>
                        @if($p->imagen)
                            <img src="{{ asset($p->imagen) }}" alt="{{ $p->nombre }}" height="40" width="40" class="rounded">
                        @else
                            <i class="bi bi-image-fill text-muted"></i>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $p->nombre }}</td>
                    <td class="text-success fw-bold">${{ number_format($p->precio, 2) }}</td>
                    <td><span class="badge {{ $p->stock < 10 ? 'bg-danger' : 'bg-success' }}">{{ $p->stock }}</span></td>
                    <td>
                        @if($p->documento)
                            <a href="{{ asset($p->documento) }}" target="_blank" class="btn btn-info btn-sm"><i class="bi bi-file-pdf"></i> Ver PDF</a>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @can('editar_productos')
                        <a href="{{ route('productos.edit', $p->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                        @endcan
                        @can('eliminar_productos')
                        <form action="{{ route('productos.destroy', $p->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" onclick="return confirm('¿Borrar?')"><i class="bi bi-trash-fill"></i></button></form>
                        @endcan
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
            {{ $productos->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#productosTable').DataTable({
            language: {
                "sSearch": "Buscar:",
                "sInfo": "Mostrando _START_ a _END_ de _TOTAL_ productos",
                "sInfoEmpty": "No hay productos",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Último",
                    "sNext": "Siguiente",
                    "sPrevious": "Anterior"
                }
            },
            columnDefs: [{
                orderable: false,
                targets: -1
            }],
            paging: false,
            info: false
        });
    });
</script>
@endsection