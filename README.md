# WAR STATION — Sistema de Gestión de Reparaciones

Aplicación web para la gestión de clientes, equipos y órdenes de servicio de la microempresa **WAR STATION**.

---

## Requisito único

**Docker Desktop** instalado y corriendo.
Descárgalo en: https://www.docker.com/products/docker-desktop

No se necesita PHP, Composer, MySQL ni ninguna otra herramienta instalada localmente.

---

## Instalación (una sola vez)

### Windows

1. Abre PowerShell como administrador
2. Navega a la carpeta del proyecto:
   ```powershell
   cd ruta\a\WAR_STATION
   ```
3. Ejecuta el instalador:
   ```powershell
   Set-ExecutionPolicy -Scope Process -ExecutionPolicy Bypass
   .\instalar.ps1
   ```

### Mac / Linux

1. Abre una terminal
2. Navega a la carpeta del proyecto:
   ```bash
   cd ruta/a/WAR_STATION
   ```
3. Ejecuta el instalador:
   ```bash
   chmod +x instalar.sh
   ./instalar.sh
   ```

El script hace todo automáticamente: levanta los contenedores, instala dependencias, crea la base de datos e inserta el usuario administrador.

---

## Acceso al sistema

Una vez instalado, abre el navegador:

| | URL |
|---|---|
| **Sistema** | http://localhost:8080 |
| **Base de datos** | http://localhost:8081 |

**Credenciales del administrador:**
- Email: `admin@warstation.com`
- Contraseña: `warstation2024`

---

## Uso diario

```powershell
# Iniciar el sistema
docker compose up -d

# Detener el sistema
docker compose down
```

---

## Módulos

| Módulo | URL | Acceso |
|--------|-----|--------|
| Consulta pública | `/seguimiento` | Sin login — código de seguimiento |
| Administrador | `/admin/dashboard` | Login requerido |
| Técnico | `/tecnico/dashboard` | Login requerido |

---

## Stack

- PHP 8.2 + Laravel 11
- MySQL 8.0
- Nginx 1.25
- Bootstrap 5.3.3
- Docker Compose

