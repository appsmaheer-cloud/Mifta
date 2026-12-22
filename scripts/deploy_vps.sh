#!/usr/bin/env bash
set -euo pipefail

# Script Deploy Portofolio & CV (PHP 8.3 + Docker + Nginx Proxy Manager)
# Jalankan di VPS di dalam folder /opt/maheerapps/portfolio

if [ ! -f .env ]; then
  echo "[1/4] Membuat .env dari .env.example..."
  cp .env.example .env

  # Deteksi otomatis network Nginx Proxy Manager jika ada
  DETECTED_NET=$(docker network ls --format '{{.Name}}' | grep -E 'npm|proxy' | head -n 1 || true)
  if [ -n "$DETECTED_NET" ]; then
    sed -i "s/^NPM_NETWORK=.*/NPM_NETWORK=${DETECTED_NET}/" .env
    echo "      -> NPM_NETWORK terdeteksi otomatis: ${DETECTED_NET}"
  else
    echo "      -> Pastikan NPM_NETWORK di .env sesuai dengan 'docker network ls'"
  fi
else
  echo "[1/4] File .env sudah ada, melewati..."
fi

echo "[2/4] Memastikan network Docker eksternal tersedia..."
NPM_NET=$(grep -E '^NPM_NETWORK=' .env | cut -d '=' -f2 | tr -d '\r')
NPM_NET=${NPM_NET:-npm_default}
if ! docker network inspect "$NPM_NET" >/dev/null 2>&1; then
  echo "      -> Network '$NPM_NET' belum ada. Membuat network '$NPM_NET'..."
  docker network create "$NPM_NET"
fi

echo "[3/4] Build & jalankan container portfolio_app..."
docker compose up -d --build

echo "[4/4] Status container:"
docker compose ps
echo ""
echo "Selesai! Arahkan Nginx Proxy Manager ke: http://portfolio_app:80"
