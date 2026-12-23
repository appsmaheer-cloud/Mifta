# LensaLaporan Website — Panduan Deploy VPS (PHP 8.3 + MariaDB + Docker)

Website utama **LensaLaporan** (LMS, SQL Quest Arena, Lab Interaktif, dan **CV Privat** yang hanya bisa diakses setelah login) siap dijalankan di VPS menggunakan **Docker Compose** di balik **Nginx Proxy Manager (NPM)**.

## Ringkasan Alur Deploy di VPS (`139.190.109.197`)
1. Upload folder `Lensa` ke `/opt/maheerapps/lensa` di VPS (file `.pptx`, `.zip`, `.pdf` besar otomatis diabaikan oleh `.dockerignore` saat build):
   ```powershell
   scp -r c:\laragon\www\PortFolio\Lensa root@139.190.109.197:/opt/maheerapps/lensa
   ```
2. Jalankan skrip deployment otomatis:
   ```bash
   ssh root@139.190.109.197
   cd /opt/maheerapps/lensa
   bash scripts/deploy_vps.sh
   ```
   Skrip ini otomatis membuat `.env` dengan password DB acak, mendeteksi network `npm_proxy`, membangun container `lensa_db` + `lensa_app`, dan menjalankan migrasi `database/setup.php` & `database/quest_setup.php`.
3. Di **Nginx Proxy Manager**, buat Proxy Host baru:
   - **Domain Names:** `lensa.maheerapps.my.id` *(atau domain pilihan Anda)*
   - **Scheme:** `http`
   - **Forward Hostname / IP:** `lensa_app`
   - **Forward Port:** `80`
   - Aktifkan **SSL (Let's Encrypt)** & **Force SSL**.

## Akses CV Privat
- Halaman `?page=cv` dilindungi oleh session login (`CvController.php`).
- Pengunjung yang belum login akan diarahkan ke `?page=login&redirect=cv`.
- Setelah login (misal dengan akun `mifta@lensalaporan.com`), menu **CV Privat (PDF)** muncul otomatis di sidebar.
