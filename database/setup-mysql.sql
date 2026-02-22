-- Crear la base de datos para Avícola La Dominga (ejecutar como usuario con permisos CREATE)
-- En Laragon: abrir MySQL desde el panel o HeidiSQL y ejecutar:

CREATE DATABASE IF NOT EXISTS avicola_dominga_auth
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- Luego en la raíz del proyecto ejecutar:
-- php artisan migrate --force
-- php artisan db:seed --force
-- php artisan storage:link
