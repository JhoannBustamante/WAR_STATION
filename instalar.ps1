# ============================================================
#  WAR STATION — Script de instalación automática (Windows)
#  Requisito: Docker Desktop instalado y corriendo
# ============================================================

$ErrorActionPreference = "Stop"

function Write-Step($msg) {
    Write-Host ""
    Write-Host "▶  $msg" -ForegroundColor Cyan
}

function Write-OK($msg) {
    Write-Host "   ✔  $msg" -ForegroundColor Green
}

function Write-Fail($msg) {
    Write-Host "   ✘  $msg" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "============================================" -ForegroundColor Yellow
Write-Host "   WAR STATION - Instalación automática    " -ForegroundColor Yellow
Write-Host "============================================" -ForegroundColor Yellow

# 1. Verificar Docker
Write-Step "Verificando Docker..."
try {
    $dockerVersion = docker --version 2>&1
    Write-OK "Docker encontrado: $dockerVersion"
} catch {
    Write-Fail "Docker no está instalado o no está corriendo. Instala Docker Desktop desde https://www.docker.com/products/docker-desktop"
}

# 2. Verificar que Docker esté corriendo
try {
    docker info 2>&1 | Out-Null
    Write-OK "Docker está corriendo"
} catch {
    Write-Fail "Docker Desktop no está corriendo. Ábrelo e intenta de nuevo."
}

# 3. Crear .env si no existe
Write-Step "Configurando archivo de entorno..."
if (-Not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
    Write-OK ".env creado desde .env.example"
} else {
    Write-OK ".env ya existe, se mantiene"
}

# 4. Levantar contenedores
Write-Step "Levantando contenedores Docker (esto puede tardar varios minutos la primera vez)..."
docker compose up -d --build
if ($LASTEXITCODE -ne 0) { Write-Fail "Error al levantar los contenedores" }
Write-OK "Contenedores levantados"

# 5. Esperar a que MySQL esté listo
Write-Step "Esperando que la base de datos esté lista..."
$intentos = 0
$maxIntentos = 30
do {
    Start-Sleep -Seconds 3
    $intentos++
    $resultado = docker compose exec -T mysql mysqladmin ping -h localhost -uwarstation -pwarstation 2>&1
    $listo = $resultado -match "mysqld is alive"
    if (-Not $listo -and $intentos -lt $maxIntentos) {
        Write-Host "   Esperando MySQL... ($intentos/$maxIntentos)" -ForegroundColor Gray
    }
} while (-Not $listo -and $intentos -lt $maxIntentos)

if (-Not $listo) { Write-Fail "MySQL no respondió a tiempo. Revisa los logs con: docker compose logs mysql" }
Write-OK "Base de datos lista"

# 6. Instalar dependencias PHP
Write-Step "Instalando dependencias PHP (Composer)..."
docker compose exec -T app composer install --no-dev --no-interaction --optimize-autoloader
if ($LASTEXITCODE -ne 0) { Write-Fail "Error al instalar dependencias con Composer" }
Write-OK "Dependencias instaladas"

# 7. Generar clave de aplicación
Write-Step "Generando clave de la aplicación..."
docker compose exec -T app php artisan key:generate --force
if ($LASTEXITCODE -ne 0) { Write-Fail "Error al generar la clave" }
Write-OK "Clave generada"

# 8. Ejecutar migraciones y seeders
Write-Step "Creando tablas e insertando datos iniciales..."
docker compose exec -T app php artisan migrate --seed --force
if ($LASTEXITCODE -ne 0) { Write-Fail "Error al ejecutar las migraciones" }
Write-OK "Base de datos lista"

# 9. Limpiar y optimizar caché
Write-Step "Optimizando la aplicación..."
docker compose exec -T app php artisan optimize:clear
docker compose exec -T app php artisan config:cache
docker compose exec -T app php artisan route:cache
docker compose exec -T app php artisan view:cache
Write-OK "Aplicación optimizada"

# 10. Listo
Write-Host ""
Write-Host "============================================" -ForegroundColor Green
Write-Host "   ✔  Instalación completada con éxito     " -ForegroundColor Green
Write-Host "============================================" -ForegroundColor Green
Write-Host ""
Write-Host "  Sistema:      http://localhost:8080" -ForegroundColor White
Write-Host "  phpMyAdmin:   http://localhost:8081" -ForegroundColor White
Write-Host ""
Write-Host "  Usuario administrador:" -ForegroundColor White
Write-Host "    Email:      admin@warstation.com" -ForegroundColor Yellow
Write-Host "    Contraseña: warstation2024" -ForegroundColor Yellow
Write-Host ""
Write-Host "  Para detener el sistema:" -ForegroundColor White
Write-Host "    docker compose down" -ForegroundColor Gray
Write-Host ""
