# ERP Modular — INFOP / Proyecto Base

Sistema ERP modular (Inventario, Facturación, Finanzas, RRHH) construido como monorepo:

- **`backend/`** — API REST en Laravel 11 + Sanctum + MySQL, con RBAC granular e integridad de inventario garantizada a nivel de base de datos (trigger).
- **`frontend/`** — SPA en Vue 3 + Vite + Pinia + Vue Router, organizada por módulos.
- **`docs/`** — Documento de arquitectura completo (`ERP-Arquitectura-Plan-Desarrollo.md`) con el detalle de decisiones, KPIs y plan de Sprint 1.

## Requisitos previos

- PHP 8.2+, Composer
- Node.js 20+, npm
- MySQL 8+ (necesario para el trigger y `CHECK` constraints usados)

## Puesta en marcha — Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
# Configura DB_* en .env apuntando a tu MySQL local
php artisan migrate --seed
php artisan serve
```

El seeder crea roles base (`admin`, `facturador`, `bodeguero`, `rrhh`, `finanzas`) y un usuario administrador inicial:
- **email:** `admin@erp.local`
- **password:** `CambiarEsteP@ssw0rd` (cámbialo de inmediato en producción)

## Puesta en marcha — Frontend

```bash
cd frontend
npm install
cp .env.example .env
npm run dev
```

La SPA espera la API en `VITE_API_URL` (por defecto `http://localhost:8000/api`).

## Correr las pruebas del backend

```bash
cd backend
php artisan test
```

Incluye pruebas de autenticación, RBAC (acceso denegado sin permiso) y del trigger crítico de descuento de stock (venta con stock suficiente vs. insuficiente).

## Estructura del backend (por dominio)

```
app/
├── Core/           # Auth, Roles, Permisos, Middleware transversal
└── Domain/
    ├── Inventario/
    ├── Facturacion/
    ├── Finanzas/    # placeholder — se construye en sprints siguientes
    └── RRHH/        # placeholder — se construye en sprints siguientes
```

## Estructura del frontend (por módulo)

```
src/
├── core/           # auth, rbac (usePermissions), layout, http (axios)
└── modules/
    ├── inventario/
    ├── facturacion/
    ├── finanzas/
    └── rrhh/
```

## CI

Hay dos workflows de GitHub Actions en `.github/workflows/`:
- `backend-ci.yml`: instala dependencias con Composer y corre `php artisan test` (SQLite en memoria) en cada push/PR a `backend/`.
- `frontend-ci.yml`: instala dependencias con npm y corre `npm run build` en cada push/PR a `frontend/`.

## Estado actual

Este repo corresponde al **Sprint 1: Core del Sistema y Seguridad** — ver `docs/ERP-Arquitectura-Plan-Desarrollo.md` sección E para el backlog completo e historias de usuario. Finanzas y RRHH están como módulos placeholder (estructura de carpetas y ruta de ejemplo) listos para desarrollarse en sprints siguientes.
