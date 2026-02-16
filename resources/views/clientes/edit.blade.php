@extends('layout')
@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white py-3"><h5 class="m-0 font-weight-bold text-primary">Editar Cliente</h5></div>
    <div class="card-body p-4">
        <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-floating mb-3"><input type="text" name="nombre" value="{{ $cliente->nombre }}" class="form-control @error('nombre') is-invalid @enderror" id="n" required><label for="n">Nombre</label>@error('nombre')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="form-floating mb-3"><input type="email" name="email" value="{{ $cliente->email }}" class="form-control @error('email') is-invalid @enderror" id="e"><label for="e">Email</label>@error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="form-floating mb-3"><input type="text" name="telefono" value="{{ $cliente->telefono }}" class="form-control @error('telefono') is-invalid @enderror" id="t"><label for="t">Teléfono</label>@error('telefono')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="form-floating mb-3"><input type="text" name="direccion" value="{{ $cliente->direccion }}" class="form-control @error('direccion') is-invalid @enderror" id="d"><label for="d">Dirección</label>@error('direccion')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="mb-3">
                <label for="imagen" class="form-label">Foto del Cliente</label>
                @if($cliente->imagen)
                    <div class="mb-2">
                        <img src="{{ asset($cliente->imagen) }}" alt="{{ $cliente->nombre }}" height="100" class="rounded">
                    </div>
                @endif
                <input type="file" name="imagen" class="form-control @error('imagen') is-invalid @enderror" id="imagen" accept="image/*">
                @error('imagen')<span class="invalid-feedback">{{ $message }}</span>@enderror
                <small class="form-text text-muted">Máximo 2MB. Formatos: JPEG, PNG, JPG, GIF</small>
            </div>
            <button type="submit" class="btn btn-warning w-100">Actualizar</button>
        </form>
    </div>
</div>
@endsection