@extends('layout')
@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white py-3"><h5 class="m-0 font-weight-bold text-primary">Nuevo Cliente</h5></div>
    <div class="card-body p-4">
        <form action="{{ route('clientes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-floating mb-3"><input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" id="n" placeholder="N" required><label for="n">Nombre Completo</label>@error('nombre')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="form-floating mb-3"><input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="e" placeholder="E"><label for="e">Email</label>@error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="form-floating mb-3"><input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror" id="t" placeholder="T"><label for="t">Teléfono</label>@error('telefono')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="form-floating mb-3"><input type="text" name="direccion" class="form-control @error('direccion') is-invalid @enderror" id="d" placeholder="D"><label for="d">Dirección</label>@error('direccion')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="mb-3">
                <label for="imagen" class="form-label">Foto del Cliente</label>
                <input type="file" name="imagen" class="form-control @error('imagen') is-invalid @enderror" id="imagen" accept="image/*">
                @error('imagen')<span class="invalid-feedback">{{ $message }}</span>@enderror
                <small class="form-text text-muted">Máximo 2MB. Formatos: JPEG, PNG, JPG, GIF</small>
            </div>
            <button type="submit" class="btn btn-success w-100">Guardar</button>
        </form>
    </div>
</div>
@endsection