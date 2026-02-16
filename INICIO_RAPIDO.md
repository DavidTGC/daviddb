# ⚡ Inicio Rápido en 5 Minutos

## Para Impacietes: Pasos Esenciales

### 1️⃣ Terminal - Ejecuta esto (2 min)

```bash
cd c:\xampp\htdocs\daviddb

# Instalar dependencias PHP
composer install

# Crear carpetas de subidas
mkdir -p public/uploads/clientes
mkdir -p public/uploads/productos
mkdir -p public/uploads/documentos

# Migrar base de datos
php artisan migrate --fresh

# Crear roles y usuarios
php artisan db:seed

# Instalar DataTables
npm install
npm run build

# Iniciar servidor
php artisan serve
```

### 2️⃣ Navegador (1 min)

1. Ve a: **http://localhost:8000/login**
2. Email: **admin@example.com**
3. Contraseña: **password**
4. Haz clic: **Iniciar Sesión**

### 3️⃣ Prueba Algo (2 min)

1. Ve a: **Clientes**
2. Haz clic: **Nuevo**
3. Completa: Nombre, Email
4. Busca: "Foto del Cliente"
5. Sube: Una imagen JPG/PNG
6. Haz clic: **Guardar**
7. ¡Verás la imagen en el listado!

---

## Si algo falla...

### Error: "vendor no encontrado"
```bash
composer install
```

### Error: "Base de datos no existe"
- Abre XAMPP
- Inicia MySQL
- Espera 5 segundos
- Intenta de nuevo

### Error: "Tabla no encontrada"
```bash
php artisan migrate --fresh
php artisan db:seed
```

### Las imágenes no se muestran
```bash
mkdir -p public/uploads/{clientes,productos,documentos}
```

### DataTables no funciona
```bash
npm install
npm run build
```

---

## Ahora que funciona...

📚 **Lee esto para entender más:**
- [CONFIGURACION.md](CONFIGURACION.md) - Explicación completa
- [SEGUNDA_ENTREGA.md](SEGUNDA_ENTREGA.md) - Todas las características
- [README.md](README.md) - Visión general

---

## Comandos Útiles

```bash
# Ver logs en tiempo real
php artisan pail

# Consola interactiva
php artisan tinker

# Ver base de datos
php artisan tinker
>>> User::all()  # Ver usuarios
>>> Cliente::count()  # Contar clientes
>>> exit()

# Cambiar puerto
php artisan serve --port=3000

# Limpiar caché
php artisan cache:clear

# Ver rutas
php artisan route:list
```

---

## 2 Usuarios para Probar

| Email | Contraseña | Diferencia |
|-------|-----------|-----------|
| admin@example.com | password | Ve todo, puede eliminar |
| test@example.com | password | Ve todo, no puede eliminar |

Intenta eliminar como "test@example.com" y verás que no ve el botón rojo "Eliminar" 🔴

---

## Lo Nuevo (Segunda Entrega)

- 🔍 **Búsqueda** - Escribe en la barra de búsqueda de Clientes/Productos
- 🖼️ **Imágenes** - Sube fotos al crear cliente o producto
- 📄 **PDF** - Carga especificaciones en PDF (solo productos)
- 🔐 **Roles** - Admin tiene más permisos que Usuario
- 📑 **Paginación** - 10 registros por página

---

## Preguntas Frecuentes

**P: ¿Dónde se guardan las imágenes?**
R: `public/uploads/clientes` y `public/uploads/productos`

**P: ¿Puedo cambiar la contraseña?**
R: No hay panel de perfil en v2, edita en `php artisan tinker`:
```bash
php artisan tinker
>>> $user = User::find(1)
>>> $user->password = bcrypt('nueva_contraseña')
>>> $user->save()
```

**P: ¿Puedo agregar más usuarios?**
R: Sí, desde `php artisan tinker`:
```bash
>>> User::create(['name' => 'Juan', 'email' => 'juan@test.com', 'password' => bcrypt('password')])
>>> $user->assignRole('Usuario')
```

**P: ¿Cómo elimino un cliente?**
R: Solo si eres Admin (admin@example.com). El botón rojo "Eliminar" estará visible

**P: ¿Los archivos se eliminan automáticamente?**
R: Cuando editas o borras un registro, la imagen/PDF anterior se elimina

---

## Próxima Sesión

Cuando regreses mañana:
```bash
php artisan serve
```

Eso es todo. Ya está configurado. 

Si MySQL no inicia automáticamente, abre XAMPP Control Panel y da clic a Start en MySQL.

---

**¿Necesitas ayuda?** Lee [CONFIGURACION.md](CONFIGURACION.md) - explica todo paso a paso
