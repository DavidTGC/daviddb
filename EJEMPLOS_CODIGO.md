# 📚 Ejemplos de Código - Cómo Extender a Otras Entidades

Este archivo muestra cómo aplicar las mismas mejoras (paginación, DataTables, permisos, imágenes) a otras entidades como Proveedor, Empleado y Categoría.

## Template para Controller

Usa este template como base para actualizar `ProveedorController.php`, `EmpleadoController.php`, etc.

```php
<?php

namespace App\Http\Controllers;

use App\Models\Proveedor; // Cambiar según entidad
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Verificar permiso
        $this->authorize('ver_proveedores');
        
        // Paginar 10 registros por página
        $proveedores = Proveedor::paginate(10);
        
        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        $this->authorize('crear_proveedores');
        return view('proveedores.create');
    }

    public function store(Request $request)
    {
        $this->authorize('crear_proveedores');
        
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'nullable|email',
            'telefono' => 'nullable|string',
            'ciudad' => 'nullable|string',
            // Agregar validación de imagen si aplica
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Manejo de imagen
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $imagen->move(public_path('uploads/proveedores'), $nombreImagen);
            $data['imagen'] = 'uploads/proveedores/' . $nombreImagen;
        }

        Proveedor::create($data);
        return redirect()->route('proveedores.index')
                        ->with('éxito', 'Proveedor creado exitosamente');
    }

    public function edit($id)
    {
        $this->authorize('editar_proveedores');
        $proveedor = Proveedor::findOrFail($id);
        return view('proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, $id)
    {
        $this->authorize('editar_proveedores');
        
        $proveedor = Proveedor::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'nullable|email',
            'telefono' => 'nullable|string',
            'ciudad' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Manejo de imagen
        if ($request->hasFile('imagen')) {
            if ($proveedor->imagen && file_exists(public_path($proveedor->imagen))) {
                unlink(public_path($proveedor->imagen));
            }
            
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $imagen->move(public_path('uploads/proveedores'), $nombreImagen);
            $data['imagen'] = 'uploads/proveedores/' . $nombreImagen;
        }

        $proveedor->update($data);
        return redirect()->route('proveedores.index')
                        ->with('éxito', 'Proveedor actualizado exitosamente');
    }

    public function destroy($id)
    {
        $this->authorize('eliminar_proveedores');
        
        $proveedor = Proveedor::findOrFail($id);
        
        // Eliminar imagen si existe
        if ($proveedor->imagen && file_exists(public_path($proveedor->imagen))) {
            unlink(public_path($proveedor->imagen));
        }
        
        $proveedor->delete();
        return redirect()->route('proveedores.index')
                        ->with('éxito', 'Proveedor eliminado exitosamente');
    }
}
```

## Template para Vista Index con DataTables

```blade
@extends('layout')
@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
        <h5 class="m-0 font-weight-bold text-primary">Proveedores</h5>
        @can('crear_proveedores')
        <a href="{{ route('proveedores.create') }}" class="btn btn-primary btn-sm btn-icon-split shadow-sm">
            <span class="icon text-white-50"><i class="bi bi-plus-lg"></i></span>
            <span class="text">Nuevo</span>
        </a>
        @endcan
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle table-striped" id="proveedoresTable">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Ciudad</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($proveedores as $p)
                <tr>
                    <td>
                        @if($p->imagen)
                            <img src="{{ asset($p->imagen) }}" alt="{{ $p->nombre }}" 
                                 height="40" width="40" class="rounded">
                        @else
                            <i class="bi bi-image-fill text-muted"></i>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $p->nombre }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->telefono }}</td>
                    <td>{{ $p->ciudad }}</td>
                    <td class="text-center">
                        @can('editar_proveedores')
                        <a href="{{ route('proveedores.edit', $p->id) }}" 
                           class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        @endcan
                        
                        @can('eliminar_proveedores')
                        <form action="{{ route('proveedores.destroy', $p->id) }}" 
                              method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" 
                                    onclick="return confirm('¿Borrar?')">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="mt-3">
            {{ $proveedores->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#proveedoresTable').DataTable({
            language: {
                "sSearch": "Buscar:",
                "sInfo": "Mostrando _START_ a _END_ de _TOTAL_ proveedores",
                "sInfoEmpty": "No hay proveedores",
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
@endpush

@endsection
```

## Template para Vista Create/Edit

```blade
@extends('layout')
@section('content')
<div class="card shadow-sm col-md-8 mx-auto">
    <div class="card-header bg-white py-3">
        <h5 class="m-0 font-weight-bold text-primary">
            {{ isset($proveedor) ? 'Editar Proveedor' : 'Nuevo Proveedor' }}
        </h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ isset($proveedor) ? route('proveedores.update', $proveedor->id) : route('proveedores.store') }}" 
              method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($proveedor))
                @method('PUT')
            @endif
            
            <div class="form-floating mb-3">
                <input type="text" name="nombre" 
                       value="{{ $proveedor->nombre ?? '' }}" 
                       class="form-control @error('nombre') is-invalid @enderror" 
                       id="nombre" required>
                <label for="nombre">Nombre</label>
                @error('nombre')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="email" name="email" 
                       value="{{ $proveedor->email ?? '' }}" 
                       class="form-control @error('email') is-invalid @enderror" 
                       id="email">
                <label for="email">Email</label>
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="text" name="telefono" 
                       value="{{ $proveedor->telefono ?? '' }}" 
                       class="form-control @error('telefono') is-invalid @enderror" 
                       id="telefono">
                <label for="telefono">Teléfono</label>
                @error('telefono')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="text" name="ciudad" 
                       value="{{ $proveedor->ciudad ?? '' }}" 
                       class="form-control @error('ciudad') is-invalid @enderror" 
                       id="ciudad">
                <label for="ciudad">Ciudad</label>
                @error('ciudad')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="imagen" class="form-label">Foto del Proveedor</label>
                @if(isset($proveedor) && $proveedor->imagen)
                    <div class="mb-2">
                        <img src="{{ asset($proveedor->imagen) }}" 
                             alt="{{ $proveedor->nombre }}" height="100" class="rounded">
                    </div>
                @endif
                <input type="file" name="imagen" 
                       class="form-control @error('imagen') is-invalid @enderror" 
                       id="imagen" accept="image/*">
                @error('imagen')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
                <small class="form-text text-muted">Máximo 2MB. Formatos: JPEG, PNG, JPG, GIF</small>
            </div>

            <button type="submit" class="btn btn-success w-100">
                {{ isset($proveedor) ? 'Actualizar' : 'Guardar' }}
            </button>
        </form>
    </div>
</div>
@endsection
```

## Template para Modelo

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;

    // Campos que se pueden asignar en masa
    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'ciudad',
        'imagen',
    ];

    // Relaciones (ejemplo)
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    // Accesor para obtener URL de imagen
    public function getImagenUrlAttribute()
    {
        return $this->imagen ? asset($this->imagen) : null;
    }
}
```

## Migración para Agregar Imagen

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proveedores', function (Blueprint $table) {
            $table->string('imagen')->nullable()->comment('Foto del proveedor');
        });
    }

    public function down(): void
    {
        Schema::table('proveedores', function (Blueprint $table) {
            $table->dropColumn('imagen');
        });
    }
};
```

## Pasos para Aplicar a Otras Entidades

### 1. Proveedor
```bash
# Si la tabla aún no tiene columna de imagen
php artisan make:migration add_imagen_to_proveedores_table

# Editar la migración (ver template arriba)

# Ejecutar migración
php artisan migrate

# Actualizar modelo
# - Agregar 'imagen' al fillable del modelo Proveedor

# Actualizar controlador
# - Usar el template del Controller arriba

# Actualizar vistas
# - create.blade.php
# - edit.blade.php
# - index.blade.php (con DataTables)
```

### 2. Empleado
Mismos pasos que Proveedor, reemplazando 'proveedor' con 'empleado'

### 3. Categoría
Para categorías sin imagen (si no necesitan):
- Simplemente aplicar paginación y DataTables
- El código del controller es similar sin la parte de imagen

## Ejemplo Específico para Empleado sin Imagen

```php
public function index()
{
    $this->authorize('ver_empleados');
    $empleados = Empleado::paginate(10);
    return view('empleados.index', compact('empleados'));
}
```

```blade
<!-- En index.blade.php -->
<th>Nombre</th>
<th>Email</th>
<th>Puesto</th>
<th class="text-center">Acciones</th>

<!-- En el foreach -->
@foreach($empleados as $e)
<tr>
    <td class="fw-bold">{{ $e->nombre }}</td>
    <td>{{ $e->email }}</td>
    <td>{{ $e->puesto }}</td>
    <td class="text-center">
        @can('editar_empleados')
        <a href="{{ route('empleados.edit', $e->id) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil-square"></i>
        </a>
        @endcan
        
        @can('eliminar_empleados')
        <form action="{{ route('empleados.destroy', $e->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Borrar?')">
                <i class="bi bi-trash-fill"></i>
            </button>
        </form>
        @endcan
    </td>
</tr>
@endforeach
```

## Checklist para Cada Entidad

Antes de considerar que una entidad está actualizada:

- [ ] Controller actualizado con paginación
- [ ] Controller con autorización de permisos
- [ ] Modelo actualizado con fillable
- [ ] Vista index con DataTables
- [ ] Vista create con error handling
- [ ] Vista edit con error handling
- [ ] Carpeta de uploads creada (si aplica)
- [ ] Migraciones ejecutadas
- [ ] Probado crear, editar, eliminar
- [ ] Probado filtro con DataTables
- [ ] Probado paginación

## Troubleshooting

### Error: SQLSTATE[HY000]: General error
**Causa:** Tabla no existe o migraciones no ejecutadas
**Solución:**
```bash
php artisan migrate
php artisan cache:clear
```

### Error: "Unauthorized"
**Causa:** Usuario no tiene permiso
**Solución:**
```bash
php artisan tinker
>>> $user = User::find(1)
>>> $user->assignRole('Admin')
```

### DataTables funciona pero búsqueda no
**Causa:** JavaScript no se cargó correctamente
**Solución:**
1. Verificar que DataTables CDN está en la vista
2. Ejecutar `npm run build`
3. Limpiar caché del navegador
