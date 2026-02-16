# 🚀 Guía de Configuración - Segunda Entrega CRM

## Pasos para Poner en Marcha el Proyecto

### Paso 1: MySQL Debe Estar Corriendo
Asegúrate de que MySQL esté activo. Si usas XAMPP:
1. Abre **XAMPP Control Panel**
2. Haz clic en **Start** para MySQL
3. Verifica que muestre "Running"

### Paso 2: Verificar Archivo .env
El archivo `.env` debe tener estas configuraciones:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=daviddb
DB_USERNAME=root
DB_PASSWORD=
```

### Paso 3: Ejecutar Migraciones
Abre la terminal en la carpeta del proyecto y ejecuta:
```bash
php artisan migrate --fresh
```

**Nota:** Usa `--fresh` para limpiar la base de datos si ya existe. Sin esta opción:
```bash
php artisan migrate
```

### Paso 4: Ejecutar Seeders
Ejecuta el seeder para crear roles, permisos y usuarios:
```bash
php artisan db:seed
```

O si solo quieres ejecutar un seeder específico:
```bash
php artisan db:seed --class=RolesAndPermissionsSeeder
```

### Paso 5: Crear Carpetas de Subida
Crea las carpetas necesarias para archivos:
```bash
mkdir -p public/uploads/clientes
mkdir -p public/uploads/productos
mkdir -p public/uploads/documentos
```

Windows PowerShell:
```powershell
New-Item -ItemType Directory -Force -Path "public\uploads\clientes"
New-Item -ItemType Directory -Force -Path "public\uploads\productos"
New-Item -ItemType Directory -Force -Path "public\uploads\documentos"
```

### Paso 6: Instalar Dependencias NPM
```bash
npm install
npm run build
```

### Paso 7: Generar Key de Aplicación (Si no existe)
```bash
php artisan key:generate
```

### Paso 8: Iniciar Servidor Laravel
```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`

## Credenciales de Prueba

### Admin
```
Email: admin@example.com
Contraseña: password
```

### Usuario Regular
```
Email: test@example.com
Contraseña: password
```

## Pruebas de Funcionalidades

### 1. Probar Roles y Permisos

**Como Admin:**
1. Inicia sesión con admin@example.com
2. Ve a Clientes/Productos
3. Deberías ver botón "Nuevo" y opciones de eliminar

**Como Usuario:**
1. Inicia sesión con test@example.com
2. Ve a Clientes/Productos
3. Deberías ver botón "Nuevo" pero SIN opciones de eliminar

### 2. Probar Subida de Imágenes

1. Crea un nuevo cliente
2. Completa el formulario
3. Selecciona un archivo de imagen (JPG, PNG, GIF)
4. Envía el formulario
5. Ve al listado y deberías ver la imagen junto al cliente

### 3. Probar Subida de PDF

1. Crea un nuevo producto
2. Completa el formulario
3. Selecciona un archivo PDF
4. Envía el formulario
5. Ve al listado, deberías ver un enlace "Ver PDF"

### 4. Probar DataTables y Búsqueda

1. Ve a cualquier listado (Clientes o Productos)
2. En la barra de búsqueda, escribe parte de un nombre
3. La tabla se filtrará automáticamente
4. Intenta hacer click en los encabezados para ordenar

### 5. Probar Paginación

1. Vue a Clientes o Productos
2. Si hay más de 10 registros, verás números de página
3. Haz clic en otra página
4. Deberías ver diferentes registros

## Comandos Útiles

### Ver usuarios en base de datos
```bash
php artisan tinker
>>> User::all()
>>> exit()
```

### Asignar rol a usuario
```bash
php artisan tinker
>>> $user = User::find(1)
>>> $user->assignRole('Admin')
>>> exit()
```

### Ver permisos de un usuario
```bash
php artisan tinker
>>> $user = User::find(1)
>>> $user->permissions
>>> $user->roles
>>> exit()
```

### Limpiar caché de permisos
```bash
php artisan cache:clear
php artisan permission:cache-reset
```

### Buscar registros en base de datos
```bash
php artisan tinker
>>> User::where('email', 'admin@example.com')->first()
>>> Cliente::count()
>>> Producto::all()
>>> exit()
```

## Solucionar Problemas

### Error: "Connection refused" al conectar a MySQL
**Solución:** 
- Inicia MySQL desde XAMPP Control Panel
- Verifica que el puerto 3306 sea el correcto

### Error: "Base de datos no existe"
**Solución:**
```bash
mysql -u root
CREATE DATABASE daviddb;
exit
php artisan migrate
```

### Error: "Tabla No Encontrada"
**Solución:**
```bash
php artisan migrate --fresh
php artisan db:seed
```

### Las imágenes no se muestran
**Solución:**
1. Verificar que la carpeta `public/uploads` existe
2. Verificar permisos de la carpeta (debe ser escribible)
3. Limpiar caché: `php artisan config:cache`

### Los permisos no funcionan
**Solución:**
```bash
php artisan permission:cache-reset
php artisan cache:clear
```

### DataTables no funciona
**Solución:**
1. Verificar que npm install se ejecutó
2. Verificar que npm run build se ejecutó
3. Limpiar caché del navegador (Ctrl+Shift+Del)

## Archivos Importantes

| Archivo | Descripción |
|---------|-------------|
| `.env` | Configuración del proyecto |
| `routes/web.php` | Definición de rutas |
| `app/Models/User.php` | Modelo User con soporte de roles |
| `app/Http/Controllers/ClienteController.php` | Controller actualizado |
| `database/seeders/RolesAndPermissionsSeeder.php` | Creación de roles |
| `resources/views/clientes/index.blade.php` | Vista con DataTables |
| `composer.json` | Dependencias PHP |
| `package.json` | Dependencias NPM |

## Configuración del Servidor Web (Producción)

Para usar Apache/XAMPP públicamente:

1. Edita `httpd-vhosts.conf` en `C:\xampp\apache\conf\extra\`
2. Agrega:
```apache
<VirtualHost *:80>
    ServerName daviddb.local
    DocumentRoot "C:\xampp\htdocs\daviddb\public"
    <Directory "C:\xampp\htdocs\daviddb\public">
        AllowOverride All
        DirectoryIndex index.php
        Require all granted
    </Directory>
</VirtualHost>
```

3. Edita `hosts` en `C:\Windows\System32\drivers\etc\` y agrega:
```
127.0.0.1 daviddb.local
```

4. Reinicia Apache en XAMPP

## Monitoreo

### Ver archivos de log
```bash
tail -f storage/logs/laravel.log
```

### Ver requests HTTP en tiempo real
```bash
php artisan pail
```

## Notas Importantes

⚠️ **Seguridad:**
- Cambia las contraseñas de los usuarios de prueba en producción
- No expongas el archivo `.env` públicamente
- Configura variables de entorno para producción

⚠️ **Almacenamiento:**
- Los archivos subidos en `public/uploads` pueden ser eliminados al redeploy
- Para producción, considera usar S3 o almacenamiento en la nube

⚠️ **Performance:**
- Con muchos registros, considera agregar índices a la base de datos
- Implementa caché para consultas frecuentes

## Siguiente Entrega

Para preparar la tercera entrega, revisa:
- [SEGUNDA_ENTREGA.md](SEGUNDA_ENTREGA.md) - Documentación detallada de cambios
- Código comentado en controladores y vistas
- Tests unitarios en `tests/`
