# WAR STATION — Documento de Diseño Técnico

**Versión:** 1.0  
**Fecha:** Mayo 2026  
**Estado:** Borrador para revisión

---

## Tabla de contenidos

1. [Resumen del sistema](#1-resumen-del-sistema)
2. [Stack tecnológico bloqueado](#2-stack-tecnológico-bloqueado)
3. [Entorno Docker](#3-entorno-docker)
4. [Estructura del proyecto Laravel](#4-estructura-del-proyecto-laravel)
5. [Diseño de base de datos (ERD)](#5-diseño-de-base-de-datos-erd)
6. [Autenticación y autorización](#6-autenticación-y-autorización)
7. [Estructura de rutas](#7-estructura-de-rutas)
8. [Diseño de módulos y capas](#8-diseño-de-módulos-y-capas)
9. [Lógica de negocio clave](#9-lógica-de-negocio-clave)
10. [Manejo de errores](#10-manejo-de-errores)
11. [Decisiones de diseño y trade-offs](#11-decisiones-de-diseño-y-trade-offs)

---

## 1. Resumen del sistema

WAR STATION es una aplicación web MVC construida en Laravel que gestiona el ciclo completo de reparaciones de una microempresa de servicio técnico. Tres actores interactúan con el sistema:

- **Administrador:** control total sobre usuarios, clientes, equipos, órdenes y reportes.
- **Técnico:** acceso restringido a sus órdenes asignadas; puede registrar diagnóstico, repuestos, mano de obra y actualizar estados.
- **Cliente:** consulta pública sin cuenta, usando un código de seguimiento único (`WAR-2026-X7K92M`) para ver el estado de su reparación. No ve costos.

El flujo central es: se crea una orden → se asigna a un técnico → el técnico avanza por estados secuenciales → se calculan costos automáticamente → el cliente puede consultar el estado en cualquier momento.

---

## 2. Stack tecnológico bloqueado

| Capa | Tecnología | Versión |
|---|---|---|
| Lenguaje backend | PHP | 8.3 |
| Framework | Laravel | 11.x |
| Base de datos | MySQL | 8.0 |
| Servidor web | Nginx | 1.25 (alpine) |
| PHP runtime | PHP-FPM | 8.3-fpm-alpine |
| Frontend | Blade + HTML/CSS/JS vanilla | — |
| Orquestación | Docker Compose | v2 |
| Control de versiones | Git / GitHub | — |

**Justificación de versiones:** PHP 8.3 es la versión estable actual con soporte activo hasta noviembre 2027. Laravel 11 requiere mínimo PHP 8.2 y ofrece la estructura más reciente. MySQL 8.0 es la versión estándar de producción. Imágenes alpine reducen el tamaño de los contenedores.

> **No se usa Redis** en la versión inicial. El caché de Laravel se configurará con el driver `file` (suficiente para una microempresa). Redis puede agregarse después si se necesita colas o caché de alto rendimiento.

---

## 3. Entorno Docker

### 3.1 Arquitectura de contenedores

```
┌─────────────────────────────────────────────────────┐
│                   Docker Network: warstation         │
│                                                      │
│  ┌──────────┐    ┌──────────┐    ┌───────────────┐  │
│  │  nginx   │───▶│ app      │───▶│    mysql      │  │
│  │  :80     │    │ php-fpm  │    │   :3306       │  │
│  │  :443    │    │ :9000    │    │               │  │
│  └──────────┘    └──────────┘    └───────────────┘  │
│       ▲                                              │
│  puerto host                                         │
└─────────────────────────────────────────────────────┘
```

### 3.2 Estructura de archivos Docker

```
WAR_STATION/
├── docker/
│   ├── nginx/
│   │   └── default.conf          # configuración nginx para Laravel
│   └── php/
│       └── Dockerfile            # imagen PHP-FPM + extensiones
├── docker-compose.yml
└── .env                          # variables de entorno (no commitear)
```

### 3.3 `docker-compose.yml` completo

```yaml
version: "3.9"

services:
  app:
    build:
      context: .
      dockerfile: docker/php/Dockerfile
    container_name: warstation_app
    restart: unless-stopped
    working_dir: /var/www/html
    volumes:
      - .:/var/www/html
      - /var/www/html/vendor       # evitar que vendor del host sobreescriba el del contenedor
    networks:
      - warstation
    depends_on:
      - mysql
    environment:
      - PHP_OPCACHE_ENABLE=1

  nginx:
    image: nginx:1.25-alpine
    container_name: warstation_nginx
    restart: unless-stopped
    ports:
      - "8080:80"                  # acceder en http://localhost:8080
    volumes:
      - .:/var/www/html
      - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf
    networks:
      - warstation
    depends_on:
      - app

  mysql:
    image: mysql:8.0
    container_name: warstation_mysql
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: warstation
      MYSQL_USER: warstation_user
      MYSQL_PASSWORD: warstation_pass
      MYSQL_ROOT_PASSWORD: root_secret
    ports:
      - "3307:3306"                # 3307 en el host para evitar conflicto con MySQL local
    volumes:
      - mysql_data:/var/lib/mysql
    networks:
      - warstation
    command: --default-authentication-plugin=mysql_native_password

volumes:
  mysql_data:
    driver: local

networks:
  warstation:
    driver: bridge
```

### 3.4 `docker/php/Dockerfile`

```dockerfile
FROM php:8.3-fpm-alpine

# Dependencias del sistema
RUN apk add --no-cache \
    bash \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    zip \
    unzip \
    git \
    oniguruma-dev \
    libxml2-dev \
    icu-dev

# Extensiones PHP requeridas por Laravel
RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    xml \
    intl \
    opcache

# Composer
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Permisos para el usuario www-data
RUN chown -R www-data:www-data /var/www/html

EXPOSE 9000
CMD ["php-fpm"]
```

### 3.5 `docker/nginx/default.conf`

```nginx
server {
    listen 80;
    server_name localhost;
    root /var/www/html/public;
    index index.php index.html;

    # Logs
    access_log /var/log/nginx/warstation_access.log;
    error_log  /var/log/nginx/warstation_error.log;

    # Rutas Laravel: todo pasa por index.php
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # Pasar PHP a php-fpm
    location ~ \.php$ {
        fastcgi_pass   app:9000;
        fastcgi_index  index.php;
        fastcgi_param  SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include        fastcgi_params;
        fastcgi_read_timeout 300;
    }

    # Bloquear acceso a archivos ocultos
    location ~ /\.ht {
        deny all;
    }
}
```

### 3.6 Variables de entorno `.env` (plantilla)

```env
APP_NAME="WAR STATION"
APP_ENV=local
APP_KEY=                          # se genera con artisan
APP_DEBUG=true
APP_URL=http://localhost:8080

DB_CONNECTION=mysql
DB_HOST=mysql                     # nombre del servicio Docker, no localhost
DB_PORT=3306
DB_DATABASE=warstation
DB_USERNAME=warstation_user
DB_PASSWORD=warstation_pass

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

LOG_CHANNEL=daily
LOG_LEVEL=debug
```

> **Importante:** `DB_HOST=mysql` usa el nombre del servicio Docker, no `127.0.0.1`. Desde dentro del contenedor `app`, el host de MySQL es `mysql`.

### 3.7 Comandos de uso diario

```bash
# Primera vez: iniciar todos los contenedores
docker compose up -d

# Instalar dependencias PHP (dentro del contenedor)
docker compose exec app composer install

# Generar clave de aplicación
docker compose exec app php artisan key:generate

# Ejecutar migraciones
docker compose exec app php artisan migrate

# Ejecutar migraciones con seeders
docker compose exec app php artisan migrate --seed

# Acceder a la shell del contenedor
docker compose exec app bash

# Ver logs de la app
docker compose logs app -f

# Detener contenedores
docker compose down

# Detener y eliminar volúmenes (¡borra la base de datos!)
docker compose down -v
```

---

## 4. Estructura del proyecto Laravel

### 4.1 Instalación inicial

```bash
# Crear el proyecto Laravel 11 dentro del contenedor
docker compose exec app composer create-project laravel/laravel . "^11.0"
```

### 4.2 Layout de directorios

```
WAR_STATION/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── UserController.php
│   │   │   │   ├── CustomerController.php
│   │   │   │   ├── EquipmentController.php
│   │   │   │   ├── ServiceOrderController.php
│   │   │   │   ├── DiagnosticController.php
│   │   │   │   ├── RepairController.php
│   │   │   │   ├── PartController.php
│   │   │   │   ├── LaborController.php
│   │   │   │   ├── CostController.php
│   │   │   │   └── ReportController.php
│   │   │   ├── Technician/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── ServiceOrderController.php
│   │   │   │   ├── DiagnosticController.php
│   │   │   │   ├── RepairController.php
│   │   │   │   ├── PartController.php
│   │   │   │   ├── LaborController.php
│   │   │   │   └── CostController.php
│   │   │   └── Public/
│   │   │       └── TrackingController.php
│   │   ├── Middleware/
│   │   │   ├── RoleMiddleware.php        # verifica rol del usuario
│   │   │   └── EnsureOrderBelongsToTechnician.php
│   │   └── Requests/
│   │       ├── Admin/
│   │       │   ├── StoreCustomerRequest.php
│   │       │   ├── StoreEquipmentRequest.php
│   │       │   ├── StoreServiceOrderRequest.php
│   │       │   └── StoreUserRequest.php
│   │       └── Technician/
│   │           ├── StoreDiagnosticRequest.php
│   │           ├── StoreRepairRequest.php
│   │           └── UpdateOrderStatusRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Customer.php
│   │   ├── Equipment.php
│   │   ├── ServiceOrder.php
│   │   ├── OrderStatusHistory.php
│   │   ├── Diagnostic.php
│   │   ├── Repair.php
│   │   ├── Part.php
│   │   ├── OrderPart.php
│   │   ├── Labor.php
│   │   └── Cost.php
│   └── Services/
│       ├── TrackingCodeService.php       # genera código WAR-YYYY-XXXXXX
│       ├── CostCalculatorService.php     # calcula costo total
│       └── OrderStatusService.php        # valida transiciones de estado
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_create_users_table.php
│   │   ├── 2026_01_01_create_customers_table.php
│   │   ├── 2026_01_02_create_equipment_table.php
│   │   ├── 2026_01_03_create_service_orders_table.php
│   │   ├── 2026_01_04_create_order_status_history_table.php
│   │   ├── 2026_01_05_create_diagnostics_table.php
│   │   ├── 2026_01_06_create_repairs_table.php
│   │   ├── 2026_01_07_create_parts_table.php
│   │   ├── 2026_01_08_create_order_parts_table.php
│   │   ├── 2026_01_09_create_labor_table.php
│   │   └── 2026_01_10_create_costs_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── AdminUserSeeder.php           # crea el primer admin
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── admin.blade.php           # layout base para admin
│       │   ├── technician.blade.php      # layout base para técnico
│       │   └── public.blade.php          # layout base público
│       ├── admin/
│       │   ├── dashboard/
│       │   ├── users/
│       │   ├── customers/
│       │   ├── equipment/
│       │   ├── orders/
│       │   ├── diagnostics/
│       │   ├── repairs/
│       │   ├── parts/
│       │   ├── labor/
│       │   ├── costs/
│       │   └── reports/
│       ├── technician/
│       │   ├── dashboard/
│       │   ├── orders/
│       │   ├── diagnostics/
│       │   ├── repairs/
│       │   ├── parts/
│       │   └── labor/
│       └── public/
│           └── tracking/
│               ├── index.blade.php       # formulario de búsqueda
│               └── result.blade.php      # resultado de la consulta
├── routes/
│   ├── web.php                           # rutas web (admin, técnico, público)
│   └── auth.php                          # rutas de login/logout (Breeze)
├── docker/
│   ├── nginx/default.conf
│   └── php/Dockerfile
└── docker-compose.yml
```

---

## 5. Diseño de base de datos (ERD)

### 5.1 Diagrama de relaciones (descripción textual)

```
users ──────────────── tiene un rol (campo role en la misma tabla)
  │
  │ (asignado_a)
  ▼
service_orders ──────── pertenece a un customer
  │                 └── pertenece a un equipment
  │                 └── tiene un technician (FK a users)
  │                 └── tiene un tracking_code (columna)
  │
  ├──── order_status_history (historial de cambios de estado)
  ├──── diagnostics (1:1 con service_order)
  ├──── repairs (1:1 con service_order)
  ├──── order_parts (N:M → parts)
  ├──── labor (1:N con service_order)
  └──── costs (1:1 con service_order, calculado)

customers ──────────── tiene N equipos
equipment ──────────── pertenece a un customer, puede tener N service_orders
parts ───────────────── catálogo de repuestos, referenciado por order_parts
```

### 5.2 Tablas — definición completa

#### `users`
Almacena administradores y técnicos. El cliente NO tiene cuenta.

```sql
CREATE TABLE users (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100)    NOT NULL,
    email           VARCHAR(150)    NOT NULL UNIQUE,
    password        VARCHAR(255)    NOT NULL,
    role            ENUM('admin','technician') NOT NULL DEFAULT 'technician',
    phone           VARCHAR(20)     NULL,
    is_active       TINYINT(1)      NOT NULL DEFAULT 1,
    remember_token  VARCHAR(100)    NULL,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL
);

-- Índices
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_users_is_active ON users(is_active);
```

**Notas:**
- `role` como ENUM en la tabla es suficiente para dos roles fijos. Si en el futuro se requieren permisos granulares, se migra a Spatie sin romper la estructura.
- No hay tabla `roles` separada en esta versión. Decisión justificada en §11.

---

#### `customers`
Clientes de la microempresa (personas o empresas).

```sql
CREATE TABLE customers (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(150)    NOT NULL,
    document_type   ENUM('CC','NIT','CE','PAS','OTRO') NOT NULL DEFAULT 'CC',
    document_number VARCHAR(30)     NOT NULL,
    phone           VARCHAR(20)     NOT NULL,
    email           VARCHAR(150)    NULL,
    address         VARCHAR(255)    NULL,
    notes           TEXT            NULL,
    is_active       TINYINT(1)      NOT NULL DEFAULT 1,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL,

    UNIQUE KEY uq_customers_document (document_type, document_number)
);

CREATE INDEX idx_customers_name ON customers(name);
CREATE INDEX idx_customers_phone ON customers(phone);
```

---

#### `equipment`
Equipos registrados. Cada equipo pertenece a un cliente.

```sql
CREATE TABLE equipment (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id     BIGINT UNSIGNED NOT NULL,
    type            VARCHAR(80)     NOT NULL,  -- ej: "Laptop", "Desktop", "Celular"
    brand           VARCHAR(80)     NOT NULL,
    model           VARCHAR(100)    NOT NULL,
    serial_number   VARCHAR(100)    NULL,
    color           VARCHAR(50)     NULL,
    accessories     TEXT            NULL,       -- lista de accesorios entregados
    notes           TEXT            NULL,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL,

    CONSTRAINT fk_equipment_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE INDEX idx_equipment_customer ON equipment(customer_id);
CREATE INDEX idx_equipment_serial   ON equipment(serial_number);
```

**`ON DELETE RESTRICT`:** no se puede borrar un cliente que tenga equipos. Protege integridad referencial.

---

#### `service_orders`
Tabla central del sistema. Cada orden es una solicitud de reparación.

```sql
CREATE TABLE service_orders (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number    VARCHAR(20)     NOT NULL UNIQUE,  -- ej: SO-2026-00001
    tracking_code   VARCHAR(20)     NOT NULL UNIQUE,  -- ej: WAR-2026-X7K92M
    customer_id     BIGINT UNSIGNED NOT NULL,
    equipment_id    BIGINT UNSIGNED NOT NULL,
    technician_id   BIGINT UNSIGNED NULL,              -- NULL hasta ser asignada
    created_by      BIGINT UNSIGNED NOT NULL,          -- admin que creó la orden
    reported_problem TEXT           NOT NULL,
    status          ENUM(
                        'recibido',
                        'en_diagnostico',
                        'en_reparacion',
                        'esperando_repuesto',
                        'reparado',
                        'listo_para_entrega',
                        'entregado'
                    ) NOT NULL DEFAULT 'recibido',
    estimated_delivery DATE         NULL,
    customer_notes  TEXT            NULL,              -- observaciones visibles al cliente
    internal_notes  TEXT            NULL,              -- notas internas, NO visibles al cliente
    received_at     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    delivered_at    TIMESTAMP       NULL,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL,

    CONSTRAINT fk_so_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_so_equipment
        FOREIGN KEY (equipment_id) REFERENCES equipment(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_so_technician
        FOREIGN KEY (technician_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_so_created_by
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE INDEX idx_so_tracking_code  ON service_orders(tracking_code);
CREATE INDEX idx_so_status         ON service_orders(status);
CREATE INDEX idx_so_customer       ON service_orders(customer_id);
CREATE INDEX idx_so_technician     ON service_orders(technician_id);
CREATE INDEX idx_so_received_at    ON service_orders(received_at);
```

**Campos clave:**
- `order_number`: referencia interna legible (SO-2026-00001).
- `tracking_code`: código que se le da al cliente (WAR-2026-X7K92M). Ambos son únicos pero con propósitos distintos.
- `customer_notes`: lo que el cliente ve en la consulta pública.
- `internal_notes`: solo visible a admin y técnico.

---

#### `order_status_history`
Historial completo de cambios de estado. Permite auditoría.

```sql
CREATE TABLE order_status_history (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_order_id BIGINT UNSIGNED NOT NULL,
    changed_by      BIGINT UNSIGNED NOT NULL,          -- usuario que hizo el cambio
    from_status     ENUM(
                        'recibido','en_diagnostico','en_reparacion',
                        'esperando_repuesto','reparado',
                        'listo_para_entrega','entregado'
                    ) NULL,                            -- NULL en la creación inicial
    to_status       ENUM(
                        'recibido','en_diagnostico','en_reparacion',
                        'esperando_repuesto','reparado',
                        'listo_para_entrega','entregado'
                    ) NOT NULL,
    notes           TEXT            NULL,
    changed_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_osh_order
        FOREIGN KEY (service_order_id) REFERENCES service_orders(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_osh_user
        FOREIGN KEY (changed_by) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE INDEX idx_osh_order ON order_status_history(service_order_id);
```

---

#### `diagnostics`
Diagnóstico técnico de la orden. Relación 1:1 con `service_orders`.

```sql
CREATE TABLE diagnostics (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_order_id BIGINT UNSIGNED NOT NULL UNIQUE,  -- UNIQUE garantiza 1:1
    diagnosed_by    BIGINT UNSIGNED NOT NULL,
    findings        TEXT            NOT NULL,           -- hallazgos técnicos
    recommended_action TEXT         NOT NULL,
    diagnosis_date  DATE            NOT NULL,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL,

    CONSTRAINT fk_diag_order
        FOREIGN KEY (service_order_id) REFERENCES service_orders(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_diag_user
        FOREIGN KEY (diagnosed_by) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);
```

---

#### `repairs`
Registro de la reparación realizada. Relación 1:1 con `service_orders`.

```sql
CREATE TABLE repairs (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_order_id BIGINT UNSIGNED NOT NULL UNIQUE,
    repaired_by     BIGINT UNSIGNED NOT NULL,
    work_performed  TEXT            NOT NULL,           -- descripción del trabajo hecho
    repair_date     DATE            NOT NULL,
    is_successful   TINYINT(1)      NOT NULL DEFAULT 1,
    failure_reason  TEXT            NULL,               -- si no fue exitosa
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL,

    CONSTRAINT fk_repair_order
        FOREIGN KEY (service_order_id) REFERENCES service_orders(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_repair_user
        FOREIGN KEY (repaired_by) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);
```

---

#### `parts`
Catálogo de repuestos disponibles.

```sql
CREATE TABLE parts (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(150)    NOT NULL,
    description     TEXT            NULL,
    unit            VARCHAR(30)     NOT NULL DEFAULT 'unidad',  -- unidad, metro, etc.
    unit_cost       DECIMAL(10,2)   NOT NULL DEFAULT 0.00,      -- costo referencia
    is_active       TINYINT(1)      NOT NULL DEFAULT 1,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL
);

CREATE INDEX idx_parts_name ON parts(name);
```

---

#### `order_parts`
Tabla pivot: repuestos utilizados en una orden de servicio específica.

```sql
CREATE TABLE order_parts (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_order_id BIGINT UNSIGNED NOT NULL,
    part_id         BIGINT UNSIGNED NULL,               -- NULL si es repuesto no catalogado
    part_name       VARCHAR(150)    NOT NULL,            -- nombre en el momento del registro
    quantity        DECIMAL(8,2)    NOT NULL DEFAULT 1,
    unit_cost       DECIMAL(10,2)   NOT NULL,            -- costo real pagado (puede diferir del catálogo)
    subtotal        DECIMAL(10,2)   GENERATED ALWAYS AS (quantity * unit_cost) STORED,
    notes           TEXT            NULL,
    added_by        BIGINT UNSIGNED NOT NULL,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL,

    CONSTRAINT fk_op_order
        FOREIGN KEY (service_order_id) REFERENCES service_orders(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_op_part
        FOREIGN KEY (part_id) REFERENCES parts(id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_op_user
        FOREIGN KEY (added_by) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE INDEX idx_op_order ON order_parts(service_order_id);
```

**Decisión de diseño:** `part_name` se guarda denormalizado en `order_parts` para preservar el nombre histórico aunque el catálogo cambie. `unit_cost` también se guarda al momento del registro.

---

#### `labor`
Mano de obra registrada en una orden. Una orden puede tener múltiples registros de mano de obra.

```sql
CREATE TABLE labor (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_order_id BIGINT UNSIGNED NOT NULL,
    description     VARCHAR(255)    NOT NULL,
    hours           DECIMAL(5,2)    NULL,               -- puede ser NULL si se cobra por tarea
    rate_per_hour   DECIMAL(10,2)   NULL,
    flat_cost       DECIMAL(10,2)   NULL,               -- costo fijo si no se cobra por hora
    subtotal        DECIMAL(10,2)   NOT NULL,            -- calculado por la app, guardado aquí
    performed_by    BIGINT UNSIGNED NOT NULL,
    created_at      TIMESTAMP       NULL,
    updated_at      TIMESTAMP       NULL,

    CONSTRAINT fk_labor_order
        FOREIGN KEY (service_order_id) REFERENCES service_orders(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_labor_user
        FOREIGN KEY (performed_by) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE INDEX idx_labor_order ON labor(service_order_id);
```

**Regla de validación:** o `hours` + `rate_per_hour` tienen valor, o `flat_cost` tiene valor. No pueden estar ambos a NULL. Esta regla la aplica el Form Request de Laravel.

---

#### `costs`
Resumen de costos de la orden. Relación 1:1 con `service_orders`. Se recalcula cada vez que se agrega/edita un repuesto o mano de obra.

```sql
CREATE TABLE costs (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_order_id    BIGINT UNSIGNED NOT NULL UNIQUE,
    parts_total         DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    labor_total         DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    other_costs         DECIMAL(10,2)   NOT NULL DEFAULT 0.00,  -- gastos varios
    other_costs_detail  TEXT            NULL,
    total               DECIMAL(10,2)   NOT NULL DEFAULT 0.00,  -- calculado por la app
    calculated_at       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at          TIMESTAMP       NULL,
    updated_at          TIMESTAMP       NULL,

    CONSTRAINT fk_costs_order
        FOREIGN KEY (service_order_id) REFERENCES service_orders(id)
        ON UPDATE CASCADE ON DELETE CASCADE
);
```

**Cálculo automático:** `total = parts_total + labor_total + other_costs`. El registro se crea automáticamente cuando se crea la orden (con todos los valores en 0) y se actualiza vía `CostCalculatorService` cada vez que se modifica un `order_part` o `labor`.

---

### 5.3 Resumen de relaciones

| Tabla origen | Cardinalidad | Tabla destino | Via |
|---|---|---|---|
| customers | 1:N | equipment | equipment.customer_id |
| customers | 1:N | service_orders | service_orders.customer_id |
| equipment | 1:N | service_orders | service_orders.equipment_id |
| users | 1:N | service_orders | service_orders.technician_id |
| users | 1:N | service_orders | service_orders.created_by |
| service_orders | 1:N | order_status_history | order_status_history.service_order_id |
| service_orders | 1:1 | diagnostics | diagnostics.service_order_id |
| service_orders | 1:1 | repairs | repairs.service_order_id |
| service_orders | 1:N | order_parts | order_parts.service_order_id |
| service_orders | 1:N | labor | labor.service_order_id |
| service_orders | 1:1 | costs | costs.service_order_id |
| parts | 1:N | order_parts | order_parts.part_id |

---

## 6. Autenticación y autorización

### 6.1 Paquete de autenticación: Laravel Breeze

**Decisión:** Se usa **Laravel Breeze** (no Jetstream).

**Justificación:** Jetstream incluye gestión de equipos, 2FA, perfil de usuario con foto y otras funcionalidades que WAR STATION no necesita. Breeze es más ligero, genera vistas Blade que el desarrollador puede modificar fácilmente, y se integra en minutos. Para una aplicación de roles simples (admin/técnico), Breeze es suficiente.

```bash
# Instalar Breeze dentro del contenedor
docker compose exec app composer require laravel/breeze --dev
docker compose exec app php artisan breeze:install blade
docker compose exec app php artisan migrate
```

Breeze genera las rutas de login, logout y registro en `routes/auth.php`. El registro público se **deshabilitará** (solo el admin crea usuarios).

### 6.2 Sistema de roles: ENUM en tabla `users` (sin Spatie)

**Decisión:** Rol como columna ENUM en `users`, con middleware personalizado. No se usa Spatie Laravel-Permission.

**Justificación:** Spatie está diseñado para sistemas con docenas de permisos granulares y roles dinámicos. WAR STATION tiene exactamente dos roles con permisos fijos y predecibles. Agregar Spatie añadiría cinco tablas adicionales y complejidad innecesaria. Si los requisitos crecen, la migración a Spatie es sencilla.

### 6.3 `RoleMiddleware`

```php
// app/Http/Middleware/RoleMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user() || !in_array($request->user()->role, $roles)) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}
```

**Registro en `bootstrap/app.php` (Laravel 11):**

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ]);
})
```

**Uso en rutas:**

```php
Route::middleware(['auth', 'role:admin'])->group(function () {
    // rutas de admin
});

Route::middleware(['auth', 'role:admin,technician'])->group(function () {
    // rutas compartidas
});
```

### 6.4 Protección adicional a nivel de orden para técnicos

El middleware `EnsureOrderBelongsToTechnician` verifica que el técnico autenticado solo acceda a órdenes que le fueron asignadas:

```php
// app/Http/Middleware/EnsureOrderBelongsToTechnician.php

public function handle(Request $request, Closure $next): Response
{
    $order = $request->route('order'); // Model binding
    $user  = $request->user();

    if ($user->role === 'technician' && $order->technician_id !== $user->id) {
        abort(403, 'Esta orden no te está asignada.');
    }

    return $next($request);
}
```

### 6.5 Deshabilitar el registro público

En `routes/auth.php` (generado por Breeze), eliminar o comentar:

```php
// Eliminar estas líneas para deshabilitar el registro público:
// Route::get('register', [RegisteredUserController::class, 'create'])...
// Route::post('register', [RegisteredUserController::class, 'store'])...
```

### 6.6 Redirección post-login por rol

En `app/Http/Controllers/Auth/AuthenticatedSessionController.php` (generado por Breeze), modificar el método `store`:

```php
// Después de autenticar, redirigir según rol
$user = $request->user();
return match($user->role) {
    'admin'       => redirect()->route('admin.dashboard'),
    'technician'  => redirect()->route('technician.dashboard'),
    default       => redirect('/'),
};
```

---

## 7. Estructura de rutas

Todas las rutas se definen en `routes/web.php`.

```php
<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Technician;
use App\Http\Controllers\Public\TrackingController;

/*
|--------------------------------------------------------------------------
| Ruta pública — Consulta de estado sin autenticación
|--------------------------------------------------------------------------
*/
Route::prefix('seguimiento')->name('tracking.')->group(function () {
    Route::get('/',          [TrackingController::class, 'index'])->name('index');
    Route::post('/buscar',   [TrackingController::class, 'search'])->name('search');
    Route::get('/{code}',    [TrackingController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Rutas del Administrador
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Usuarios (solo admin puede gestionar)
    Route::resource('usuarios', Admin\UserController::class)->except(['show']);

    // Clientes
    Route::resource('clientes', Admin\CustomerController::class);
    Route::get('clientes/{customer}/historial',
        [Admin\CustomerController::class, 'history'])->name('clientes.history');

    // Equipos
    Route::resource('equipos', Admin\EquipmentController::class);

    // Órdenes de servicio
    Route::resource('ordenes', Admin\ServiceOrderController::class);
    Route::patch('ordenes/{order}/asignar',
        [Admin\ServiceOrderController::class, 'assign'])->name('ordenes.assign');
    Route::patch('ordenes/{order}/estado',
        [Admin\ServiceOrderController::class, 'updateStatus'])->name('ordenes.status');

    // Diagnósticos (dentro del contexto de una orden)
    Route::resource('ordenes.diagnostico', Admin\DiagnosticController::class)
        ->shallow()->only(['create', 'store', 'show', 'edit', 'update']);

    // Reparaciones
    Route::resource('ordenes.reparacion', Admin\RepairController::class)
        ->shallow()->only(['create', 'store', 'show', 'edit', 'update']);

    // Repuestos utilizados en una orden
    Route::resource('ordenes.repuestos', Admin\PartController::class)
        ->shallow()->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    // Mano de obra
    Route::resource('ordenes.manoobra', Admin\LaborController::class)
        ->shallow()->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    // Costos (calculados, el admin puede editar otros_costos)
    Route::get('ordenes/{order}/costos',
        [Admin\CostController::class, 'show'])->name('ordenes.costos.show');
    Route::patch('ordenes/{order}/costos',
        [Admin\CostController::class, 'update'])->name('ordenes.costos.update');

    // Catálogo de repuestos
    Route::resource('catalogo-repuestos', Admin\PartCatalogController::class);

    // Reportes
    Route::prefix('reportes')->name('reportes.')->group(function () {
        Route::get('/',             [Admin\ReportController::class, 'index'])->name('index');
        Route::get('/ordenes',      [Admin\ReportController::class, 'orders'])->name('orders');
        Route::get('/tecnicos',     [Admin\ReportController::class, 'technicians'])->name('technicians');
    });
});

/*
|--------------------------------------------------------------------------
| Rutas del Técnico
|--------------------------------------------------------------------------
*/
Route::prefix('tecnico')
    ->name('technician.')
    ->middleware(['auth', 'role:technician'])
    ->group(function () {

    // Dashboard: lista de órdenes asignadas
    Route::get('/dashboard', [Technician\DashboardController::class, 'index'])->name('dashboard');

    // Órdenes (solo las del técnico autenticado)
    Route::resource('ordenes', Technician\ServiceOrderController::class)
        ->only(['index', 'show']);

    // Rutas que requieren verificación de que la orden pertenece al técnico
    Route::middleware('order.owner')->group(function () {

        // Diagnóstico
        Route::resource('ordenes.diagnostico', Technician\DiagnosticController::class)
            ->shallow()->only(['create', 'store', 'show', 'edit', 'update']);

        // Reparación
        Route::resource('ordenes.reparacion', Technician\RepairController::class)
            ->shallow()->only(['create', 'store', 'show', 'edit', 'update']);

        // Repuestos
        Route::resource('ordenes.repuestos', Technician\PartController::class)
            ->shallow()->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        // Mano de obra
        Route::resource('ordenes.manoobra', Technician\LaborController::class)
            ->shallow()->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        // Actualizar estado
        Route::patch('ordenes/{order}/estado',
            [Technician\ServiceOrderController::class, 'updateStatus'])->name('ordenes.status');

        // Ver costos (solo lectura)
        Route::get('ordenes/{order}/costos',
            [Technician\CostController::class, 'show'])->name('ordenes.costos.show');
    });
});
```

**Notas de diseño de rutas:**
- Se usa `resource` donde aplica para mantener convención REST.
- El prefijo de URL (`/admin`, `/tecnico`) separa visualmente los módulos.
- El naming convencional (`admin.ordenes.show`) facilita `route()` en Blade.
- Las rutas del técnico con `middleware('order.owner')` previenen acceso cruzado entre técnicos.

---

## 8. Diseño de módulos y capas

### 8.1 Flujo de una petición

```
Navegador → Nginx → PHP-FPM → Laravel Router
                              → Middleware (auth, role, order.owner)
                              → Form Request (validación)
                              → Controller
                                → Service (lógica de negocio)
                                → Model / Eloquent
                                → DB (MySQL)
                              → View (Blade)
                              → Respuesta HTML
```

### 8.2 Modelos Eloquent y relaciones

```php
// app/Models/ServiceOrder.php (fragmento)

class ServiceOrder extends Model
{
    protected $fillable = [
        'order_number', 'tracking_code', 'customer_id', 'equipment_id',
        'technician_id', 'created_by', 'reported_problem', 'status',
        'estimated_delivery', 'customer_notes', 'internal_notes',
    ];

    protected $casts = [
        'estimated_delivery' => 'date',
        'received_at'        => 'datetime',
        'delivered_at'       => 'datetime',
    ];

    // Relaciones
    public function customer()     { return $this->belongsTo(Customer::class); }
    public function equipment()    { return $this->belongsTo(Equipment::class); }
    public function technician()   { return $this->belongsTo(User::class, 'technician_id'); }
    public function creator()      { return $this->belongsTo(User::class, 'created_by'); }
    public function statusHistory(){ return $this->hasMany(OrderStatusHistory::class); }
    public function diagnostic()   { return $this->hasOne(Diagnostic::class); }
    public function repair()       { return $this->hasOne(Repair::class); }
    public function orderParts()   { return $this->hasMany(OrderPart::class); }
    public function labor()        { return $this->hasMany(Labor::class); }
    public function cost()         { return $this->hasOne(Cost::class); }
}
```

### 8.3 Servicios de negocio

**`TrackingCodeService`**: genera el código WAR-YYYY-XXXXXX

```php
// app/Services/TrackingCodeService.php

class TrackingCodeService
{
    /**
     * Genera un código único con formato WAR-YYYY-XXXXXX
     * Garantiza unicidad consultando la BD.
     */
    public function generate(): string
    {
        do {
            $year = now()->year;
            $random = strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6));
            $code = "WAR-{$year}-{$random}";
        } while (ServiceOrder::where('tracking_code', $code)->exists());

        return $code;
    }
}
```

**`OrderStatusService`**: valida transiciones de estado

```php
// app/Services/OrderStatusService.php

class OrderStatusService
{
    // Mapa de transiciones válidas
    private const TRANSITIONS = [
        'recibido'           => ['en_diagnostico'],
        'en_diagnostico'     => ['en_reparacion', 'esperando_repuesto'],
        'en_reparacion'      => ['esperando_repuesto', 'reparado'],
        'esperando_repuesto' => ['en_reparacion'],
        'reparado'           => ['listo_para_entrega'],
        'listo_para_entrega' => ['entregado'],
        'entregado'          => [],  // estado final
    ];

    public function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::TRANSITIONS[$from] ?? []);
    }

    public function transition(ServiceOrder $order, string $toStatus, User $changedBy, ?string $notes = null): void
    {
        if (!$this->canTransition($order->status, $toStatus)) {
            throw new \InvalidArgumentException(
                "Transición inválida: de '{$order->status}' a '{$toStatus}'."
            );
        }

        DB::transaction(function () use ($order, $toStatus, $changedBy, $notes) {
            $fromStatus = $order->status;

            $order->update([
                'status'       => $toStatus,
                'delivered_at' => $toStatus === 'entregado' ? now() : $order->delivered_at,
            ]);

            OrderStatusHistory::create([
                'service_order_id' => $order->id,
                'changed_by'       => $changedBy->id,
                'from_status'      => $fromStatus,
                'to_status'        => $toStatus,
                'notes'            => $notes,
                'changed_at'       => now(),
            ]);
        });
    }
}
```

**`CostCalculatorService`**: recalcula costos cuando cambian repuestos o mano de obra

```php
// app/Services/CostCalculatorService.php

class CostCalculatorService
{
    public function recalculate(ServiceOrder $order): void
    {
        $partsTotal = $order->orderParts()->sum('subtotal');
        $laborTotal = $order->labor()->sum('subtotal');

        $cost = $order->cost ?? new Cost(['service_order_id' => $order->id, 'other_costs' => 0]);
        $cost->parts_total = $partsTotal;
        $cost->labor_total = $laborTotal;
        $cost->total       = $partsTotal + $laborTotal + ($cost->other_costs ?? 0);
        $cost->save();
    }
}
```

Este servicio se llama desde los controllers de `OrderPart` y `Labor` después de cada operación de creación, actualización o eliminación.

---

## 9. Lógica de negocio clave

### 9.1 Generación de `order_number` y `tracking_code`

Cuando se crea una orden de servicio, el `Admin\ServiceOrderController@store` debe:
1. Llamar a `TrackingCodeService::generate()` para obtener el `tracking_code`.
2. Generar el `order_number` como `SO-{year}-{id_padded}`. Como el `id` no existe hasta después del `INSERT`, la secuencia correcta es: insertar primero con un `order_number` temporal, luego actualizar con el ID real. Alternativa más simple: usar un counter en una tabla `settings` o formatear con el `id` recién creado usando un evento `created` del modelo.

**Implementación recomendada con evento Eloquent:**

```php
// En ServiceOrder::boot() o usando un Observer

protected static function booted(): void
{
    static::created(function (ServiceOrder $order) {
        $order->updateQuietly([
            'order_number' => 'SO-' . now()->year . '-' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
        ]);

        // Crear registro de costos vacío
        Cost::create(['service_order_id' => $order->id]);

        // Registrar estado inicial en historial
        OrderStatusHistory::create([
            'service_order_id' => $order->id,
            'changed_by'       => $order->created_by,
            'from_status'      => null,
            'to_status'        => 'recibido',
            'changed_at'       => now(),
        ]);
    });
}
```

### 9.2 Control de acceso en la consulta pública

`TrackingController@show` recibe el código, busca la orden, y construye un DTO (o array) con **solo los campos permitidos** antes de pasarlo a la vista:

```php
public function show(string $code): View
{
    $order = ServiceOrder::where('tracking_code', $code)
        ->with(['customer', 'equipment', 'statusHistory'])
        ->firstOrFail();

    // Construir solo la información pública — nunca pasar $order directamente a la vista
    $publicData = [
        'order_number'      => $order->order_number,
        'tracking_code'     => $order->tracking_code,
        'equipment_type'    => $order->equipment->type,
        'equipment_brand'   => $order->equipment->brand,
        'equipment_model'   => $order->equipment->model,
        'reported_problem'  => $order->reported_problem,
        'status'            => $order->status,
        'customer_notes'    => $order->customer_notes,
        'estimated_delivery'=> $order->estimated_delivery?->format('d/m/Y'),
        'status_history'    => $order->statusHistory
                                ->map(fn($h) => [
                                    'to_status'  => $h->to_status,
                                    'changed_at' => $h->changed_at->format('d/m/Y H:i'),
                                ]),
    ];

    return view('public.tracking.result', compact('publicData'));
}
```

Los campos `internal_notes`, `costs`, `order_parts`, `labor`, y cualquier dato financiero nunca se incluyen en `$publicData`.

### 9.3 Restricción de acceso a costos

Los controllers de costos (`Admin\CostController`, `Technician\CostController`) están protegidos por `role:admin,technician`. La vista pública no tiene ninguna ruta hacia costos. Se aplica defensa en profundidad:
1. Rutas separadas bajo prefijos `/admin` y `/tecnico`.
2. Middleware de rol.
3. El controller de tracking construye datos manualmente (no expone el modelo).

---

## 10. Manejo de errores

### 10.1 Tabla de errores por operación

| Operación | Falla posible | Tipo | Respuesta al usuario | Log |
|---|---|---|---|---|
| Buscar por código de seguimiento | Código no existe | Recuperable | Vista con mensaje "Código no encontrado" | No (esperado) |
| Cambiar estado de orden | Transición inválida | Recuperable | Redirect con error en sesión flash | Sí (warning) |
| Guardar repuesto | Falla de BD | Fatal | Página de error 500 | Sí (error) |
| Login | Credenciales incorrectas | Recuperable | Formulario con error (Breeze default) | No |
| Acceso sin permiso | 403 Forbidden | Recuperable | Vista 403 personalizada | Sí (warning) |
| Registro de costo | División por cero | No aplica (no hay división) | — | — |
| Crear orden | customer_id inválido | Recuperable | Validación Form Request, 422 | No |
| Docker: BD no disponible | PDOException | Fatal | Página 500 genérica | Sí (critical) |

### 10.2 Validación de Form Requests

Cada formulario tiene su propio Form Request. Ejemplo:

```php
// app/Http/Requests/Admin/StoreServiceOrderRequest.php

class StoreServiceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'customer_id'       => ['required', 'integer', 'exists:customers,id'],
            'equipment_id'      => ['required', 'integer', 'exists:equipment,id'],
            'technician_id'     => ['nullable', 'integer', 'exists:users,id',
                                    Rule::where('role', 'technician')],
            'reported_problem'  => ['required', 'string', 'min:10', 'max:1000'],
            'estimated_delivery'=> ['nullable', 'date', 'after:today'],
            'customer_notes'    => ['nullable', 'string', 'max:2000'],
            'internal_notes'    => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.exists'      => 'El cliente seleccionado no existe.',
            'equipment_id.exists'     => 'El equipo seleccionado no existe.',
            'reported_problem.min'    => 'Describe el problema con al menos 10 caracteres.',
            'estimated_delivery.after'=> 'La fecha estimada debe ser posterior a hoy.',
        ];
    }
}
```

Cuando la validación falla, Laravel redirige automáticamente con los errores en la sesión. Las vistas Blade los muestran con `@error('campo')`.

### 10.3 Vistas de error personalizadas

Crear `resources/views/errors/403.blade.php`, `404.blade.php` y `500.blade.php` usando el layout `public.blade.php` para mantener consistencia visual.

---

## 11. Decisiones de diseño y trade-offs

### D1: ENUM en `users.role` vs tabla `roles` separada

**Decisión:** ENUM.

**Trade-off:** Simple, sin joins, sin dependencias. Si el negocio necesita un tercer rol en el futuro, se requiere una migración `ALTER TABLE`. Con Spatie habría más flexibilidad pero también más complejidad desde el inicio. Para dos roles fijos, ENUM es la decisión correcta.

---

### D2: `order_number` vs `tracking_code` — dos identificadores

**Decisión:** Mantener ambos.

**Justificación:** `order_number` (SO-2026-00001) es el identificador operativo interno, secuencial y legible para el taller. `tracking_code` (WAR-2026-X7K92M) es el identificador público, no predecible (evita enumeración de órdenes por clientes). Combinarlos en uno solo obligaría a exponer el ID secuencial al público, lo cual es un riesgo de privacidad.

---

### D3: Diagnóstico y reparación como tablas separadas (1:1) vs columnas en `service_orders`

**Decisión:** Tablas separadas.

**Justificación:** El diagnóstico y la reparación tienen campos propios, fechas propias, y son registrados por personas posiblemente distintas (admin diagnostica, técnico repara, o viceversa). Meterlos como columnas en `service_orders` crearía una tabla con 25+ columnas, muchas nulas. Dos tablas 1:1 mantienen el diseño limpio.

---

### D4: Cálculo de costos — columna generada vs cálculo en la app

**Decisión:** `subtotal` en `order_parts` como columna generada en MySQL; `total` en `costs` calculado por `CostCalculatorService` y persistido.

**Justificación:** La columna generada (`GENERATED ALWAYS AS`) en `order_parts` garantiza consistencia matemática sin código adicional. El `total` en `costs` se guarda (no se calcula al vuelo en la query) para:
1. Rendimiento: no recalcular en cada consulta de listado.
2. Historial: si los precios de repuestos cambian, el costo registrado en la orden permanece.

---

### D5: Sin API REST en esta versión

**Decisión:** Solo rutas `web` con respuestas Blade. No hay API JSON.

**Justificación:** No hay cliente móvil nativo ni SPA. Toda la interacción es servidor → HTML → navegador. Agregar una API paralela duplicaría el trabajo sin beneficio actual. Si en el futuro se necesita una app móvil, se puede agregar un prefijo `/api` con sus propios controllers.

---

### D6: Sin Redis en la versión inicial

**Decisión:** Driver `file` para caché y sesiones.

**Justificación:** El volumen de usuarios es bajo (una microempresa). Redis agrega un cuarto contenedor, complejidad de configuración y potencial de pérdida de sesiones si no se persiste. Para producción, si el tráfico crece, se agrega Redis con un cambio de `.env`.

---

### D7: Soft Deletes

**Decisión:** No usar `SoftDeletes` en esta versión.

**Justificación:** La aplicación usa `is_active` en `users`, `customers` y `parts` para "desactivar" sin borrar. Las órdenes nunca se borran (historial). Los equipos se protegen con `ON DELETE RESTRICT`. Soft Deletes de Eloquent añade complejidad a las queries sin alinearse con el modelo mental del negocio (se desactiva, no se borra).

---

### D8: Vistas Blade sin framework CSS externo inicialmente

**Decisión:** CSS propio o Bootstrap CDN. No Tailwind en esta versión.

**Justificación:** Tailwind requiere un pipeline de compilación (Node.js, Vite). Aunque Laravel 11 incluye Vite, agregarlo al Dockerfile complica el entorno Docker sin que el desarrollador haya declarado experiencia con él. Bootstrap CDN no requiere compilación. Si el desarrollador prefiere Tailwind, puede configurarse agregando Node al `Dockerfile`.

> **Punto de decisión para el desarrollador:** ¿Preferís Bootstrap CDN (simple, sin build) o Tailwind CSS (requiere agregar Node.js al contenedor)? La elección afecta el `Dockerfile`.

---

## Apéndice A: Orden de implementación sugerida

1. Levantar Docker y crear el proyecto Laravel.
2. Configurar autenticación con Breeze.
3. Implementar `RoleMiddleware` y deshabilitar registro público.
4. Migraciones en orden (respetar dependencias de FK).
5. Seeders: primer admin.
6. Módulo de clientes (CRUD básico para admin).
7. Módulo de equipos.
8. Módulo de órdenes (crear, listar, ver).
9. `TrackingCodeService` y consulta pública.
10. Asignación de técnicos y cambio de estado.
11. Diagnóstico y reparación.
12. Repuestos y mano de obra.
13. `CostCalculatorService` y vista de costos.
14. Reportes.
15. Ajustes de UI/UX y responsividad.

---

## Apéndice B: Checklist previo a la implementación

- [ ] Confirmar elección de CSS: Bootstrap CDN vs Tailwind (ver D8).
- [ ] Confirmar que el puerto `8080` del host está disponible.
- [ ] Confirmar que el puerto `3307` del host está disponible (MySQL mapeado).
- [ ] Crear `.env` a partir de la plantilla de §3.6 antes de `docker compose up`.
- [ ] Nunca commitear `.env` al repositorio (verificar `.gitignore`).
