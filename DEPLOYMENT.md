# Aturan & Panduan Deploy VPS — Portfolio (`versi_php`)

Standar deploy agar seragam dengan seluruh aplikasi di `/opt/maheerapps/`:

- **Folder di VPS:** `/opt/maheerapps/portfolio`
- **Container:** `portfolio_app` (PHP 8.3 + Apache, port internal `80`)
- **Docker Network:** `proxy` (eksternal, sama dengan `npm`)
- **Domain:** `maheerapps.my.id` atau `mifta.maheerapps.my.id`

## Langkah Deploy Pertama Kali di VPS
```bash
sudo mkdir -p /opt/maheerapps/portfolio && sudo chown -R $USER:$USER /opt/maheerapps/portfolio
git clone <URL_REPO_GITHUB> /opt/maheerapps/portfolio
cd /opt/maheerapps/portfolio
cp .env.example .env && nano .env   # Pastikan NPM_NETWORK=proxy dan APP_URL sesuai domain
sudo docker compose up -d --build
```

## Update Rutin Setelah `git push`
```bash
cd /opt/maheerapps/portfolio && git pull origin main && sudo docker compose up -d --build
```

## Nginx Proxy Manager (`http://127.0.0.1:18181`)
- **Forward Hostname / IP:** `portfolio_app`
- **Forward Port:** `80`
- **SSL:** Cloudflare Origin / Let's Encrypt (`Full` di Cloudflare)
