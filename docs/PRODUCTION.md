# Despliegue y producción — Avícola La Dominga

## Antes de desplegar

1. **Base de datos**
   - Ejecutar migraciones: `php artisan migrate --force`
   - Crear enlace simbólico de storage: `php artisan storage:link` (para imágenes de productos/recetas en admin)

2. **Usuario administrador**
   - Crear un usuario con `role = 'admin'` en la tabla `users` (p. ej. desde tinker o seeder) para acceder a `/admin`.

3. **Filament (opcional)**
   - Si en el proyecto estaba instalado Filament y registra la ruta `/admin`, desregistra el panel Filament o desinstala el paquete para usar el nuevo panel Blade en `/admin`. El nuevo panel no depende de Filament.

## Configuración de producción

- **APP_ENV=production**
- **APP_DEBUG=false**
- **APP_URL** con la URL real del sitio
- **DB_***: MySQL o PostgreSQL; evitar SQLite en producción con múltiples workers
- **SESSION_DRIVER=database** o **redis**
- **CACHE_STORE=redis** (recomendado)
- **QUEUE_CONNECTION=database** o **redis** (para colas)
- **MAIL_***:** configurar envío real (SMTP, Mailgun, etc.) para notificaciones y recuperación de contraseña

## Seguridad

- HTTPS obligatorio (redirect en middleware o en el servidor)
- Rate limiting en rutas de formularios (`throttle` en `routes/web.php` para `inquiry.store`, `inquiry.store.pqrs`, `quote.store`, `login`)
- No exponer claves ni `.env` en el repositorio

## Rendimiento

- **php artisan config:cache**, **route:cache**, **view:cache** en producción
- Cola de trabajos: ejecutar `php artisan queue:work` (supervisor o systemd) si se usan jobs para correos o reportes
- Opcional: cachear listados del catálogo y recetas con `Cache::remember()` y TTL corto

## Backups

- Backups automáticos de la base de datos y de `storage/app` (archivos subidos)
- Probar restauración periódicamente

## Monitoreo

- Revisar logs en `storage/logs`
- Endpoint de salud: `/up` (Laravel por defecto)
- Alertas ante caídas del sitio o colas bloqueadas
