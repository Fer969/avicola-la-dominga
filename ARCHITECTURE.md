# Arquitectura de Software Empresarial - Avícola La Dominga

## 1. Visión General
Transformación del sitio web informativo en un **Sistema de Planificación de Recursos y Comercial (ERP Comercial)** a medida, diseñado para escalabilidad, seguridad y eficiencia operativa.

## 2. Pila Tecnológica (Stack)
- **Backend:** Laravel 11.x (PHP 8.2+)
- **Frontend:** Laravel Blade + Tailwind CSS (Vite)
- **Base de Datos:** MySQL / PostgreSQL
- **Panel Administrativo:** Filament PHP (TALL Stack: Tailwind, Alpine.js, Laravel, Livewire)
- **Almacenamiento:** AWS S3 o Local S3-compatible (MinIO) para documentos y medios.

## 3. Arquitectura de Módulos (Modular Monolith)

### A. Módulo de Catálogo Dinámico
- Gestión de productos (Huevos, Compost Germinga).
- Atributos dinámicos (Tamaño, Presentación, Fecha de expiración).
- Gestión de inventario básico.
- Precios diferenciados (Público vs. Distribuidor).

### B. Módulo de Ventas y Solicitudes
- Carrito de cotización (No solo venta directa, sino flujo B2B).
- Generación de PDF de cotizaciones.
- Seguimiento de estados de pedido (Pendiente, Procesando, Enviado, Completado).

### C. Módulo de CRM & Atención al Cliente
- Centralización de PQRS.
- Registro de clientes y leads desde el formulario de contacto.
- Historial de interacciones por cliente.

### D. Módulo de Contenido & Nutrición
- CMS para Recetas y Blog nutricional.
- Gestión de Normas Internas (Documentación técnica y legal).

## 4. Estructura de Base de Datos (Propuesta)

- `users`: (id, name, email, role_id, company_name, nit...)
- `roles`: (id, slug, description)
- `products`: (id, name, slug, description, price, category_id, type [avicola/germinga], stock...)
- `orders`: (id, user_id, total, status, payment_method, notes...)
- `order_items`: (id, order_id, product_id, quantity, unit_price...)
- `inquiries`: (id, name, email, subject, message, type [pqrs/contact], status...)
- `recipes`: (id, title, content, image_url, nutritional_info...)
- `documents`: (id, title, file_path, group [internal/public/legal]...)

## 5. Estrategia de UX/UI Empresarial
- **Consistencia Visual:** Uso de un Design System basado en Tailwind.
- **Feedback Proactivo:** Toasts de notificación, esqueletos de carga (skeleton screens).
- **Accesibilidad (a11y):** Cumplimiento de estándares WCAG.
- **Responsive Design:** Optimización específica para fuerza de ventas en campo (móvil).

## 6. Hoja de Ruta de Implementación (Roadmap)
1.  **Fase 1: Infraestructura de Datos:** Migraciones y Modelos.
2.  **Fase 2: Core Administrativo:** Instalación y configuración de Filament PHP.
3.  **Fase 3: Refactorización de Frontend:** Conversión del catálogo estático a dinámico.
4.  **Fase 4: Flujo Comercial:** Implementación del sistema de cotización y pedidos.
5.  **Fase 5: Seguridad y Optimización:** Roles/Permisos avanzados y despliegue.
