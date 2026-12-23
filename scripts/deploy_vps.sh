#!/usr/bin/env bash
set -euo pipefail

# Script Deploy LensaLaporan Website (PHP 8.3 + MariaDB + Nginx Proxy Manager)
# Jalankan di VPS di dalam folder /opt/maheerapps/lensa

if [ ! -f .env ]; then
  echo "[1/5] Membuat .env dari .env.example..."
  cp .env.example .env

  # Generate password acak yang kuat untuk DB
  GEN_PASS=$(tr -dc 'A-Za-z0-9' </dev/urandom | head -c 24)
  GEN_ROOT=$(tr -dc 'A-Za-z0-9' </dev/urandom | head -c 28)
  sed -i "s/^DB_PASS=.*/DB_PASS=${GEN_PASS}/" .env
  sed -i "s/^DB_ROOT_PASS=.*/DB_ROOT_PASS=${GEN_ROOT}/" .env

  # Deteksi otomatis network Nginx Proxy Manager jika ada
  DETECTED_NET=$(docker network ls --format '{{.Name}}' | grep -E 'npm|proxy' | head -n 1 || true)
  if [ -n "$DETECTED_NET" ]; then
    sed -i "s/^NPM_NETWORK=.*/NPM_NETWORK=${DETECTED_NET}/" .env
    echo "      -> NPM_NETWORK terdeteksi otomatis: ${DETECTED_NET}"
  fi
else
  echo "[1/5] File .env sudah ada, melewati..."
fi

echo "[2/5] Memastikan network Docker eksternal tersedia..."
NPM_NET=$(grep -E '^NPM_NETWORK=' .env | cut -d '=' -f2 | tr -d '\r')
NPM_NET=${NPM_NET:-npm_default}
if ! docker network inspect "$NPM_NET" >/dev/null 2>&1; then
  docker network create "$NPM_NET"
fi

echo "[3/5] Build & jalankan container lensa_db + lensa_app..."
docker compose up -d --build

echo "[4/5] Inisialisasi & migrasi database LensaLaporan..."
docker compose exec -T lensa_app php database/setup.php
docker compose exec -T lensa_app php database/quest_setup.php

echo "[5/5] Status container:"
docker compose ps
echo ""
echo "Selesai! Arahkan Nginx Proxy Manager ke: http://lensa_app:80"
