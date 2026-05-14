# Fintech Solutions S.A. — API de Clientes (Sprint 1)

EVA Sumativa Nº 2 — Asignatura **Desarrollo Backend (IF201IINF)**.
Stack: **Laravel 11 + MySQL 8 + Docker (Sail) + Postman**.

Este servicio expone el primer endpoint RESTful para la gestión de **Clientes** del banco.

---

## 1. Requisitos previos

- Docker Desktop / Docker Engine
- Composer 2.x (solo si se levanta sin Sail)
- Postman

---

## 2. Levantar el entorno (Docker)

```bash
# Clonar el repositorio privado de la U1
git clone <url-repo-privado>
cd <carpeta-proyecto>

# Instalar dependencias
composer install

# Variables de entorno
cp .env.example .env
php artisan key:generate

# Levantar contenedores (MySQL + PHP-FPM + Nginx) con Laravel Sail
./vendor/bin/sail up -d
```

La API quedará disponible en `http://localhost:8000`.

---

## 3. Ejecutar migraciones

Las migraciones crean la tabla `clientes` con `rut` y `email` UNIQUE.

```bash
# Dentro del contenedor (recomendado)
./vendor/bin/sail artisan migrate

# Equivalente sin Sail
php artisan migrate
```

Para refrescar la base de datos:

```bash
./vendor/bin/sail artisan migrate:fresh
```

---

## 4. Endpoints disponibles (`/api/v1`)

| Método | Ruta                        | Descripción                       | Códigos HTTP esperados |
|--------|-----------------------------|-----------------------------------|------------------------|
| GET    | `/api/v1/clientes`          | Listar todos los clientes         | 200                    |
| POST   | `/api/v1/clientes`          | Registrar nuevo cliente           | 201 / 422              |
| GET    | `/api/v1/clientes/{id}`     | Consultar cliente por ID          | 200 / 404              |

Todas las solicitudes deben incluir el header:

```
Accept: application/json
```

### Ejemplo body POST

```json
{
  "rut": "19.123.456-7",
  "nombre": "Camila",
  "apellido": "Pérez",
  "email": "camila.perez@fintech.cl",
  "telefono": "+56912345678"
}
```

## 6. Estructura entregada

```
app/
  Http/
    Controllers/Api/ClienteController.php
    Requests/StoreClienteRequest.php
  Models/Cliente.php
database/
  migrations/2025_05_11_000000_create_clientes_table.php
routes/
  api.php
EVA2_APELLIDO.postman_collection.json
README.md
```