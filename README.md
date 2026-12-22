# Portofolio & CV — Kiagus Muhammad Miftahul Khoiry (PHP 8.3 + Docker)

Versi PHP portofolio & CV (siap print / Save as PDF) berbasis **PHP 8.3 + Apache** yang dijalankan melalui **Docker Compose** di balik **Nginx Proxy Manager (NPM)** pada VPS.

## Struktur Proyek
```text
├── Dockerfile              # PHP 8.3 + Apache + OPcache (DocumentRoot: /var/www/html/public, Port: 80)
├── docker-compose.yml      # Service portfolio_app + network eksternal npm_proxy
├── .env.example            # Template environment variables
├── scripts/
│   └── deploy_vps.sh       # Skrip otomatis cek network, buat .env, dan build container
└── public/
    ├── .htaccess           # Security headers & blokir directory listing
    ├── index.php           # Halaman utama Portofolio Data Analyst & BI Trainer
    ├── cv.php              # Halaman CV ATS-friendly & siap cetak/Save as PDF
    └── assets/             # Banner, foto profil, dan screenshot proyek
```

## Ringkasan Alur Deploy di VPS (`/opt/maheerapps/portfolio`)
1. Upload folder `versi_php` ke `/opt/maheerapps/portfolio/` di VPS.
2. Jalankan skrip deployment otomatis:
   ```bash
   cd /opt/maheerapps/portfolio
   bash scripts/deploy_vps.sh
   ```
   *(Atau manual: `cp .env.example .env && nano .env` lalu `docker compose up -d --build`)*
3. Di **Nginx Proxy Manager**, buat Proxy Host baru:
   - **Domain Names:** `mifta.maheerapps.my.id` (sesuai domain Anda)
   - **Scheme:** `http`
   - **Forward Hostname / IP:** `portfolio_app`
   - **Forward Port:** `80`
   - Aktifkan **SSL (Let's Encrypt)** & **Force SSL**.

## Akses Lokal (Laragon)
- Portofolio: `http://localhost/PortFolio/versi_php/public/`
- CV (Print/PDF): `http://localhost/PortFolio/versi_php/public/cv.php`
