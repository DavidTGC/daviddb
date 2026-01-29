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

### 🎨 Características Técnicas

- Interfaz moderna con colores pastel eléctricos (morado y azul)
- Tipografía futurista con Google Fonts (Inter y Space Mono)
- Diseño responsive (Mobile, Tablet, Desktop)
- Grid layout dinámico y adaptativo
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
│   └── img/                      # Imágenes y logos
│
├── .env                          # Variables de entorno
├── artisan                       # CLI de Laravel
├── composer.json                 # Dependencias PHP
└── package.json                  # Dependencias Node.js
```

---

## 🚀 Módulos y Funcionalidades

### 🏠 Dashboard
- Panel de control centralizado
- Acceso rápido a todos los módulos
- Tarjetas interactivas con diseño masonry

### 👥 Clientes
- Listar, crear, editar y eliminar clientes
- Información de contacto completa
- Historial de transacciones

### 📦 Productos
- Catálogo completo de productos
- Control de stock y precios
- Asociación con categorías
- Búsqueda y filtrado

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
- **Versión:** 1.0.0
- **Licencia:** MIT
- **Autor:** Equipo de Desarrollo
- **Última actualización:** 29 de enero de 2026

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
