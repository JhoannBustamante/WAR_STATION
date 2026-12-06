#!/bin/bash
# ============================================================
#  WAR STATION — Script de instalación automática (Mac/Linux)
#  Requisito: Docker Desktop instalado y corriendo
# ============================================================

set -e

GREEN='\033[0;32m'
CYAN='\033[0;36m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
GRAY='\033[0;37m'
NC='\033[0m'

step()  { echo -e "\n${CYAN}▶  $1${NC}"; }
ok()    { echo -e "   ${GREEN}✔  $1${NC}"; }
fail()  { echo -e "   ${RED}✘  $1${NC}"; exit 1; }

echo ""
echo -e "${YELLOW}============================================${NC}"
echo -e "${YELLOW}   WAR STATION - Instalación automática    ${NC}"
echo -e "${YELLOW}============================================${NC}"

# 1. Verificar Docker
step "Verificando Docker..."
docker --version > /dev/null 2>&1 || fail "Docker no está instalado. Instálalo desde https://www.docker.com/products/docker-desktop"
ok "Docker encontrado: $(docker --version)"

docker info > /dev/null 2>&1 || fail "Docker Desktop no está corriendo. Ábrelo e intenta de nuevo."
ok "Docker está corriendo"

# 2. Crear .env si no existe
step "Configurando archivo de entorno..."
if [ ! -f ".env" ]; then
    cp .env.example .env
    ok ".env creado desde .env.example"
else
    ok ".env ya existe, se mantiene"
fi

# 3. Levantar contenedores
step "Levantando contenedores Docker (esto puede tardar varios minutos la primera vez)..."
docker compose up -d --build || fail "Error al levantar los contenedores"
ok "Contenedores levantados"

# 4. Esperar MySQL
step "Esperando que la base de datos esté lista..."
intentos=0
max=30
until docker compose exec -T mysql mysqladmin ping -h localhost -uwarstation -pwarstation --silent 2>/dev/null; do
    intentos=$((intentos+1))
    if [ $intentos -ge $max ]; then
        fail "MySQL no respondió. Revisa los logs con: docker compose logs mysql"
    fi
    echo -e "   ${GRAY}Esperando MySQL... ($intentos/$max)${NC}"
    sleep 3
done
ok "Base de datos lista"

# 5. Instalar dependencias
step "Instalando dependencias PHP (Composer)..."
docker compose exec -T app composer install --no-dev --no-interaction --optimize-autoloader || fail "Error en Composer"
ok "Dependencias instaladas"

# 6. Generar clave
step "Generando clave de la aplicación..."
docker compose exec -T app php artisan key:generate --force || fail "Error al generar la clave"
ok "Clave generada"

# 7. Migraciones y seeders
step "Creando tablas e insertando datos iniciales..."
docker compose exec -T app php artisan migrate --seed --force || fail "Error en las migraciones"
ok "Base de datos lista"

# 8. Optimizar
step "Optimizando la aplicación..."
docker compose exec -T app php artisan optimize:clear
docker compose exec -T app php artisan config:cache
docker compose exec -T app php artisan route:cache
docker compose exec -T app php artisan view:cache
ok "Aplicación optimizada"

echo ""
echo -e "${GREEN}============================================${NC}"
echo -e "${GREEN}   ✔  Instalación completada con éxito     ${NC}"
echo -e "${GREEN}============================================${NC}"
echo ""
echo -e "  Sistema:      ${CYAN}http://localhost:8080${NC}"
echo -e "  phpMyAdmin:   ${CYAN}http://localhost:8081${NC}"
echo ""
echo "  Usuario administrador:"
echo -e "    Email:      ${YELLOW}admin@warstation.com${NC}"
echo -e "    Contraseña: ${YELLOW}warstation2024${NC}"
echo ""
echo "  Para detener el sistema:"
echo -e "    ${GRAY}docker compose down${NC}"
echo ""
