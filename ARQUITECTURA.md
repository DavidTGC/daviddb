# 🗺️ Mapa de Arquitectura - Segunda Entrega

## Diagrama General del Sistema

```
┌─────────────────────────────────────────────────────────────────┐
│                      CRM DAVID - v2.0.0                          │
│                   Segunda Entrega Completada                     │
└─────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────┐
│                         FRONTEND (Blade)                          │
├──────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌────────────────┐  ┌────────────────┐  ┌──────────────────┐   │
│  │  Dashboard     │  │   Clientes     │  │   Productos      │   │
│  │   (Home)       │  │ • Lista (DT)   │  │ • Lista (DT)     │   │
│  ├────────────────┤  │ • Crear        │  │ • Crear          │   │
│  │ • Navegación   │  │ • Editar       │  │ • Editar         │   │
│  │ • Tarjetas     │  │ • Eliminar ⚠️  │  │ • Eliminar ⚠️    │   │
│  │   rápidas      │  │   (Admin solo) │  │   (Admin solo)   │   │
│  └────────────────┘  └────────────────┘  └──────────────────┘   │
│                                                                   │
│  Características:                                                │
│  ✅ DataTables en Cliente e Producto                            │
│  ✅ Búsqueda en tiempo real                                     │
│  ✅ Paginación (10 registros/página)                            │
│  ✅ Control de permisos con @can                                │
│  ✅ Subida de imágenes                                          │
│  ✅ Subida de PDFs (Producto)                                   │
│  ✅ Miniaturas en listados                                      │
│                                                                   │
└──────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────┐
│                     BACKEND (Laravel 12)                          │
├──────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Controllers          Models            Policies                │
│  ├─ ClienteController ├─ User          ├─ ClientePolicy       │
│  ├─ ProductoController ├─ Cliente      ├─ ProductoPolicy      │
│  └─ ... ├─ Producto                                            │
│        └─ ...                                                  │
│                                                                   │
│  Middleware & Guards:                                           │
│  ├─ auth (protege todas las rutas)                             │
│  └─ guest (para login/register)                                │
│                                                                   │
│  Validación:                                                    │
│  ├─ Servidor: FormRequest validation                           │
│  └─ Cliente: HTML5 + JavaScript                                │
│                                                                   │
└──────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────┐
│              SEGURIDAD (Spatie Permission)                        │
├──────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Roles:              Permisos por Entidad:                       │
│  ├─ Admin (👑)      ├─ crear_[entidades]                        │
│  │  └─ Todo         ├─ editar_[entidades]                       │
│  │                  ├─ ver_[entidades]                          │
│  └─ Usuario (📝)    └─ eliminar_[entidades]                     │
│     └─ Sin eliminar                                             │
│                      Entidades:                                  │
│  Usuarios:           ├─ clientes                                │
│  ├─ admin@example.com ├─ productos                             │
│  └─ test@example.com ├─ proveedores                            │
│                      ├─ empleados                               │
│                      └─ categorias                              │
│                                                                   │
└──────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────┐
│                   ALMACENAMIENTO DE ARCHIVOS                      │
├──────────────────────────────────────────────────────────────────┤
│                                                                   │
│  public/uploads/                                                │
│  ├─ clientes/          ← Fotos de clientes                     │
│  │  ├─ 1706534567_juan.jpg                                    │
│  │  └─ 1706534568_maria.png                                   │
│  ├─ productos/         ← Imágenes de productos                │
│  │  ├─ 1706534569_laptop.jpg                                  │
│  │  └─ 1706534570_mouse.png                                   │
│  └─ documentos/        ← PDFs de especificaciones              │
│     ├─ 1706534571_laptop-specs.pdf                            │
│     └─ 1706534572_mouse-manual.pdf                            │
│                                                                   │
│  Características:                                                │
│  ✅ Validación MIME type                                       │
│  ✅ Límite de tamaño (2MB imágenes, 10MB PDFs)                │
│  ✅ Nombres único (timestamp + nombre original)               │
│  ✅ Eliminar anterior al actualizar                          │
│  ✅ Eliminar al borrar registro                              │
│                                                                   │
└──────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────┐
│                        BASE DE DATOS (MySQL)                      │
├──────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Tablas Spatie Permission:                                      │
│  ├─ permissions (20 registros)                                 │
│  ├─ roles (2 registros)                                        │
│  ├─ role_has_permissions (relación)                            │
│  ├─ model_has_roles (usuarios con roles)                       │
│  └─ model_has_permissions (usuarios con permisos)              │
│                                                                   │
│  Tablas de Negocio:                                             │
│  ├─ users                                                      │
│  ├─ clientes + imagen (VARCHAR)                               │
│  ├─ productos + imagen + documento (VARCHAR)                   │
│  ├─ proveedores                                               │
│  ├─ empleados                                                  │
│  └─ categorias                                                │
│                                                                   │
└──────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────┐
│                   DEPENDENCIAS INSTALADAS                         │
├──────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Composer (PHP):                                                │
│  └─ spatie/laravel-permission ^6.24 (Roles y Permisos)         │
│                                                                   │
│  NPM (JavaScript):                                              │
│  ├─ datatables.net ^1.13.6                                     │
│  └─ datatables.net-bs5 ^1.13.6 (DataTables con Bootstrap)     │
│                                                                   │
│  Incluidos con Laravel:                                         │
│  ├─ Bootstrap 5.3                                              │
│  ├─ jQuery (para DataTables)                                   │
│  ├─ Tailwind CSS (opcional)                                    │
│  └─ Vite (build tool)                                          │
│                                                                   │
└──────────────────────────────────────────────────────────────────┘
```

## Flujo de Datos - Ejemplo: Crear Cliente

```
Usuario (Navegador)
  │
  └─> Clic en \"Nuevo Cliente\"
      │
      └─> GET /clientes/create
          ├─> ClienteController@create
          ├─> Middleware 'auth' valida
          ├─> Gate verifica permiso 'crear_clientes'
          └─> Retorna vista clientes.create
              │
              └─> Formulario HTML con campo de imagen
                  │
                  └─> Usuario completa datos y elige imagen JPG
                      │
                      └─> POST /clientes
                          │
                          ├─> ClienteController@store
                          ├─> Validación: nombre requerido, imagen <= 2MB
                          ├─> Si válido:
                          │   ├─> Guarda imagen en public/uploads/clientes/
                          │   ├─> Crea registro en DB (tabla clientes)
                          │   ├─> Flash message: \"Cliente creado\"
                          │   └─> Redirige a clientes.index
                          │
                          └─> GET /clientes
                              │
                              ├─> ClienteController@index
                              ├─> Obtiene clientes con paginate(10)
                              ├─> Retorna vista clientes.index
                              │
                              └─> Vista Blade
                                  ├─> Valida permiso @can('editar_clientes')
                                  ├─> Valida permiso @can('eliminar_clientes')
                                  ├─> Inicializa DataTables
                                  ├─> Muestra imagen en miniatura
                                  ├─> Muestra números de paginación
                                  └─> Usuario ve el cliente nuevo con su foto ✅
```

## Flujo de Autorización

```
Usuario Admin                        Usuario Normal
(admin@example.com)                  (test@example.com)
  │                                    │
  ├─> Login ✅                         ├─> Login ✅
  │                                    │
  ├─> GET /clientes                    ├─> GET /clientes
  │   └─> Gate 'ver_clientes' ✅       │   └─> Gate 'ver_clientes' ✅
  │                                    │
  ├─> CREATE                           ├─> CREATE
  │   └─> Gate 'crear_clientes' ✅     │   └─> Gate 'crear_clientes' ✅
  │                                    │
  ├─> EDIT                             ├─> EDIT
  │   └─> Gate 'editar_clientes' ✅    │   └─> Gate 'editar_clientes' ✅
  │                                    │
  ├─> DELETE                           ├─> DELETE
  │   └─> Gate 'eliminar_clientes' ✅  │   └─> Gate 'eliminar_clientes' ❌
  │                                    │       (No tiene permiso)
  └─> Ve botón rojo [Eliminar]         └─> Botón rojo ocultado con @can
      Puede borrar registros                No puede borrar nada
```

## Stack Tecnológico Visual

```
┌─────────────────────────┐
│   CLIENT BROWSER        │
│  ┌──────────────────┐   │
│  │   Bootstrap 5    │   │
│  │   Blade Views    │   │
│  │   jQuery 3.6     │   │
│  │   DataTables     │   │
│  ├──────────────────┤   │
│  │  CSS + JS        │   │
│  │  Vite (Builder)  │   │
│  └──────────────────┘   │
└──────────────┬──────────┘
               │ HTTP/HTTPS
┌──────────────▼──────────┐
│   LARAVEL 12 SERVER     │
│  ┌──────────────────┐   │
│  │  Routes (web.php)    │
│  │  Middleware          │
│  │  - auth              │
│  │  - csrf              │
│  │  - cors (futuro)     │
│  ├──────────────────┤   │
│  │  Controllers         │
│  │  - ClienteCtrl       │
│  │  - ProductoCtrl      │
│  │  - ... (3 más)       │
│  ├──────────────────┤   │
│  │  Services/Models     │
│  │  - User + HasRoles   │
│  │  - Cliente           │
│  │  - Producto          │
│  │  - ... (3 más)       │
│  ├──────────────────┤   │
│  │  Spatie Permission   │
│  │  - Gates             │
│  │  - Policies          │
│  │  - Roles/Perms       │
│  ├──────────────────┤   │
│  │  File Storage        │
│  │  - public/uploads    │
│  │    - clientes/       │
│  │    - productos/      │
│  │    - documentos/     │
│  └──────────────────┘   │
└──────────────┬──────────┘
               │ SQL
┌──────────────▼──────────┐
│      MYSQL 8.0+          │
│  ┌──────────────────┐   │
│  │  22 Tablas       │   │
│  │  - users         │   │
│  │  - clientes      │   │
│  │  - productos     │   │
│  │  - ... (19 más)  │   │
│  │  - permissions   │   │
│  │  - roles         │   │
│  │  - role_has_*    │   │
│  └──────────────────┘   │
└──────────────────────────┘
```

## Diagrama de Base de Datos (Principales)

```
users                          roles
┌──────────────────┐          ┌──────────────────┐
│ id (PK)          │          │ id (PK)          │
│ name             │        ┌─│ name             │
│ email (UNIQUE)   │        │ │ guard_name       │
│ password (hash)  │      ┌─┘ │ created_at       │
│ created_at       │      │   └──────────────────┘
└────────┬─────────┘      │
         │                │  role_has_permissions
    ┌────▼────────┐      │  ┌──────────────────┐
    │    M to M   │      └─┼─│ role_id (FK)     │
    │             │      ┌─┤ │ permission_id(FK)│
    │    roles    │      │ │ └──────────────────┘
    │             │      │ │
    └─────────────┘      │ │ permissions
                         │ │ ┌──────────────────┐
clientes                 │ │ │ id (PK)          │
┌──────────────────┐     │ └─┤ name             │
│ id (PK)          │     │   │ guard_name       │
│ nombre           │     │   │ created_at       │
│ email (UNIQUE)   │     │   └──────────────────┘
│ telefono         │     │
│ direccion        │     │
│ imagen (VARCHAR) │ ────┘
│ created_at       │
└──────────────────┘

productos
┌──────────────────┐
│ id (PK)          │
│ nombre           │
│ precio (DECIMAL) │
│ stock (INTEGER)  │
│ imagen (VARCHAR) │
│ documento (VARCHAR)
│ created_at       │
└──────────────────┘
```

## Estado de Implementación por Módulo

```
CLIENTES
✅ Listar    ─── DataTables activo, pagina 10
✅ Crear     ─── Formulario con imagen
✅ Editar    ─── Con vista previa imagen actual
✅ Eliminar  ─── Solo Admin puede (verificado)

PRODUCTOS
✅ Listar    ─── DataTables activo, con PDF
✅ Crear     ─── Imagen + PDF
✅ Editar    ─── Previsualizaciones actuales
✅ Eliminar  ─── Solo Admin puede (verificado)

PROVEEDORES
⏳ Listar    ─── Sin datatable aún (v3)
⏳ Crear
⏳ Editar
⏳ Eliminar

EMPLEADOS
⏳ Listar
⏳ Crear
⏳ Editar
⏳ Eliminar

CATEGORIAS
⏳ Listar
⏳ Crear
⏳ Editar
⏳ Eliminar

SEGURIDAD
✅ Autenticación    ─── Login/logout
✅ Roles            ─── Admin, Usuario
✅ Permisos         ─── 20 permisos creados
✅ Gates            ─── En controladores y vistas
✅ Validación       ─── Cliente y servidor
```

---

**Este diagrama muestra la arquitectura completa de la Segunda Entrega**

Para detalles, consulta [SEGUNDA_ENTREGA.md](SEGUNDA_ENTREGA.md)
