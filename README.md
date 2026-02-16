# 📊 DB David - CRM Profesional

> **Sistema de Gestión de Relaciones Comerciales** desarrollado con Laravel 12 y diseño moderno con colores pastel eléctricos

![Laravel](https://img.shields.io/badge/Laravel-12.49.0-FF2D20?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## 📝 Descripción del Proyecto

**DB David** es un CRM (Customer Relationship Management) profesional que permite administrar de forma centralizada y eficiente todos los aspectos comerciales de tu negocio:

### ✨ Funcionalidades Principales

- 👥 **Gestión de Clientes** - Administra tu cartera de clientes y contactos
- 📦 **Inventario de Productos** - Control de stock, precios y disponibilidad
- 🚚 **Gestión de Proveedores** - Base de datos de empresas suministradoras
- 👨‍💼 **Recursos Humanos** - Gestión de empleados y personal
- 📂 **Categorías** - Clasificación y organización de productos
- 🔐 **Sistema de Autenticación** - Login seguro con protección de datos

### 🚀 Nuevas Características - Segunda Entrega

- ✨ **Sistema de Roles y Permisos** - Control granular de acceso (Admin vs Usuario)
- 📄 **DataTables Interactivos** - Búsqueda en tiempo real y ordenamiento
- 📑 **Paginación** - 10 registros por página para mejor rendimiento
- 🖼️ **Subida de Imágenes** - Fotos de clientes y productos
- 📎 **Gestión de Archivos PDF** - Documentos y especificaciones de productos
- 💪 **Controles de Permiso en Vistas** - Solo usuarios autorizados ven botones de acción
- ✅ **Validación Mejorada** - Validaciones en cliente y servidor

### 🔧 Correcciones - Tercera Entrega

- 🐛 **Sistema de Permisos Completamente Funcional** - Corregidas políticas y verificaciones
- ✅ **Autenticación Robusta** - Clase Controller base correctamente configurada
- 🔐 **Protección de Rutas** - Control granular en controladores de Productos y Clientes
- 🗄️ **Base de Datos Optimizada** - Todas las tablas de permisos creadas correctamente

### 🎨 Características Técnicas

- Interfaz moderna con colores pastel eléctricos (morado y azul)
- Tipografía futurista con Google Fonts (Inter y Space Mono)
- Diseño responsive (Mobile, Tablet, Desktop)
- Grid layout dinámico y adaptativo
- DataTables con tema Bootstrap 5 personalizado
- Sistema de roles usando Spatie Permission
- Animaciones suaves y transiciones
- CRUD completo para todas las entidades

---

## 🛠️ Requisitos para Ejecutarlo

Antes de instalar DB David, asegúrate de tener los siguientes requisitos:

### Software Requerido

| Componente | Versión Mínima | Estado |
|-----------|-----------------|--------|
| **PHP** | 8.2 | ✅ Requerido |
| **Composer** | 2.0+ | ✅ Requerido |
| **MySQL/MariaDB** | 5.7+ | ✅ Requerido |
| **Node.js** | 14.0+ | ⚠️ Opcional |
| **npm** | 6.0+ | ⚠️ Opcional |
| **Git** | Cualquiera | ⚠️ Opcional |

### Verificar Instalación

```bash
# Verificar PHP
php --version

# Verificar Composer
composer --version

# Verificar MySQL (si está instalado)
mysql --version

# Verificar Node.js (opcional)
node --version
npm --version
```

### Sistema Operativo Soportado

- ✅ Windows (XAMPP recomendado)
- ✅ macOS
- ✅ Linux

---

## 📦 Pasos Básicos de Instalación

### 1️⃣ Descargar el Proyecto

**Opción A - Con Git:**
```bash
git clone https://github.com/usuario/CRM-Laravel-main.git
cd CRM-Laravel-main
```

**Opción B - Manual:**
- Descarga el archivo `.zip`
- Extrae en `C:\xampp\htdocs\CRM-Laravel-main` (Windows XAMPP)
- Abre PowerShell/Terminal en esa carpeta

### 2️⃣ Instalar Dependencias de PHP

```bash
# Instalar dependencias con Composer
composer install

# Esto descargará ~111 paquetes (Laravel, Bootstrap, etc.)
```

**Tiempo estimado:** 2-5 minutos

### 3️⃣ Configurar Variables de Entorno

```bash
# Copiar archivo de configuración
copy .env.example .env
# (En macOS/Linux: cp .env.example .env)
```

**Editar `.env` con tus datos de base de datos:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crm_david
DB_USERNAME=root
DB_PASSWORD=
```

### 4️⃣ Generar Clave de Aplicación

```bash
php artisan key:generate
```

✅ Esto genera automáticamente `APP_KEY` en tu `.env`

### 5️⃣ Crear y Popular la Base de Datos

```bash
# Ejecutar migraciones y seeders
php artisan migrate:fresh --seed
```

**Esto crea:**
- 5 tablas principales (users, clientes, productos, proveedores, empleados, categorias)
- 2 usuarios de prueba con contraseñas hash

### 6️⃣ Instalar Dependencias de Node (Opcional)

```bash
npm install
npm run dev  # Para compilar CSS/JS
```

### 7️⃣ Iniciar el Servidor

```bash
php artisan serve
```

**Accede a:** `http://localhost:8000`

---

## 🔐 Usuario y Contraseña de Prueba

La base de datos viene preconfigurada con usuarios de prueba listos para usar:

### Administrador
```
📧 Email:      admin@example.com
🔑 Contraseña: password
📋 Rol:        Administrador
```

### Usuario Estándar
```
📧 Email:      test@example.com
🔑 Contraseña: password
📋 Rol:        Usuario
```

### 🚀 Cómo Acceder

1. Abre `http://localhost:8000/login`
2. Ingresa uno de los emails arriba
3. Contraseña: `password`
4. *(Opcional)* Marca "Recuérdame"
5. Haz clic en "Iniciar Sesión"

> ⚠️ **Importante:** Cambia estas contraseñas en producción

---

## 📂 Estructura del Proyecto

```
CRM-Laravel-main/
├── 📁 app/
│   ├── Http/
│   │   └── Controllers/          # Lógica de negocio (5 controladores)
│   ├── Models/                   # Modelos Eloquent (6 modelos)
│   └── Providers/                # Proveedores de servicios
│
├── 📁 database/
│   ├── migrations/               # Migraciones (5 tablas)
│   ├── seeders/                  # Datos de prueba
│   └── factories/                # Generadores de datos
│
├── 📁 resources/
│   ├── views/                    # Vistas Blade
│   │   ├── auth/                 # Vistas de autenticación
│   │   ├── categoria/            # Vistas de categorías
│   │   ├── clientes/             # Vistas de clientes
│   │   ├── productos/            # Vistas de productos
│   │   ├── proveedores/          # Vistas de proveedores
│   │   └── empleados/            # Vistas de empleados
│   └── css/
│       └── custom.css            # Estilos personalizados
│
├── 📁 routes/
│   └── web.php                   # Rutas de la aplicación
│
├── 📁 public/
│   ├── index.php                 # Punto de entrada
│   ├── css/custom.css            # Estilos compilados
│   ├── uploads/                  # Folder de archivos subidos
│   │   ├── clientes/             # Fotos de clientes
│   │   ├── productos/            # Imágenes de productos
│   │   └── documentos/           # PDFs de productos
│   └── img/                      # Imágenes y logos
│
├── 📄 SEGUNDA_ENTREGA.md         # Documentación nueva (v2)
├── 📄 CONFIGURACION.md           # Guía de setup
├── 📄 EJEMPLOS_CODIGO.md         # Templates para extender
└── 📄 RESUMEN_CAMBIOS.md         # Resumen de implementación
│
├── .env                          # Variables de entorno
├── artisan                       # CLI de Laravel
├── composer.json                 # Dependencias PHP
└── package.json                  # Dependencias Node.js
```

---

## � Documentación - Segunda Entrega

La segunda entrega incluye 4 documentos adicionales con información detallada:

| Documento | Contenido |
|-----------|----------|
| **[SEGUNDA_ENTREGA.md](SEGUNDA_ENTREGA.md)** | Manual completo de todas las características nuevas (roles, permisos, DataTables, imágenes, PDF) |
| **[CONFIGURACION.md](CONFIGURACION.md)** | Guía paso a paso: desde MySQL hasta `npm run build` |
| **[EJEMPLOS_CODIGO.md](EJEMPLOS_CODIGO.md)** | Templates de código para aplicar cambios a Proveedor, Empleado, Categoría |
| **[RESUMEN_CAMBIOS.md](RESUMEN_CAMBIOS.md)** | Checklist visual de todo lo implementado |

**👉 Comienza por [CONFIGURACION.md](CONFIGURACION.md) si es tu primera vez**

---

## 🚀 Módulos y Funcionalidades

### 🏠 Dashboard
- Panel de control centralizado
- Acceso rápido a todos los módulos
- Tarjetas interactivas con diseño masonry

### 👥 Clientes
- Listar, crear, editar y eliminar clientes (con control de permisos)
- Información de contacto completa
- 🆕 Subida de fotos de cliente
- 🆕 DataTables con búsqueda en tiempo real
- 🆕 Paginación de 10 registros por página

### 📦 Productos
- Catálogo completo de productos
- Control de stock y precios
- Asociación con categorías
- Búsqueda y filtrado
- 🆕 Subida de imagen del producto
- 🆕 Subida de PDF con especificaciones
- 🆕 DataTables con búsqueda en tiempo real
- 🆕 Paginación de 10 registros por página

### 🚚 Proveedores
- Base de datos de proveedores
- Términos comerciales
- Información de contacto
- Historial de pedidos

### 👨‍💼 Empleados
- Registro de personal
- Información laboral
- Asignación de departamentos
- Datos de emergencia

### 📂 Categorías
- Clasificación de productos
- Gestión jerárquica
- Búsqueda optimizada

---

## 🔧 Últimos Cambios - Correcciones de Permisos (Tercera Entrega)

### ✅ Problemas Resueltos (16 de Febrero de 2026)

Se han identificado y corregido varios problemas relacionados con el sistema de permisos y autenticación:

#### 1. **Clase Controller Base Incompleta**
- **Problema:** La clase `App\Http\Controllers\Controller` no heredaba de la clase base de Laravel
- **Solución:** Actualizada para heredar de `Illuminate\Routing\Controller` y usar los traits `AuthorizesRequests` y `ValidatesRequests`
- **Archivo:** `app/Http/Controllers/Controller.php`

#### 2. **Permisos No Configurados en Base de Datos**
- **Problema:** Las tablas de permisos no se habían creado al instalar la aplicación
- **Solución:** Ejecutadas todas las migraciones incluyendo `create_permission_tables`
- **Comando:** `php artisan migrate:fresh --seed`

#### 3. **Políticas de Acceso Deshabilitadas**
- **Problema:** Las políticas de `ProductoPolicy` y `ClientePolicy` devolvían `false` en todos los métodos
- **Solución:** Actualizadas las políticas para verificar correctamente los permisos del usuario
- **Archivos:** 
  - `app/Policies/ProductoPolicy.php`
  - `app/Policies/ClientePolicy.php`

#### 4. **Verificación de Permisos en Controladores**
- **Problema:** Los controladores intentaban verificar permisos que no existían en la base de datos
- **Solución:** Cambio a verificación directa de permisos existentes: `ver_productos`, `crear_productos`, `editar_productos`, `eliminar_productos` (igual para clientes)
- **Archivos:**
  - `app/Http/Controllers/ProductoController.php`
  - `app/Http/Controllers/ClienteController.php`

### 📋 Cambios Técnicos Realizados

```php
// ANTES (Incorrecto)
$this->authorize('viewAny', Producto::class);

// DESPUÉS (Correcto)
auth()->user()->hasPermissionTo('ver_productos') || abort(403);
```

### 🚀 Pasos de Actualización

Si ya tenías una versión anterior, sigue estos pasos:

```bash
# 1. Actualizar los archivos del proyecto
# (Copiar los cambios desde el repositorio)

# 2. Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# 3. Restaurar base de datos con nuevos permisos
php artisan migrate:fresh --seed

# 4. Reiniciar servidor
php artisan serve
```

### ✨ Funcionalidades Verificadas

Después de estos cambios, confirma que funcionan correctamente:

- ✅ **Autenticación:** Login con `admin@example.com` / `password`
- ✅ **Módulo Productos:** Acceso a listar, crear, editar y eliminar
- ✅ **Módulo Clientes:** Acceso a listar, crear, editar y eliminar
- ✅ **Módulo Proveedores:** Funcionando correctamente
- ✅ **Módulo Empleados:** Funcionando correctamente
- ✅ **Módulo Categorías:** Funcionando correctamente
- ✅ **Control de Permisos:** Solo usuarios autorizados ven opciones de CRUD

### 🔐 Permisos Disponibles

El sistema ahora cuenta con los siguientes permisos tanto para el rol **Admin** como para **Usuario**:

**Para Clientes:**
- `crear_clientes` - Crear nuevos clientes
- `ver_clientes` - Ver listado de clientes
- `editar_clientes` - Editar información de cliente
- `eliminar_clientes` - Eliminar clientes

**Para Productos:**
- `crear_productos` - Crear nuevos productos
- `ver_productos` - Ver catálogo de productos
- `editar_productos` - Editar productos
- `eliminar_productos` - Eliminar productos

**Para otras entidades:**
- `crear_proveedores`, `ver_proveedores`, `editar_proveedores`, `eliminar_proveedores`
- `crear_empleados`, `ver_empleados`, `editar_empleados`, `eliminar_empleados`
- `crear_categorias`, `ver_categorias`, `editar_categorias`, `eliminar_categorias`

---

## 🎨 Personalización

### Cambiar Nombre de la Aplicación
```env
# En archivo .env
APP_NAME="Tu Nombre de Aplicación"
```

### Cambiar Colores Principales
```css
/* En public/css/custom.css */
:root {
    --primary-color: #a78bfa;     /* Morado pastel */
    --secondary-color: #818cf8;   /* Azul pastel */
    --accent-color: #c084fc;      /* Morado oscuro */
}
```

### Cambiar Puerto del Servidor
```bash
php artisan serve --port=3000
```

### Cambiar Base de Datos
```env
# En archivo .env
DB_CONNECTION=mysql        # o pgsql, sqlite, etc.
DB_HOST=tu.servidor.com
DB_DATABASE=tu_base_datos
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

---

## 🔧 Comandos Útiles

```bash
# 🗄️ Base de datos
php artisan migrate              # Ejecutar todas las migraciones
php artisan migrate:fresh        # Resetear y recrear tablas
php artisan db:seed              # Ejecutar seeders
php artisan migrate:fresh --seed # Todo de una vez

# 🧹 Limpieza
php artisan cache:clear          # Limpiar caché de aplicación
php artisan view:clear           # Limpiar caché de vistas
php artisan route:clear          # Limpiar caché de rutas
php artisan config:clear         # Limpiar caché de configuración

# 🖥️ Servidor
php artisan serve                # Iniciar servidor (localhost:8000)
php artisan serve --port=3000    # Puerto personalizado

# 🛠️ Desarrollo
php artisan tinker               # Consola interactiva PHP
php artisan make:model NombreModelo    # Crear modelo
php artisan make:controller NombreControlador # Crear controlador
```

---

## ❓ Solución de Problemas

### ❌ Error: "There is no permission named `viewAny`"
Este error significa que la verificación de permisos no fue configurada correctamente.
```bash
# Asegúrate de tener la base de datos actualizada
php artisan migrate:fresh --seed

# Agrega estos comandos si persiste
php artisan cache:clear
php artisan config:clear
```

### ❌ Error: "Call to undefined method middleware()"
La clase `Controller` no se configuró correctamente. Asegúrate de que herede de `Illuminate\Routing\Controller`:
```php
// En app/Http/Controllers/Controller.php
class Controller extends BaseController {
    use AuthorizesRequests, ValidatesRequests;
}
```

### ❌ Error: "SQLSTATE[42S02]: Base table or view not found"
Las tablas de permisos no se crearon. Ejecuta:
```bash
php artisan migrate:fresh --seed
```

### ❌ Error: "vendor/autoload.php not found"
```bash
composer install
```

### ❌ Error: "No application encryption key"
```bash
php artisan key:generate
```

### ❌ Error: "SQLSTATE[HY000]"
```bash
# Verifica que MySQL está corriendo y tus credenciales en .env
php artisan migrate:fresh --seed
```

### ❌ Login no funciona
```bash
php artisan cache:clear
php artisan view:clear
```

### ❌ Errores de permisos (Linux/macOS)
```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

---

## 📋 Checklist de Configuración

- [ ] PHP 8.2+ instalado
- [ ] Composer instalado
- [ ] MySQL/MariaDB corriendo
- [ ] `composer install` completado
- [ ] `.env` configurado con credenciales BD
- [ ] `php artisan key:generate` ejecutado
- [ ] `php artisan migrate:fresh --seed` ejecutado
- [ ] `php artisan serve` iniciado
- [ ] Acceso a `http://localhost:8000` verificado
- [ ] Login con `admin@example.com` / `password` funciona

---

## 🌐 URLs Principales

| Página | URL | Autenticación |
|--------|-----|---|
| Login | `http://localhost:8000/login` | ❌ No requerida |
| Dashboard | `http://localhost:8000/` | ✅ Requerida |
| Clientes | `http://localhost:8000/clientes` | ✅ Requerida |
| Productos | `http://localhost:8000/productos` | ✅ Requerida |
| Proveedores | `http://localhost:8000/proveedores` | ✅ Requerida |
| Empleados | `http://localhost:8000/empleados` | ✅ Requerida |
| Categorías | `http://localhost:8000/categorias` | ✅ Requerida |

---

## 📚 Tecnologías Utilizadas

- **Backend:** Laravel 12.49.0
- **Frontend:** Bootstrap 5.3, CSS3, JavaScript
- **Base de Datos:** MySQL/MariaDB
- **PHP:** 8.2+
- **Fuentes:** Google Fonts (Inter, Space Mono)
- **Iconos:** Bootstrap Icons
- **Build Tool:** Vite

---

## 📄 Información del Proyecto

- **Nombre:** DB David
- **Tipo:** CRM (Customer Relationship Management)
- **Versión:** 2.1.0 (Tercera Entrega - Correcciones de Permisos)
- **Licencia:** MIT
- **Autor:** Equipo de Desarrollo
- **Última actualización:** 16 de febrero de 2026

---

## 📚 Documentación Adicional (Segunda Entrega y Posteriores)

Para aprovechar todas las características nuevas, consulta estos documentos:

| Documento | Propósito | Tiempo |
|-----------|------------|--------|
| **[INDICE.md](INDICE.md)** | 📍 Punto de inicio - Elige qué leer | 2 min |
| **[INICIO_RAPIDO.md](INICIO_RAPIDO.md)** | ⚡ Comandos para que funcione | 5 min |
| **[CONFIGURACION.md](CONFIGURACION.md)** | ⚙️ Setup detallado | 20 min |
| **[SEGUNDA_ENTREGA.md](SEGUNDA_ENTREGA.md)** | 📖 Manual completo de v2 | 30 min |
| **[EJEMPLOS_CODIGO.md](EJEMPLOS_CODIGO.md)** | 💻 Templates para extender | 20 min |
| **[RESUMEN_CAMBIOS.md](RESUMEN_CAMBIOS.md)** | 📊 Checklist exhaustivo | 15 min |
| **[VERIFICACION.md](VERIFICACION.md)** | ✅ Validación completa | 20 min |
| **[ARQUITECTURA.md](ARQUITECTURA.md)** | 🗺️ Diagramas visuales | 10 min |
| **[RESUMEN_FINAL.md](RESUMEN_FINAL.md)** | 🎓 Resumen ejecutivo | 5 min |

### 🎯 Recomendación de Lectura

**Si tienes poco tiempo:** [INICIO_RAPIDO.md](INICIO_RAPIDO.md)

**Si es tu primera vez:** [INDICE.md](INDICE.md) → [CONFIGURACION.md](CONFIGURACION.md)

**Si quieres aprender todo:** [SEGUNDA_ENTREGA.md](SEGUNDA_ENTREGA.md)

**Si necesitas ejemplos:** [EJEMPLOS_CODIGO.md](EJEMPLOS_CODIGO.md)

---

## 🤝 Contribución

Si encuentras bugs o tienes sugerencias, por favor crea un issue o pull request.

---

## ⚖️ Licencia

Este proyecto está bajo la licencia MIT. Ver [LICENSE](LICENSE) para más detalles.

---

## 📞 Soporte y Contacto

Para reportes de bugs o preguntas:
- 📧 Email: soporte@dbdavid.com
- 🐛 Issues: [GitHub Issues](https://github.com/usuario/CRM-Laravel-main/issues)
- 📖 Documentación: Ver `README.md`

---

**¡Gracias por usar DB David! 🎉**

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
