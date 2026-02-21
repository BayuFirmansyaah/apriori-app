#!/bin/bash

# ============================================
#  Apriori App — Start Script
#  Menjalankan Laravel (frontend) & Python FastAPI (backend)
# ============================================

ROOT_DIR="$(cd "$(dirname "$0")" && pwd)"
FRONT_DIR="$ROOT_DIR/frontapp"
BACK_DIR="$ROOT_DIR/backapp"

# Warna output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

printf "${BLUE}╔══════════════════════════════════════════╗${NC}\n"
printf "${BLUE}║     🛒 Apriori App — Market Basket       ║${NC}\n"
printf "${BLUE}╚══════════════════════════════════════════╝${NC}\n"
printf "\n"

# ---------- Fungsi cleanup ----------
cleanup() {
    printf "\n"
    printf "${YELLOW}⏹  Menghentikan semua service...${NC}\n"
    
    if [ ! -z "$LARAVEL_PID" ]; then
        kill $LARAVEL_PID 2>/dev/null
        printf "${RED}   ✗ Laravel stopped (PID: $LARAVEL_PID)${NC}\n"
    fi
    if [ ! -z "$PYTHON_PID" ]; then
        kill $PYTHON_PID 2>/dev/null
        printf "${RED}   ✗ Python stopped (PID: $PYTHON_PID)${NC}\n"
    fi
    
    printf "${GREEN}👋 Selesai. Sampai jumpa!${NC}\n"
    exit 0
}

trap cleanup SIGINT SIGTERM

# ---------- Cek dependensi ----------
printf "${YELLOW}🔍 Mengecek dependensi...${NC}\n"

if ! command -v php &> /dev/null; then
    printf "${RED}✗ PHP tidak ditemukan. Install PHP terlebih dahulu.${NC}\n"
    exit 1
fi

if ! command -v python3 &> /dev/null; then
    printf "${RED}✗ Python3 tidak ditemukan. Install Python3 terlebih dahulu.${NC}\n"
    exit 1
fi

if ! command -v composer &> /dev/null; then
    printf "${RED}✗ Composer tidak ditemukan. Install Composer terlebih dahulu.${NC}\n"
    exit 1
fi

PHP_VER=$(php -r 'echo PHP_VERSION;')
PY_VER=$(python3 --version 2>&1 | awk '{print $2}')
COMP_VER=$(composer --version 2>/dev/null | awk '{print $3}' | head -1)

printf "${GREEN}   ✓ PHP $PHP_VER${NC}\n"
printf "${GREEN}   ✓ Python $PY_VER${NC}\n"
printf "${GREEN}   ✓ Composer $COMP_VER${NC}\n"
printf "\n"

# ---------- Setup Laravel ----------
printf "${BLUE}📦 [1/4] Setup Laravel...${NC}\n"

cd "$FRONT_DIR"

if [ ! -d "vendor" ]; then
    printf "${YELLOW}   Installing composer dependencies...${NC}\n"
    composer install --quiet
fi

if [ ! -f ".env" ]; then
    printf "${YELLOW}   Membuat .env dari .env.example...${NC}\n"
    cp .env.example .env
    php artisan key:generate --quiet
fi

printf "${GREEN}   ✓ Laravel siap${NC}\n"

# ---------- Setup Python ----------
printf "${BLUE}🐍 [2/4] Setup Python Backend...${NC}\n"

cd "$BACK_DIR"

if [ ! -d "venv" ]; then
    printf "${YELLOW}   Membuat virtual environment...${NC}\n"
    python3 -m venv venv
fi

source venv/bin/activate

printf "${YELLOW}   Updating pip...${NC}\n"
pip install --upgrade pip --quiet 2>/dev/null

printf "${YELLOW}   Installing python dependencies...${NC}\n"
pip install -r requirements.txt

if [ ! -f ".env" ]; then
    printf "${YELLOW}   Membuat .env dari .env.example...${NC}\n"
    cp .env.example .env
    printf "${RED}   ⚠  Jangan lupa isi OPENAI_API_KEY di backapp/.env${NC}\n"
fi

printf "${GREEN}   ✓ Python backend siap${NC}\n"

# ---------- Migrate & Seed (opsional) ----------
printf "${BLUE}🗄️  [3/4] Database...${NC}\n"

cd "$FRONT_DIR"
if php artisan migrate --force --quiet 2>/dev/null; then
    printf "${GREEN}   ✓ Migrasi selesai${NC}\n"
else
    printf "${YELLOW}   ⚠ Migrasi dilewati (database mungkin belum dikonfigurasi)${NC}\n"
fi

# ---------- Start Services ----------
printf "${BLUE}🚀 [4/4] Menjalankan services...${NC}\n"
printf "\n"

# Kill proses lama di port 8000 & 5001
for PORT in 8000 5001; do
    PIDS=$(lsof -ti :$PORT 2>/dev/null)
    if [ ! -z "$PIDS" ]; then
        printf "${YELLOW}   Menghentikan proses di port $PORT (PID: $PIDS)...${NC}\n"
        echo "$PIDS" | xargs kill -9 2>/dev/null || true
    fi
done
sleep 2

# Start Laravel (PHP built-in server with increased upload limits)
cd "$FRONT_DIR"
php -d upload_max_filesize=100M -d post_max_size=110M -d memory_limit=256M -S 127.0.0.1:8000 -t public/ &
LARAVEL_PID=$!
printf "${GREEN}   ✓ Laravel   → http://localhost:8000  (PID: $LARAVEL_PID)${NC}\n"

# Start Python FastAPI (suppress deprecation warnings dari Python 3.14)
cd "$BACK_DIR"
source venv/bin/activate
PYTHONWARNINGS=ignore python3 main.py &
PYTHON_PID=$!
printf "${YELLOW}   ⏳ Python starting... (PID: $PYTHON_PID)${NC}\n"

# Tunggu Python backend siap (health check)
printf "${YELLOW}   Menunggu Python backend siap...${NC}\n"
RETRIES=0
MAX_RETRIES=30
while [ $RETRIES -lt $MAX_RETRIES ]; do
    if curl -s http://localhost:5001/api/health > /dev/null 2>&1; then
        printf "${GREEN}   ✓ Python    → http://localhost:5001  (PID: $PYTHON_PID)${NC}\n"
        break
    fi
    RETRIES=$((RETRIES + 1))
    sleep 1
done

if [ $RETRIES -eq $MAX_RETRIES ]; then
    printf "${RED}   ✗ Python backend gagal start setelah ${MAX_RETRIES}s${NC}\n"
    printf "${RED}     Cek log error di atas.${NC}\n"
fi

printf "\n"
printf "${BLUE}══════════════════════════════════════════${NC}\n"
printf "${GREEN}  ✅ Semua service berjalan!${NC}\n"
printf "${GREEN}  🌐 Buka: ${YELLOW}http://localhost:8000${NC}\n"
printf "${BLUE}══════════════════════════════════════════${NC}\n"
printf "${YELLOW}  Tekan Ctrl+C untuk menghentikan semua${NC}\n"
printf "\n"

# Tunggu sampai user tekan Ctrl+C
wait
