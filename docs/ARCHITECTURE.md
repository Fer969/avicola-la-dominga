# Arquitectura de software empresarial — Avícola La Dominga

## 1. Visión general

Sistema web comercial empresarial organizado en **tres portales** y **módulos comerciales** reales, listo para escalar a producción.

```
┌─────────────────────────────────────────────────────────────────────────┐
│                        CAPA DE PRESENTACIÓN                              │
├─────────────────┬─────────────────────────┬───────────────────────────┤
│  Portal Público  │   Portal Cliente (auth)  │   Panel Administrativo   │
│  /               │   /dashboard, /mis-*     │   /admin/*                │
│  Landing, catálogo│   Perfil, archivos,      │   CRUD productos,         │
│  recetas, contacto│   solicitudes propias   │   pedidos, CRM, recetas   │
└────────┬─────────┴────────────┬─────────────┴────────────┬──────────────┘
         │                     │                          │
         └─────────────────────┼──────────────────────────┘
                               ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                     CAPA DE APLICACIÓN (Laravel)                         │
│  Controladores · Middleware (auth, admin) · Form Requests · Policies     │
└─────────────────────────────────────────────────────────────────────────┘
                               │
                               ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                     CAPA DE DOMINIO / NEGOCIO                             │
│  Models: User, Category, Product, Order, OrderItem, Inquiry, Recipe       │
│  Servicios opcionales: NotifyInquiry, CreateOrderFromQuote               │
└─────────────────────────────────────────────────────────────────────────┘
                               │
                               ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                     CAPA DE DATOS                                        │
│  Eloquent · Migraciones · Seeders · Índices optimizados                  │
└─────────────────────────────────────────────────────────────────────────┘
```

---

## 2. Arquitectura por capas

### 2.1 Frontend

- **Stack:** Blade, Tailwind (CDN o build), Alpine.js, CSS/JS propios en `public/`.
- **Organización:**
  - `resources/views/` — Vistas por portal:
    - `layouts/` — app (público/cliente), guest, **admin** (panel).
    - `home/`, `catalog/`, `recipes/`, `contact/`, `pqrs/` — portal público.
    - `dashboard/`, `profile/`, `files/` — portal cliente.
    - `admin/` — panel admin (productos, categorías, pedidos, solicitudes, recetas).
  - **Sin Filament:** panel admin implementado con Blade + controladores Laravel (CRUD clásico).

### 2.2 Backend

- **Framework:** Laravel 12.
- **Rutas:**
  - `routes/web.php` — rutas públicas y grupo `auth` (portal cliente).
  - `routes/admin.php` (o grupo en web) — prefijo `/admin`, middleware `auth` + `role:admin`.
- **Controladores:**
  - Público: `HomeController`, `CatalogController`, `RecipeController`, `InquiryController`, `QuoteController`.
  - Cliente: `ProfileController`, `FileController`, (opcional) `ClientOrderController`.
  - Admin: `Admin/ProductController`, `Admin/CategoryController`, `Admin/OrderController`, `Admin/InquiryController`, `Admin/RecipeController`, `Admin/DashboardController`.

### 2.3 Módulos comerciales reales

| Módulo            | Descripción breve                                      | Dónde se usa                    |
|-------------------|--------------------------------------------------------|----------------------------------|
| **Catálogo**      | Productos y categorías activos; listado y detalle.     | Portal público, admin            |
| **Ventas/Pedidos**| Órdenes (cotización → pedido); items por producto.    | Admin, opcional portal cliente   |
| **Solicitudes (CRM)** | Contacto, PQRS, cotización; estados y seguimiento. | Portal público → BD; admin       |
| **Recetas**       | Contenido publicado; listado y detalle.               | Portal público, admin            |
| **Normas/Archivos** | Archivos para personal autorizado; solicitud de acceso. | Portal cliente                   |

---

## 3. Estructura de base de datos optimizada

### 3.1 Tablas existentes (resumen)

- **users** — id, name, email, password, **role** (admin, authorized, user), email_verified_at, remember_token, timestamps.
- **categories** — id, name, slug, description, timestamps.
- **products** — id, category_id, name, slug, description, price, stock, image_url, attributes (JSON), is_active, timestamps.
- **inquiries** — id, name, email, phone, subject, message, **type** (contact, pqrs, quote), **status**, timestamps.
- **orders** — id, user_id (nullable), customer_*, total_amount, status, notes, timestamps.
- **order_items** — order_id, product_id, quantity, unit_price, subtotal, timestamps.
- **recipes** — id, title, slug, content, image_url, nutritional_info, is_published, timestamps.

### 3.2 Optimizaciones recomendadas

- **Índices:**
  - `products`: (category_id), (is_active), (is_active, category_id).
  - `orders`: (user_id), (status), (created_at).
  - `inquiries`: (status), (type), (created_at).
  - `recipes**: (is_published), (slug).
- **Inquiries:** campo opcional `source` (web_contact, web_pqrs, web_quote) para analítica y reportes.
- Mantener una sola tabla **orders** para borrador, cotización, pedido y estados (draft, pending, processing, completed, cancelled).

---

## 4. Panel administrativo (sin Filament)

- **URL base:** `/admin`.
- **Acceso:** solo usuarios con `role = admin`.
- **Middleware:** `auth` + `EnsureUserIsAdmin` (o equivalente por rol).
- **Funcionalidad:**
  - **Dashboard:** resumen (productos activos, solicitudes pendientes, pedidos del mes, etc.).
  - **CRUD:** Categorías, Productos, Pedidos (con items), Solicitudes (Inquiries), Recetas.
  - Listados con filtros básicos (estado, tipo, fechas) y paginación.
  - Subida de imágenes para productos/recetas (guardar en `storage` y URL en BD).
- **Implementación:** vistas Blade en `resources/views/admin/`, layout `admin.blade.php`, controladores en `App\Http\Controllers\Admin\*`.

---

## 5. Mejores prácticas UX/UI empresarial

- **Feedback visual:** mensajes de éxito/error en formularios (flash session o componente global).
- **Estados de carga:** botones deshabilitados + spinner o texto "Enviando..." en envío de formularios.
- **Consistencia:** misma familia de botones (primario/secundario), espaciado y tipografía en todos los portales.
- **CTAs claros:** "Solicitar cotización", "Contactar", "Ver productos", "Pedir ahora" en landing y catálogo.
- **Validación:** client-side donde convenga; siempre validación server-side (Form Request o `validate()`).
- **Accesibilidad:** labels en inputs, contraste, estructura de encabezados.

---

## 6. Estrategias de conversión comercial

- **Landing:** hero con CTA "Ver productos" y "Contactar"; sección productos con enlace a catálogo y a contacto/cotización.
- **Catálogo:** cada producto con CTA "Solicitar cotización" o "Contactar por este producto" (enlace a formulario con producto preseleccionado).
- **Flujo de cotización:** formulario (nombre, email, teléfono, productos/cantidades o mensaje) → se crea Inquiry type=quote o Order status=pending → confirmación en pantalla y email opcional.
- **Contacto y PQRS:** un solo backend que persiste en `inquiries` con tipo contact/pqrs/quote; respuesta manual o con notificación por correo.

---

## 7. Organización modular del sistema

| Portal          | Prefijo/rutas     | Usuarios      | Contenido principal                          |
|-----------------|-------------------|---------------|----------------------------------------------|
| **Público**     | `/`, `/productos`, `/recetas`, `/contacto`, `/pqrs`, `/germinga`, `/privacidad` | Todos         | Landing, catálogo, recetas, contacto, PQRS, Germinga, política |
| **Cliente**     | `/dashboard`, `/profile`, `/archivos-autorizados` | Autenticados  | Dashboard, perfil, archivos autorizados      |
| **Admin**       | `/admin`          | role=admin    | Dashboard, CRUD productos, categorías, pedidos, solicitudes, recetas |

---

## 8. Escalado a producción

- **Entorno:** PHP 8.2+, Laravel 12, extensión PDO para MySQL/PostgreSQL.
- **Base de datos:** MySQL o PostgreSQL en producción; SQLite solo desarrollo. Conexión persistente y pool si el proveedor lo permite.
- **Colas:** usar `database` o Redis para jobs (notificaciones por email, reportes); `php artisan queue:work` en supervisor o equivalente.
- **Cache:** Redis para cache de configuración y, si aplica, fragmentos de catálogo (`cache()->remember` en listados).
- **Archivos:** disco `public` o S3 para imágenes de productos/recetas; en producción no servir desde `storage/app/private` sin control de acceso.
- **Sesión:** driver `database` o Redis en producción; no `file` en múltiples servidores.
- **Seguridad:** HTTPS, `APP_DEBUG=false`, `APP_ENV=production`, rate limiting en rutas de formularios y login, CORS si se expone API.
- **Backups:** backups automáticos de BD y archivos críticos; pruebas de restauración.
- **Monitoreo:** logs (Laravel Log), health check (`/up` o ruta propia), alertas ante caídas o colas bloqueadas.

---

## 9. Resumen de entregables

1. **Arquitectura** — Este documento y estructura de rutas/módulos.
2. **Base de datos** — Migraciones con índices y campo `source` en inquiries si se agrega.
3. **Portal público** — Home con datos dinámicos, catálogo, recetas, formularios de contacto/PQRS y cotización enviando a backend.
4. **Flujo comercial** — Cotizaciones y solicitudes guardadas en BD y gestionables desde admin.
5. **Panel admin** — CRUD completo (productos, categorías, pedidos, solicitudes, recetas) con Blade, sin Filament.
6. **UX/UI** — Feedback, estados de carga y CTAs coherentes.
7. **Producción** — Configuración y recomendaciones aplicables al desplegar.

El resultado es un **sistema web comercial empresarial** listo para producción, no solo una página informativa.

---

## Nota sobre Filament

Si el proyecto tenía instalado **Filament** y registra la ruta `/admin`, ese panel puede entrar en conflicto con el nuevo panel administrativo (Blade). Para usar solo el nuevo panel:

- Desregistra el provider de Filament (p. ej. en `config/app.php` o `bootstrap/providers.php`), o
- Desinstala el paquete Filament (`composer remove filament/filament` y los que dependan) y elimina la carpeta `app/Filament` y `app/Providers/Filament`.

El panel en `/admin` implementado en este proyecto **no usa Filament**: usa Blade, controladores en `App\Http\Controllers\Admin\*` y el middleware `admin` (rol `admin`).
