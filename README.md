# WAR STATION — Sistema de Gestión de Reparaciones

Aplicación web para la gestión de clientes, equipos y órdenes de servicio de la microempresa **WAR STATION**. Permite llevar el seguimiento completo de las reparaciones, desde la recepción del equipo hasta la entrega al cliente, incluyendo control de costos (repuestos, mano de obra) y consulta pública del estado mediante un código de seguimiento único.

---

## Requisitos

- **Docker Desktop** para Windows, Mac o Linux
- No se necesita PHP, Composer ni MySQL instalados localmente

---

## Inicio rápido

```bash
# 1. Clona el repositorio
git clone <URL_DEL_REPOSITORIO>
cd WAR_STATION

# 2. Copia el archivo de entorno
cp .env.example .env

# 3. Levanta los contenedores
docker compose up -d

# 4. Instala las dependencias PHP (dentro del contenedor)
docker compose exec app composer install

# 5. Genera la clave de la aplicación
docker compose exec app php artisan key:generate

# 6. Ejecuta las migraciones y los seeders
docker compose exec app php artisan migrate --seed

# 7. Abre el navegador
http://localhost:8080
```

**Credenciales del administrador:**
- Email: `admin@warstation.com`
- Contraseña: `warstation2024`

---

## Comandos de uso diario

```bash
# Ver los contenedores en ejecución
docker compose ps

# Ver logs de la aplicación
docker compose logs app -f

# Acceder al shell del contenedor
docker compose exec app bash

# Ejecutar migraciones
docker compose exec app php artisan migrate

# Ejecutar seeders
docker compose exec app php artisan db:seed

# Limpiar caché de rutas/configuración
docker compose exec app php artisan optimize:clear

# Detener los contenedores
docker compose down

# Detener y eliminar volúmenes (¡borra la base de datos!)
docker compose down -v
```

---

## PhpMyAdmin

Accede a PhpMyAdmin en: **http://localhost:8081**

| Campo | Valor |
|-------|-------|
| Servidor | mysql |
| Usuario | root |
| Contraseña | root_secret |

O con el usuario de la aplicación:

| Campo | Valor |
|-------|-------|
| Usuario | warstation |
| Contraseña | warstation |
| Base de datos | warstation |

---

## Módulos del sistema

| Módulo | URL | Descripción |
|--------|-----|-------------|
| Consulta pública | `/seguimiento` | Consultar estado de reparación con código |
| Admin | `/admin/dashboard` | Panel completo del administrador |
| Técnico | `/tecnico/dashboard` | Panel del técnico con sus órdenes |

---

## Stack tecnológico

- **Backend:** PHP 8.2 + Laravel 11
- **Base de datos:** MySQL 8.0
- **Servidor web:** Nginx 1.25
- **Frontend:** Bootstrap 5.3.3 (CDN)
- **Orquestación:** Docker Compose
