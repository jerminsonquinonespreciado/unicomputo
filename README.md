# Unicomputo - CRUD de productos con Laravel 13

Proyecto CRUD de inventario desarrollado en Laravel con autenticación, panel de administración, módulo de productos y API JSON.

## Funcionalidades
- Inicio de sesión y registro con Laravel Breeze
- CRUD completo de productos
- Dashboard moderno en una sola interfaz
- API JSON en `/api/productos`
- Despliegue listo para Render usando Docker + SQLite

## Credenciales de prueba
Se crea automáticamente un usuario al desplegar o al ejecutar los seeders:

- **Correo:** `admin@unicomputo.com`
- **Contraseña:** `Admin12345`

## Ejecutar en local

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

En desarrollo también puedes usar:

```bash
composer run dev
```

## Despliegue en Render
El repositorio ya incluye:

- `Dockerfile`
- `render.yaml`
- `start.sh`

Pasos:
1. Sube este proyecto a GitHub.
2. En Render, crea un **Web Service** conectado al repositorio.
3. Render detectará el `render.yaml` y construirá el contenedor automáticamente.
4. La app quedará disponible con SQLite persistiendo dentro del contenedor mientras el servicio esté activo.

> Si luego quieres persistencia real entre redeploys, lo ideal es migrar a PostgreSQL en Render.

## Estructura principal
- `app/Http/Controllers/ProductoController.php` → lógica CRUD
- `resources/views/productos` → vistas del módulo
- `routes/web.php` → rutas protegidas
- `routes/api.php` → API JSON
