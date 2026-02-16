@extends('layout')
@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white py-3"><h5 class="m-0 font-weight-bold text-primary">Editar Producto</h5></div>
    <div class="card-body p-4">
        <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-floating mb-3"><input type="text" name="nombre" value="{{ $producto->nombre }}" class="form-control @error('nombre') is-invalid @enderror" id="n" required><label for="n">Nombre</label>@error('nombre')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="row">
                <div class="col-md-6"><div class="form-floating mb-3"><input type="number" step="0.01" name="precio" value="{{ $producto->precio }}" class="form-control @error('precio') is-invalid @enderror" id="p" required><label for="p">Precio</label>@error('precio')<span class="invalid-feedback">{{ $message }}</span>@enderror</div></div>
                <div class="col-md-6"><div class="form-floating mb-3"><input type="number" name="stock" value="{{ $producto->stock }}" class="form-control @error('stock') is-invalid @enderror" id="s" required><label for="s">Stock</label>@error('stock')<span class="invalid-feedback">{{ $message }}</span>@enderror</div></div>
            </div>
            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen del Producto</label>
                @if($producto->imagen)
                    <div class="mb-2">
                        <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" height="100" class="rounded">
                    </div>
                @endif
                <input type="file" name="imagen" class="form-control @error('imagen') is-invalid @enderror" id="imagen" accept="image/*">
                @error('imagen')<span class="invalid-feedback">{{ $message }}</span>@enderror
                <small class="form-text text-muted">Máximo 2MB. Formatos: JPEG, PNG, JPG, GIF</small>
            </div>
            <div class="mb-3">
                <label for="documento" class="form-label">Documento del Producto (PDF)</label>
                @if($producto->documento)
                    <div class="mb-2">
                        <a href="{{ asset($producto->documento) }}" target="_blank" class="btn btn-info btn-sm"><i class="bi bi-file-pdf"></i> Ver PDF actual</a>
                    </div>
                @endif
                <input type="file" name="documento" class="form-control @error('documento') is-invalid @enderror" id="documento" accept=".pdf">
                @error('documento')<span class="invalid-feedback">{{ $message }}</span>@enderror
                <small class="form-text text-muted">Máximo 10MB. Formato: PDF</small>
            </div>
            <button type="submit" class="btn btn-warning w-100">Actualizar</button>
        </form>
    </div>
</div>
@endsection