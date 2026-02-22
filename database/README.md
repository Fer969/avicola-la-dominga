# Base de datos — Avícola La Dominga

## Opción 1: SQLite (rápido, sin instalar MySQL)

1. Asegúrate de que en tu `.env` esté:
   ```
   DB_CONNECTION=sqlite
   ```
   (y comenta o borra `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` si no usas MySQL).

2. El archivo `database/database.sqlite` debe existir. Si no existe:
   ```bash
   # Windows (PowerShell)
   New-Item -ItemType File -Path database\database.sqlite -Force
   # O en la raíz del proyecto:
   php -r "file_put_contents('database/database.sqlite', '');"
   ```

3. Migrar y sembrar:
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   ```

## Opción 2: MySQL (Laragon)

1. En Laragon, inicia **MySQL**.
2. Crea la base de datos ejecutando el contenido de `database/setup-mysql.sql` en HeidiSQL o en la consola MySQL:
   ```sql
   CREATE DATABASE IF NOT EXISTS avicola_dominga_auth
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_unicode_ci;
   ```
3. En `.env` deja:
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=avicola_dominga_auth
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Migrar y sembrar:
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   ```

## Usuario administrador (tras ejecutar seed)

- **Email:** admin@ladominga.com.co  
- **Contraseña:** LaD0minga2026!  
- **Rol:** admin (acceso a `/admin`)

Cambia la contraseña después del primer acceso.
