# Segunda Entrega - CRM Laravel

## 📋 Descripción General

Este documento describe las nuevas funcionalidades implementadas en la segunda entrega del CRM en Laravel, que amplía significativamente la funcionalidad del sistema.

## 🎯 Funcionalidades Implementadas

### 1. **Sistema de Roles y Permisos (Spatie Permission)**

Se ha implementado un sistema robusto de roles y permisos usando el paquete `spatie/laravel-permission`.

#### Roles Disponibles:
- **Admin**: Acceso completo a todas las funcionalidades
- **Usuario**: Acceso limitado (crear, editar, ver pero sin eliminar)

#### Permisos por Entidad:
Cada entidad (cliente, producto, proveedor, empleado, categoría) tiene 4 permisos:
- `crear_[entidades]`: Crear nuevos registros
- `editar_[entidades]`: Editar registros existentes
- `ver_[entidades]`: Ver listado de registros
- `eliminar_[entidades]`: Eliminar registros

#### Cómo Usar en Vistas:
```blade
@can('crear_clientes')
    <!-- Mostrar botón de crear -->
    <a href="{{ route('clientes.create') }}" class="btn btn-primary">Nuevo</a>
@endcan

@can('eliminar_clientes')
    <!-- Mostrar botón de eliminar -->
    <button class="btn btn-danger">Eliminar</button>
@endcan
```

#### Cómo Usar en Controladores:
```php
public function destroy($id)
{
    $this->authorize('eliminar_clientes');
    // Código para eliminar
}
```

### 2. **Paginación**

Se ha configurado paginación en todos los índices con **10 registros por página**.

```php
// En el controlador
public function index()
{
    $clientes = Cliente::paginate(10);
    return view('clientes.index', compact('clientes'));
}

// En la vista (Blade)
{{ $clientes->links('pagination::bootstrap-5') }}
```

### 3. **DataTables**

Se ha integrado **DataTables** en los índices para proporcionar funcionalidades avanzadas:
- Búsqueda en tiempo real
- Ordenamiento de columnas
- Interfaz mejorada
- Localización al español

**Packages Instalados:**
- `datatables.net`
- `datatables.net-bs5`

### 4. **Subida de Imágenes**

#### Cliente:
- Campo `imagen` para foto del cliente
- Ubicación: `public/uploads/clientes/`
- Tamaño máximo: 2MB
- Formatos: JPEG, PNG, JPG, GIF

#### Producto:
- Campo `imagen` para imagen del producto
- Ubicación: `public/uploads/productos/`
- Tamaño máximo: 2MB
- Formatos: JPEG, PNG, JPG, GIF

#### Implementación en Controlador:
```php
if ($request->hasFile('imagen')) {
    $imagen = $request->file('imagen');
    $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
    $imagen->move(public_path('uploads/clientes'), $nombreImagen);
    $data['imagen'] = 'uploads/clientes/' . $nombreImagen;
}
```

### 5. **Gestión de Archivos PDF**

#### Producto:
- Campo `documento` para PDF del producto
- Ubicación: `public/uploads/documentos/`
- Tamaño máximo: 10MB
- Formato: PDF

#### Cargar Documento:
```php
if ($request->hasFile('documento')) {
    $documento = $request->file('documento');
    $nombreDoc = time() . '_' . $documento->getClientOriginalName();
    $documento->move(public_path('uploads/documentos'), $nombreDoc);
    $data['documento'] = 'uploads/documentos/' . $nombreDoc;
}
```

#### Ver Documento en Vista:
```blade
@if($producto->documento)
    <a href="{{ asset($producto->documento) }}" target="_blank" class="btn btn-info btn-sm">
        <i class="bi bi-file-pdf"></i> Ver PDF
    </a>
@endif
```

## 🚀 Instalación y Configuración

### Pasos de Instalación:

1. **Ejecutar Migraciones**
```bash
php artisan migrate
```

2. **Ejecutar Seeders (Crear rol y permisos iniciales)**
```bash
php artisan db:seed
```

Esto creará:
- 2 usuarios (Admin y Usuario)
- 2 roles (Admin y Usuario)
- 20 permisos (4 por cada entidad)

3. **Crear Carpetas de Subida**
Las carpetas se crean automáticamente, pero si necesita crearlas manualmente:
```bash
mkdir -p public/uploads/clientes
mkdir -p public/uploads/productos
mkdir -p public/uploads/documentos
```

4. **Instalar dependencias NPM**
```bash
npm install
npm run build
```

## 📁 Estructura de Archivos Creados

### Migraciones:
- `2026_02_12_155240_create_permission_tables.php` - Tablas de permisos
- `2026_02_12_155340_add_image_to_clientes_table.php` - Imagen para clientes
- `2026_02_12_155350_add_image_and_file_to_productos_table.php` - Imagen y documento para productos

### Seeders:
- `RolesAndPermissionsSeeder.php` - Crea roles y permisos
- `DatabaseSeeder.php` - Actualizado para incluir roles

### Modelos:
- `User.php` - Agregado trait `HasRoles`
- `Cliente.php` - Agregado campo `imagen` al fillable
- `Producto.php` - Agregados campos `imagen` y `documento` al fillable

### Controladores:
- `ClienteController.php` - Actualizado con paginación, permisos e imagen
- `ProductoController.php` - Actualizado con paginación, permisos, imagen y documento

### Vistas:
- `clientes/index.blade.php` - DataTables, paginación, permisos, imagen
- `clientes/create.blade.php` - Formulario con campo de imagen
- `clientes/edit.blade.php` - Formulario con imagen actual
- `productos/index.blade.php` - DataTables, paginación, permisos, imagen, PDF
- `productos/create.blade.php` - Formulario con imagen y documento
- `productos/edit.blade.php` - Formulario con imagen y documento actual

### Providers:
- `AppServiceProvider.php` - Configuración de permisos con Gates

## 👥 Información de Usuarios de Prueba

### Admin
- **Email:** admin@example.com
- **Contraseña:** password
- **Rol:** Admin
- **Permisos:** Todos (crear, editar, ver, eliminar)

### Usuario
- **Email:** test@example.com
- **Contraseña:** password
- **Rol:** Usuario
- **Permisos:** Crear, editar, ver (sin eliminar)

## 🔐 Asignación de Roles a Usuarios

Para asignar roles a usuarios, puede usar:

```php
// En artisan tinker
$user = User::find(1);
$user->assignRole('Admin');

// O crear un nuevo usuario con rol
$user = User::create([
    'name' => 'Nuevo Usuario',
    'email' => 'nuevo@example.com',
    'password' => bcrypt('password'),
]);
$user->assignRole('Usuario');
```

## 📝 Validaciones Implementadas

### Cliente:
- `nombre` - Requerido
- `email` - Opcional, debe ser email válido
- `imagen` - Opcional, debe ser imagen, máx 2MB

### Producto:
- `nombre` - Requerido
- `precio` - Requerido, debe ser numérico
- `stock` - Requerido, debe ser numérico
- `imagen` - Opcional, máx 2MB
- `documento` - Opcional, solo PDF, máx 10MB

## 🎨 Mejoras Visuales

- Implementado DataTables con búsqueda en tiempo real
- Mostrar imágenes en miniatura en listados
- Badges de colores para indicar stock bajo/adecuado
- Paginación con Bootstrap 5
- Mensajes de éxito/error en las operaciones
- Validación de formularios del lado del cliente

## 🔧 Configuración NPM

El archivo `bootstrap.js` ha sido actualizado para incluir DataTables:

```javascript
import DataTable from 'datatables.net-bs5';
window.DataTable = DataTable;
```

## 📊 Base de Datos

### Nuevas Tablas:
- `permissions` - Tabla de permisos
- `roles` - Tabla de roles
- `role_has_permissions` - Relación roles-permisos
- `model_has_roles` - Relación usuarios-roles
- `model_has_permissions` - Relación usuarios-permisos

### Columnas Agregadas:
- `clientes.imagen` - VARCHAR
- `productos.imagen` - VARCHAR
- `productos.documento` - VARCHAR

## 🧪 Pruebas Recomendadas

1. **Probar Sistema de Permisos:**
   - Ingresar como Admin y verificar acceso a todas las opciones
   - Ingresar como Usuario y verificar que no puede eliminar

2. **Probar Subida de Imágenes:**
   - Crear cliente con imagen
   - Crear producto con imagen
   - Verificar que las imágenes se muestren en los listados

3. **Probar Subida de Documentos:**
   - Crear producto con PDF
   - Verificar que el enlace de descarga funciona

4. **Probar DataTables:**
   - Buscar en los listados
   - Ordenar por columnas
   - Verificar paginación

## 📚 Recursos Adicionales

- [Spatie Permission Documentación](https://spatie.be/docs/laravel-permission/v6/introduction)
- [DataTables Documentación](https://datatables.net/)
- [Laravel File Storage](https://laravel.com/docs/10.x/filesystem)

## ✅ Checklist de Implementación

- [x] Instalar Spatie Permission
- [x] Crear tablas de roles y permisos
- [x] Crear Seeder de roles y permisos
- [x] Configurar modelo User con HasRoles
- [x] Implementar paginación en controladores
- [x] Agregar campos de imagen a modelos
- [x] Agregar campos de documento a modelos
- [x] Instalar DataTables
- [x] Crear vistas con DataTables
- [x] Implementar control de permisos en vistas
- [x] Validar subida de imágenes
- [x] Validar subida de archivos PDF
- [x] Crear documentación

## 🎓 Próximos Pasos (Tercera Entrega)

Se recomienda para futuras entregas:
1. Agregar más campos a los modelos (teléfono en productos, etc.)
2. Implementar API REST para el CRM
3. Agregar reportes y estadísticas
4. Implementar búsqueda avanzada
5. Agregar auditoría de cambios (quién modificó qué y cuándo)
6. Implementar notificaciones
7. Agregar exportación a Excel/PDF
