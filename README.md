# LensaLaporan LMS UI — V4 Insight Lens

Drop-in UI kit untuk aplikasi LMS berbasis PHP, HTML, CSS, dan JavaScript.
Desain diturunkan dari Figma V4 Insight Lens dan tidak menggunakan Tailwind,
framework JavaScript, icon pack, gradient, atau komponen dekoratif generik.

## Halaman

- `?page=login`
- `?page=dashboard`
- `?page=catalog`
- `?page=course`
- `?page=lesson`

## Menjalankan di Laragon

1. Salin folder `lensa-lms-v4-ui` ke `D:\laragon\www\`.
2. Klik **Reload** di Laragon.
3. Buka `http://lensa-lms-v4-ui.test`.

Alternatif dari terminal:

```bash
cd D:\laragon\www\lensa-lms-v4-ui
php -S localhost:8080
```

Lalu buka `http://localhost:8080`.

## Integrasi ke aplikasi

1. Pindahkan isi `assets/` ke folder aset publik aplikasi.
2. Gunakan `partials/sidebar.php` dan `partials/topbar.php` di layout utama.
3. Ganti data demo pada `data/lms-demo.php` dengan query dari Service/Repository.
4. Hubungkan `$currentUser['permissions']` dengan permission/RBAC aplikasi.
5. Ganti URL `page_url()` dengan router aplikasi jika memakai MVC.
6. Pertahankan token warna dan spacing di `assets/css/tokens.css`.

## Batas tanggung jawab

Paket ini adalah presentation layer. Login, session, database, enrollment,
penyimpanan progres, kuis, sertifikat, dan authorization harus dihubungkan ke
backend aplikasi Anda.

## Prinsip ANTI AI SLOP

- Satu CTA utama per area.
- Kartu hanya untuk pengelompokan nyata, bukan semua elemen.
- Tidak memakai gradient, glassmorphism, atau ikon dekoratif.
- Progres selalu mempunyai konteks program/lesson.
- Sidebar menampilkan menu berdasarkan permission.
- Konten memakai bahasa kerja dan tujuan keputusan.
- Animasi dibatasi pada transisi singkat dan menghormati reduced motion.
