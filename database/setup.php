<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

use App\Config\Database;

try {
    $pdo = Database::getConnection();

    // Create users table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(50) DEFAULT 'learner',
            tier VARCHAR(50) DEFAULT 'free',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS courses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            slug VARCHAR(255) NOT NULL UNIQUE,
            eyebrow VARCHAR(255) NOT NULL,
            title VARCHAR(255) NOT NULL,
            route VARCHAR(255) NOT NULL,
            summary TEXT NOT NULL,
            progress INT DEFAULT 0,
            lessons INT DEFAULT 0,
            duration VARCHAR(50) NOT NULL,
            status VARCHAR(50) NOT NULL,
            tier VARCHAR(50) DEFAULT 'free'
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS modules (
            id INT AUTO_INCREMENT PRIMARY KEY,
            course_id INT NOT NULL,
            number VARCHAR(10) NOT NULL,
            title VARCHAR(255) NOT NULL,
            lessons INT DEFAULT 0,
            duration VARCHAR(50) NOT NULL,
            is_complete BOOLEAN DEFAULT false,
            tier VARCHAR(50) DEFAULT 'free',
            FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS lesson_steps (
            id INT AUTO_INCREMENT PRIMARY KEY,
            module_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            duration VARCHAR(50) NOT NULL,
            is_complete BOOLEAN DEFAULT false,
            objective TEXT NULL,
            concept TEXT NULL,
            principle TEXT NULL,
            example_content TEXT NULL,
            exercise_checkpoints TEXT NULL,
            tier VARCHAR(50) DEFAULT 'free',
            FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    // Add tier columns if missing from existing tables
    $existingTierCourse = $pdo->query("SHOW COLUMNS FROM courses LIKE 'tier'")->fetchAll();
    if (empty($existingTierCourse)) {
        $pdo->exec("ALTER TABLE courses ADD COLUMN tier VARCHAR(50) DEFAULT 'free';");
    }
    $existingTierMod = $pdo->query("SHOW COLUMNS FROM modules LIKE 'tier'")->fetchAll();
    if (empty($existingTierMod)) {
        $pdo->exec("ALTER TABLE modules ADD COLUMN tier VARCHAR(50) DEFAULT 'free';");
    }
    $existingTierLesson = $pdo->query("SHOW COLUMNS FROM lesson_steps LIKE 'tier'")->fetchAll();
    if (empty($existingTierLesson)) {
        $pdo->exec("ALTER TABLE lesson_steps ADD COLUMN tier VARCHAR(50) DEFAULT 'free';");
    }

    // Alter table if exists from older run
    $existingCols = $pdo->query("SHOW COLUMNS FROM lesson_steps LIKE 'objective'")->fetchAll();
    if (empty($existingCols)) {
        $pdo->exec("ALTER TABLE lesson_steps ADD COLUMN objective TEXT NULL;");
        $pdo->exec("ALTER TABLE lesson_steps ADD COLUMN concept TEXT NULL;");
        $pdo->exec("ALTER TABLE lesson_steps ADD COLUMN principle TEXT NULL;");
        $pdo->exec("ALTER TABLE lesson_steps ADD COLUMN example_content TEXT NULL;");
        $pdo->exec("ALTER TABLE lesson_steps ADD COLUMN exercise_checkpoints TEXT NULL;");
    }

    echo "Tables created/verified successfully.\n";

    // Clear existing data (for setup script re-runnability)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE lesson_steps;");
    $pdo->exec("TRUNCATE TABLE modules;");
    $pdo->exec("TRUNCATE TABLE courses;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    // Seed Default Users
    $stmtUser = $pdo->prepare("INSERT INTO users (name, email, password_hash, role, tier) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name), tier=VALUES(tier)");
    $stmtUser->execute([
        'Kiagus Muhammad Miftahul Khoiry',
        'mifta@lensalaporan.com',
        password_hash('password123', PASSWORD_BCRYPT),
        'admin',
        'pro'
    ]);
    $stmtUser->execute([
        'Peserta Belajar',
        'member@lensalaporan.com',
        password_hash('password123', PASSWORD_BCRYPT),
        'learner',
        'free'
    ]);

    // Seed Courses
    $stmtCourse = $pdo->prepare("INSERT INTO courses (slug, eyebrow, title, route, summary, progress, lessons, duration, status, tier) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmtModule = $pdo->prepare("INSERT INTO modules (course_id, number, title, lessons, duration, is_complete, tier) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmtLesson = $pdo->prepare("INSERT INTO lesson_steps (module_id, title, duration, is_complete, objective, concept, principle, example_content, exercise_checkpoints, tier) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // -------------------------------------------------------------
    // COURSE 1: Power BI (Tutorial Power BI Komprehensif)
    // -------------------------------------------------------------
    $stmtCourse->execute([
        'power-bi-tutorial',
        'Power BI · Beginner to Intermediate',
        'Tutorial Power BI Komprehensif',
        'Upload → Olah → Visualisasi → Publish',
        'Pelajari langkah-langkah end-to-end dari instalasi, pengolahan multi-sumber data, pemodelan relasi DAX, hingga pembuatan visual interaktif siap publish.',
        0,
        28,
        '10 jam 30 menit',
        'Berjalan',
        'freemium'
    ]);
    $pbiId = (int)$pdo->lastInsertId();

    $pbiModulesData = [
        [
            'number' => '01',
            'title' => 'Pendahuluan Power BI',
            'duration' => '1 jam 15 menit',
            'lessons' => [
                [
                    'title' => 'Keunggulan Power BI untuk Analisis Bisnis',
                    'duration' => '15 menit',
                    'objective' => 'Memahami keunggulan arsitektur Power BI dibanding spreadsheet tradisional untuk analisis data skala besar.',
                    'concept' => 'Power BI menyatukan kemampuan ekstraksi (Power Query), pemodelan relasi analitik (Data Model), serta kanvas visual interaktif dalam satu ekosistem. Tidak seperti Excel standar yang terbatas 1.048.576 baris, Power BI menggunakan VertiPaq in-memory engine yang sanggup memampatkan puluhan juta baris data dengan performa kueri sub-detik.',
                    'principle' => 'Gunakan Power BI saat data memerlukan otomatisasi refresh serial rutin dan visualisasi yang saling terhubung (cross-filtering).',
                    'example_content' => "Komparasi Kapasitas:\n• Excel: Maksimal 1 juta baris, komputasi file berukuran besar melambat drastis.\n• Power BI: Mengolah jutaan baris via columnar compression, pemodelan relasi bintang (Star Schema).",
                    'exercise_checkpoints' => "Paham batasan baris Excel vs kapabilitas Power BI;;Mengerti siklus kerja ETL (Extract, Transform, Load) di Power BI;;Mengenal konsep in-memory columnar database"
                ],
                [
                    'title' => 'Komponen Antarmuka Power BI Desktop',
                    'duration' => '15 menit',
                    'objective' => 'Mengenal 3 tampilan inti: Report View, Table/Data View, dan Model View.',
                    'concept' => 'Antarmuka Power BI Desktop terbagi atas: (1) Report View: kanvas mendesain grafik, kartu KPI, dan slicer interaktif; (2) Table View: tempat melihat data mentah hasil transformasi dan formula baris; (3) Model View: diagram hubungan relasi kardinalitas (1-to-many, many-to-one) antar tabel.',
                    'principle' => 'Selalu periksa struktur relasi di Model View sebelum mulai menarik komponen visual di Report View.',
                    'example_content' => "Navigasi Bar Kiri:\n• Icon 1: Report View (Visual Canvas & Pane Visualizations/Fields)\n• Icon 2: Table View (Inspeksi isi kolom, kalkulasi DAX Calculated Column)\n• Icon 3: Model View (Entity Relationship Diagram)",
                    'exercise_checkpoints' => "Dapat membedakan fungsi Report View vs Model View;;Tahu letak panel Data Fields dan Visualizations;;Memahami fungsi Ribbon Home, Modeling, dan View"
                ],
                [
                    'title' => 'Mengenal Berbagai Sumber Data',
                    'duration' => '15 menit',
                    'objective' => 'Mengidentifikasi jenis konektor data yang didukung Power BI.',
                    'concept' => 'Power BI mendukung ratusan konektor: file datar (Excel, CSV, JSON, XML), folder penyimpanan lokal/SharePoint, database relasional (SQL Server, MySQL, PostgreSQL), hingga web feed/REST API.',
                    'principle' => 'Pilihlah tipe koneksi yang paling stabil untuk pembaruan berkelanjutan. Jika data berasal dari folder, pastikan penamaan dan format header seragam.',
                    'example_content' => "Kategori Sumber Data Utama:\n• File: Excel (.xlsx), Text/CSV, Folder\n• Database: SQL Server Database, MySQL Database, BigQuery\n• Online Services: SharePoint Online List, Web URL, Power BI Datasets",
                    'exercise_checkpoints' => "Memahami kapan memilih konektor Single File vs Folder;;Mengetahui cara memasukkan URL sumber data web;;Memahami perbedaan opsi Import vs DirectQuery"
                ],
                [
                    'title' => 'Instalasi & Pengaturan Power BI Desktop',
                    'duration' => '15 menit',
                    'objective' => 'Mengunduh, menginstal, dan mengatur preferensi regional di Power BI Desktop.',
                    'concept' => 'Power BI Desktop dapat diunduh gratis dari Microsoft Store atau web resmi Microsoft. Pengaturan regional settings (Data Load -> Regional Settings) sangat penting untuk menghindari kesalahan interpretasi format tanggal (DD/MM/YYYY vs MM/DD/YYYY) dan tanda desimal (koma vs titik).',
                    'principle' => 'Pastikan Locale for import disesuaikan dengan negara asal format data sebelum mengimpor angka desimal dan tanggal.',
                    'example_content' => "Langkah Konfigurasi Regional:\n1. Buka File -> Options and Settings -> Options\n2. Pilih 'Regional Settings' di bawah Current File\n3. Atur Locale ke 'Indonesian (Indonesia)' atau 'English (United States)' sesuai format raw data.",
                    'exercise_checkpoints' => "Power BI Desktop terpasang dengan versi terbaru;;Regional setting telah disesuaikan dengan format tanggal data kerja;;Fitur Auto Date/Time dipahami dampaknya terhadap ukuran file"
                ],
                [
                    'title' => 'Membuka, Menyimpan, dan Struktur File .PBIX',
                    'duration' => '15 menit',
                    'objective' => 'Mengetahui cara mengelola penyimpanan project dan perbedaan file .pbix vs .pbit.',
                    'concept' => 'File project berekstensi .PBIX merangkum model data, skrip Power Query, formula DAX, dan desain visual laporan. File .PBIT (Power BI Template) hanya menyimpan skema tanpa isi data aktual, berguna untuk mendistribusikan format laporan yang rahasia.',
                    'principle' => 'Lakukan versi cadangan berkala atau gunakan integrasi Git/SharePoint saat mengembangkan dashboard tim.',
                    'example_content' => "Struktur Berkas:\n• laporan_analisis.pbix (Ukuran ~15MB: mencakup data terkompresi)\n• template_bulanan.pbit (Ukuran ~200KB: hanya struktur, meminta parameter sumber saat dibuka)",
                    'exercise_checkpoints' => "Mampu menyimpan dan membuka file .pbix;;Mengetahui perbedaan file .pbix dan .pbit;;Mengetahui cara membersihkan cache data melalui options"
                ]
            ]
        ],
        [
            'number' => '02',
            'title' => 'Upload Data',
            'duration' => '1 jam 30 menit',
            'lessons' => [
                [
                    'title' => 'Upload 1 File Excel & Navigasi Sheet',
                    'duration' => '20 menit',
                    'objective' => 'Mengimpor lembar kerja spesifik dari file Excel ke dalam Power Query.',
                    'concept' => 'Melalui menu Get Data -> Excel Workbook, Power BI akan menampilkan jendela Navigator yang memperlihatkan daftar Sheet dan Table. Sebaiknya pilih Excel Table yang sudah didefinisikan (icon bergaris biru) daripada seluruh Sheet untuk menghindari baris kosong yang tidak diinginkan.',
                    'principle' => 'Jangan langsung klik Load jika data belum bersih. Selalu klik "Transform Data" terlebih dahulu.',
                    'example_content' => "Alur Navigator:\n1. Klik 'Get Data' -> 'Excel Workbook'\n2. Pilih file 'Laporan_Penjualan_2025.xlsx'\n3. Di jendela Navigator, centang 'tbl_transaksi'\n4. Klik tombol kuning 'Transform Data' (Power Query Editor terbuka).",
                    'exercise_checkpoints' => "Mampu memilih Table vs Sheet di dialog Navigator;;Berhasil membuka Power Query Editor via Transform Data;;Memeriksa tipe data otomatis yang dibuat di Applied Steps"
                ],
                [
                    'title' => 'Upload Multi-File Excel dalam 1 Folder',
                    'duration' => '25 menit',
                    'objective' => 'Menggabungkan banyak file berkala (misal laporan bulanan Jan-Des) secara otomatis.',
                    'concept' => 'Konektor Folder memungkinkan Power BI membaca semua file yang berada di direktori tertentu. Dengan mengklik "Combine & Transform", Power Query membuat fungsi otomatis yang menggabungkan seluruh baris file tanpa perlu copy-paste manual setiap bulan.',
                    'principle' => 'Syarat mutlak: semua file dalam satu folder harus memiliki susunan nama kolom dan format yang identik.',
                    'example_content' => "Contoh Struktur File:\n/Laporan_Cabang/\n  ├── Penjualan_Januari.xlsx\n  ├── Penjualan_Februari.xlsx\n  └── Penjualan_Maret.xlsx\n-> Otomatis terakumulasi menjadi 1 tabel gabungan utuh!",
                    'exercise_checkpoints' => "Memilih sumber Get Data -> Folder;;Memahami fungsi sample file pada Combine Files dialog;;Memverifikasi kolom 'Source.Name' yang otomatis ditambahkan"
                ],
                [
                    'title' => 'Upload Data CSV & Pengaturan Delimiter',
                    'duration' => '20 menit',
                    'objective' => 'Membaca file Comma Separated Values dengan pembatas koma atau titik koma.',
                    'concept' => 'File CSV sering kali menggunakan delimiter koma (,), semicolon (;), atau tab tergantung pengaturan regional sistem pengekspor. Power BI mendeteksi delimiter secara otomatis, namun pengguna dapat mengubahnya secara manual jika terjadi penggabungan kolom yang salah.',
                    'principle' => 'Pastikan File Origin diset ke 65001: Unicode (UTF-8) agar karakter simbol dan aksen khusus terbaca sempurna.',
                    'example_content' => "Inspeksi Delimiter:\n• Format US/Standar: Tanggal,ID,Nilai\n• Format Indo/Eropa: Tanggal;ID;Nilai\nJika data tertumpuk di 1 kolom, ubah Delimiter di dropdown preview menjadi Semicolon.",
                    'exercise_checkpoints' => "Mengimpor file teks/CSV dengan delimiter tepat;;Memeriksa encoding UTF-8;;Mengubah delimiter manual bila deteksi awal salah"
                ],
                [
                    'title' => 'Upload Data dari Web Link / REST API',
                    'duration' => '25 menit',
                    'objective' => 'Mengambil tabel publik langsung dari halaman web atau API tanpa download file manual.',
                    'concept' => 'Konektor Web memungkinkan Power BI mengikis (scrape) tabel HTML dari URL publik seperti kurs mata uang, data statistik BPS, atau indeks saham. Setiap kali laporan direfresh, Power BI akan menghubungi URL tersebut untuk menarik data terkini.',
                    'principle' => 'Gunakan sumber web yang memiliki struktur tabel HTML yang stabil agar proses refresh tidak terputus.',
                    'example_content' => "Contoh Pengambilan Data Web:\n1. Get Data -> Web\n2. Masukkan URL: https://data.go.id/tabel-referensi\n3. Navigator akan menampilkan 'Table 1', 'Table 2', atau 'Suggested Tables'.",
                    'exercise_checkpoints' => "Berhasil mengkoneksikan URL tabel web;;Memilih tabel hasil web scraping di Navigator;;Menyimpan kredensial akses (Anonymous / Web API key)"
                ]
            ]
        ],
        [
            'number' => '03',
            'title' => 'Mengolah Data & Pemodelan DAX',
            'duration' => '3 jam',
            'lessons' => [
                [
                    'title' => 'Membuat Kolom Baru (Calculated Column)',
                    'duration' => '25 menit',
                    'objective' => 'Memahami kapan membuat kolom kalkulasi di Table View menggunakan DAX.',
                    'concept' => 'Calculated Column dihitung baris demi baris (row context) dan nilainya disimpan di memori RAM file. Kolom ini ideal digunakan jika hasilnya akan dijadikan Slicer, Baris Matriks, atau Kategori Filter pada grafik.',
                    'principle' => 'Jangan gunakan Calculated Column untuk agregasi total dinamis. Gunakan Measure untuk metrik angka yang dipengaruhi filter.',
                    'example_content' => "Contoh DAX Calculated Column:\nMargin = Transaksi[Pendapatan] - Transaksi[HargaPokok]\nStatus_Pesanan = IF(Transaksi[HariKirim] > 3, \"Terlambat\", \"Tepat Waktu\")",
                    'exercise_checkpoints' => "Dapat menulis formula Calculated Column sederhana;;Memahami row context pada evaluasi nilai baris;;Mengetahui dampak kolom terhadap ukuran file .pbix"
                ],
                [
                    'title' => 'Membuat Tabel Kalender Dinamis (Date Table)',
                    'duration' => '30 menit',
                    'objective' => 'Membangun tabel waktu standar (DimDate) untuk Time Intelligence.',
                    'concept' => 'Tabel kalender terpisah adalah syarat wajib di Power BI untuk menggunakan fungsi waktu seperti YTD (Year-to-Date), MTD, dan pertumbuhan YoY. Tabel ini harus memiliki tanggal kontinu tanpa jeda atau bolong.',
                    'principle' => 'Selalu tandai tabel kalender sebagai Date Table (Mark as Date Table) pada ribbon Table Tools.',
                    'example_content' => "Formula DAX Date Table:\nDimDate = \nADDCOLUMNS(\n    CALENDAR(DATE(2023, 1, 1), DATE(2026, 12, 31)),\n    \"Tahun\", YEAR([Date]),\n    \"Bulan\", FORMAT([Date], \"MMMM\"),\n    \"NoBulan\", MONTH([Date]),\n    \"Kuartal\", \"Q\" & FORMAT([Date], \"Q\")\n)",
                    'exercise_checkpoints' => "Berhasil membuat tabel kalender dengan fungsi CALENDAR/CALENDARAUTO;;Mengurutkan nama bulan berdasarkan kolom nomor bulan (Sort by Column);;Menandai tabel sebagai Date Table"
                ],
                [
                    'title' => 'Membuat Measure dengan DAX Agregat',
                    'duration' => '30 menit',
                    'objective' => 'Membuat metrik analitik yang responsif terhadap filter visual (Filter Context).',
                    'concept' => 'Berbeda dengan Calculated Column, Measure tidak memakan memori penyimpanan karena baru dihitung saat visual dirender di layar. Measure menghitung nilai berdasarkan baris-baris yang lolos filter (Filter Context).',
                    'principle' => 'Simpan seluruh Measure dalam tabel khusus (misal _Measures) agar model data tertata rapi dan mudah dicari.',
                    'example_content' => "Contoh Formula DAX Measure:\nTotal Penjualan = SUM(Transaksi[NilaiJual])\nJumlah Transaksi = COUNTROWS(Transaksi)\nRata-rata Keranjang = DIVIDE([Total Penjualan], [Jumlah Transaksi], 0)",
                    'exercise_checkpoints' => "Mengerti perbedaan mendasar Measure vs Calculated Column;;Menggunakan fungsi DIVIDE untuk mencegah division by zero error;;Membuat folder/tabel khusus untuk menampung Measure"
                ],
                [
                    'title' => 'Membuat Relasi Antar Tabel (Relationship)',
                    'duration' => '25 menit',
                    'objective' => 'Menghubungkan tabel fakta dan tabel dimensi di Model View.',
                    'concept' => 'Relasi menghubungkan dua tabel melalui kolom kunci (Key). Pola desain terbaik adalah Star Schema: satu tabel fakta transaksi (banyak baris) terhubung ke beberapa tabel dimensi referensi (produk, pelanggan, tanggal) dengan relasi 1-to-Many (1:*).',
                    'principle' => 'Arah filter silang (Cross filter direction) default harus Single (1 menyaring *). Hindari relasi Both (ganda) jika tidak sangat terpaksa.',
                    'example_content' => "Struktur Star Schema:\nDimProduk (1) ──< FactPenjualan (*)\nDimPelanggan (1) ──< FactPenjualan (*)\nDimDate (1) ──< FactPenjualan (*)",
                    'exercise_checkpoints' => "Dapat menghubungkan relasi via drag-and-drop di Model View;;Mengonfirmasi kardinalitas 1 to Many;;Memeriksa panah arah filter silang"
                ],
                [
                    'title' => 'Trik Mengatasi Kesulitan Relasi: Concatenate Key',
                    'duration' => '25 menit',
                    'objective' => 'Membuat Composite Key unik saat relasi melibatkan kombinasi beberapa kolom.',
                    'concept' => 'Power BI hanya mengizinkan relasi berdasarkan 1 kolom tunggal. Jika keunikan data ditentukan oleh dua kolom (contoh: Kode Cabang dan ID Barang), kita menggabungkannya menjadi satu kolom kunci komposit menggunakan operator & atau fungsi COMBINEVALUES.',
                    'principle' => 'Gunakan COMBINEVALUES atau CONCATENATE di kedua tabel (tabel dimensi dan fakta) dengan delimiter yang tidak mungkin ada pada data asli.',
                    'example_content' => "Formula Kunci Komposit:\nKunciRelasi = DimBarang[KodeCabang] & \"-\" & DimBarang[IDBarang]\n(Terapkan formula yang sama persis pada tabel FactTransaksi)",
                    'exercise_checkpoints' => "Memahami batasan relasi single-column di Power BI;;Mampu membuat composite key dengan karakter pemisah;;Menghilangkan error ambiguous relationship"
                ],
                [
                    'title' => 'Mengubah Data Type & Deteksi Format',
                    'duration' => '20 menit',
                    'objective' => 'Menghindari kegagalan kalkulasi akibat tipe data teks pada kolom angka.',
                    'concept' => 'Kolom angka yang terdeteksi sebagai Teks (Text/String) tidak akan bisa dijumlahkan atau dijadikan sumbu numerik. Di Power Query atau Data View, ubah tipe data menjadi Decimal Number, Fixed Decimal (Currency), atau Whole Number.',
                    'principle' => 'Lakukan konversi tipe data sedini mungkin di Power Query sebelum menulis formula DAX.',
                    'example_content' => "Ikon Tipe Data di Header:\n• 123 : Bilangan Bulat (Whole Number)\n• 1.2 : Bilangan Desimal (Decimal)\n• ABC : Teks\n• Kalender/Jam : Date / Time",
                    'exercise_checkpoints' => "Mampu mengenali tipe data dari ikon header;;Mengubah tipe data kolom menggunakan dropdown ribbon;;Memperbaiki error 'type mismatch'"
                ],
                [
                    'title' => 'Data Cleansing Dasar di Power Query',
                    'duration' => '25 menit',
                    'objective' => 'Membersihkan nilai null, spasi berlebih, dan baris header ganda.',
                    'concept' => 'Power Query Editor menyediakan ratusan transformasi: Use First Row as Headers, Remove Empty/Null Rows, Trim & Clean (menghilangkan spasi liar), Replace Values, dan Unpivot Columns untuk meratakan tabel pivot.',
                    'principle' => 'Setiap langkah dicatat di panel Applied Steps. Jangan takut salah karena setiap langkah bisa dibatalkan atau diurutkan ulang.',
                    'example_content' => "Langkah Cleansing Rutin:\n1. Home -> Use First Row as Headers\n2. Transform -> Format -> Trim\n3. Transform -> Replace Values: Ubah 'N/A' menjadi null\n4. Remove Columns yang tidak relevan untuk menghemat memori.",
                    'exercise_checkpoints' => "Mampu memanfaatkan 'Use First Row as Headers';;Menerapkan Trim untuk mencegah inkonsistensi teks string;;Menghapus kolom yang tidak terpakai untuk efisiensi"
                ]
            ]
        ],
        [
            'number' => '04',
            'title' => 'Membuat Visualisasi Interaktif',
            'duration' => '2 jam 30 menit',
            'lessons' => [
                [
                    'title' => 'Visualisasi Tabel & Matrix dengan Conditional Formatting',
                    'duration' => '25 menit',
                    'objective' => 'Menyajikan data terperinci dan laporan tabular profesional dengan hierarki.',
                    'concept' => 'Visual Table menampilkan data datar kolom demi kolom. Visual Matrix mirip Pivot Table Excel, mendukung hierarki baris dan kolom yang bisa di-expand (+/-) serta pewarnaan kondisi (data bars, background color gradasi).',
                    'principle' => 'Gunakan Matrix saat pengguna bisnis membutuhkan drill-down dari Kategori -> Subkategori -> Produk.',
                    'example_content' => "Pengaturan Matrix:\n• Rows: Wilayah, Kategori\n• Columns: Tahun\n• Values: [Total Penjualan], [Profit Margin]\n• Conditional formatting: Beri tanda merah jika Margin < 0%",
                    'exercise_checkpoints' => "Membangun tabel hierarki pada Matrix;;Mengaktifkan fitur subtotals dan grand totals;;Menerapkan conditional formatting bar warna"
                ],
                [
                    'title' => 'Bar Chart & Column Chart untuk Komparasi Kategori',
                    'duration' => '20 menit',
                    'objective' => 'Membandingkan nilai performa antar departemen atau produk dengan jelas.',
                    'concept' => 'Bar Chart (horizontal) sangat efektif jika nama label kategori panjang. Column Chart (vertikal) efektif untuk perbandingan kategori diskrit atau urutan peringkat (ranking).',
                    'principle' => 'Urutkan batang grafik secara logis (berdasarkan nilai terbesar atau kronologis), jangan biarkan urutan acak.',
                    'example_content' => "Best Practice Visual:\n• Sumbu Y: Kategori Produk (terurut nilai DESC)\n• Sumbu X: [Total Penjualan]\n• Data Labels: Nyalakan agar angka terlihat tanpa perlu hover",
                    'exercise_checkpoints' => "Menentukan kapan memakai bar horizontal vs kolom vertikal;;Mengatur sorting grafik berdasarkan measure;;Menyalakan dan memformat Data Labels"
                ],
                [
                    'title' => 'Line Chart untuk Analisis Tren Waktu',
                    'duration' => '20 menit',
                    'objective' => 'Memvisualisasikan fluktuasi metrik dari bulan ke bulan atau tahun ke tahun.',
                    'concept' => 'Line Chart menghubungkan titik data berurutan waktu. Dengan memasukkan Date Hierarchy ke sumbu X, pengguna dapat melakukan drill-down dari Level Tahun -> Kuartal -> Bulan -> Hari.',
                    'principle' => 'Gunakan garis tren yang jelas dan hindari menampilkan lebih dari 4 seri garis dalam satu grafik agar tidak membingungkan.',
                    'example_content' => "Komponen Line Chart:\n• X-Axis: DimDate[Date] (Pilih Date Hierarchy)\n• Y-Axis: [Total Omset]\n• Secondary Y-Axis: [Pertumbuhan YoY %]",
                    'exercise_checkpoints' => "Membuat grafik tren bulanan dengan sumbu tanggal;;Menggunakan tombol drill-down di sudut visual;;Menambahkan garis rata-rata (Analytics pane)"
                ],
                [
                    'title' => 'Pie & Donut Chart: Kapan Boleh Digunakan?',
                    'duration' => '20 menit',
                    'objective' => 'Menggunakan grafik komposisi proporsional dengan batasan yang tepat.',
                    'concept' => 'Pie dan Donut chart hanya boleh digunakan saat menampilkan bagian dari keseluruhan (part-to-whole) dengan jumlah potongan maksimal 3 sampai 5 kategori. Jika lebih dari 5 kategori, mata manusia sulit membedakan sudut luasannya.',
                    'principle' => 'Gunakan Bar Chart jika kategori lebih dari 5 atau memiliki perbedaan persentase yang sangat tipis.',
                    'example_content' => "Penerapan Ideal:\n• Komposisi Jenis Kelamin: Pria (55%) vs Wanita (45%)\n• Status Pembayaran: Lunas (80%) vs Belum Lunas (20%)",
                    'exercise_checkpoints' => "Mengetahui limitasi kognitif pie chart;;Mengubah label detail menjadi Category + Percent of Total;;Membuat visual Donut chart yang proporsional"
                ],
                [
                    'title' => 'Card & Multi-Row Card untuk KPI Eksekutif',
                    'duration' => '20 menit',
                    'objective' => 'Menyorot angka kunci (Key Performance Indicators) di bagian atas dashboard.',
                    'concept' => 'Card visual menyajikan 1 angka besar yang paling krusial untuk keputusan manajemen (contoh: Total Revenue, Total Customer, % Achievement). Multi-row card menampilkan kelompok metrik terkait dalam satu blok kompak.',
                    'principle' => 'Letakkan Card KPI di kuadran kiri atas dashboard karena mata pembaca bisnis memulai pandangan dari kiri atas ke kanan bawah.',
                    'example_content' => "Layout KPI Top Banner:\n[ Rp 4.2 Milyar ]  [ 1.420 Unit ]  [ 94.2% On-Time ]\nTotal Pendapatan     Total Armada       Ketepatan Waktu",
                    'exercise_checkpoints' => "Membuat Single Value Card dan New Card visual;;Mengatur display units (Jutaan / Milyaran);;Menambahkan label penjelasan konteks metrik"
                ],
                [
                    'title' => 'Visualisasi Peta Geografis (Map & Filled Map)',
                    'duration' => '20 menit',
                    'objective' => 'Memetakan sebaran transaksi atau lokasi aset berdasarkan kota/provinsi.',
                    'concept' => 'Power BI terintegrasi dengan Bing Maps untuk geocoding nama kota, provinsi, dan kode pos ke titik koordinat. Kolom geografis harus diatur Data Category-nya (misal: City, State/Province, Country) di ribbon Column Tools.',
                    'principle' => 'Sertakan nama negara (misal "Surabaya, Indonesia") agar mesin geocoding tidak salah memetakan kota ke negara lain.',
                    'example_content' => "Konfigurasi Map:\n• Location: LokasiPool[NamaKota]\n• Bubble size: [Total Armada Terdaftar]\n• Tooltips: [Nama Manager Pool], [Unit Rusak]",
                    'exercise_checkpoints' => "Mengatur Data Category ke State or Province / City;;Membuat visual Map dengan ukuran bubble proporsional;;Mengatasi titik peta yang tidak muncul"
                ],
                [
                    'title' => 'Slicer Interaktif & Filter Panel',
                    'duration' => '25 menit',
                    'objective' => 'Memberi kendali kepada pengguna untuk memfilter seluruh laporan secara dinamis.',
                    'concept' => 'Slicer bertindak sebagai remote control visual di kanvas. Slicer tanggal dapat berbentuk slider rentang (Between), dropdown, atau tombol tile. Pengguna juga dapat mengontrol visual mana saja yang terpengaruh melalui fitur Edit Interactions.',
                    'principle' => 'Gunakan opsi Dropdown jika pilihan kategori sangat banyak (misal >10) untuk menghemat ruang kanvas.',
                    'example_content' => "Fitur Slicer:\n• Format Slicer: Vertical list, Dropdown, Tile (tombol kotak responsif)\n• Edit Interactions: Blokir filter pada kartu target tertentu agar tetap statis",
                    'exercise_checkpoints' => "Membuat slicer rentang tanggal dan dropdown cabang;;Mengatur 'Select All' dan 'Single Select';;Menggunakan fitur Edit Interactions pada visualisasi"
                ]
            ]
        ],
        [
            'number' => '05',
            'title' => 'Update Data & Pemeliharaan Sumber',
            'duration' => '45 menit',
            'lessons' => [
                [
                    'title' => 'Menambah Data Baru ke Sumber Serial Rutin',
                    'duration' => '20 menit',
                    'objective' => 'Memperbarui laporan otomatis saat data bulanan/harian baru ditambahkan.',
                    'concept' => 'Dengan menekan tombol "Refresh" di ribbon Home, Power BI mengulangi seluruh langkah Applied Steps pada data terbaru. Jika menggunakan konektor Folder, cukup letakkan file Excel baru ke folder tersebut lalu klik Refresh.',
                    'principle' => 'Pastikan tidak ada perubahan nama kolom atau susunan sheet pada file baru agar skrip M-Language tidak gagal.',
                    'example_content' => "Alur Pembaruan Bulanan:\n1. Masukkan 'Penjualan_April.xlsx' ke folder data\n2. Buka Power BI Desktop\n3. Klik icon 'Refresh' pada tab Home\n4. Semua visual, kartu KPI, dan grafik otomatis ter-update!",
                    'exercise_checkpoints' => "Melakukan refresh data manual di Power BI Desktop;;Memahami error 'The column was not found' jika header berubah;;Memeriksa log perubahan baris data"
                ],
                [
                    'title' => 'Merubah Address Folder Sumber Data (Data Source Settings)',
                    'duration' => '25 menit',
                    'objective' => 'Memperbaiki koneksi saat file atau folder data dipindahkan ke laptop lain.',
                    'concept' => 'Jika file proyek dipindahkan dari D:\\Lensa ke C:\\Users, jalur path absolut akan putus. Gunakan menu Data Source Settings -> Change Source untuk mengarahkan kembali ke path folder yang baru tanpa membuat ulang laporan.',
                    'principle' => 'Gunakan parameter path dinamis di Power Query jika dashboard sering berpindah antar komputer rekan kerja.',
                    'example_content' => "Langkah Memperbaiki Jalur Path:\n1. Klik Home -> Transform Data -> Data Source Settings\n2. Pilih path lama yang error\n3. Klik tombol 'Change Source...'\n4. Browse ke lokasi folder baru -> Klik OK -> Refresh.",
                    'exercise_checkpoints' => "Membuka dialog Data Source Settings;;Memperbarui file path yang berpindah lokasi;;Menggunakan Manage Parameters untuk path fleksibel"
                ]
            ]
        ],
        [
            'number' => '06',
            'title' => 'Rumus & Script DAX yang Umum Digunakan',
            'duration' => '1 jam 30 menit',
            'lessons' => [
                [
                    'title' => 'Rumus Logika: IF & SWITCH TRUE',
                    'duration' => '15 menit',
                    'objective' => 'Membuat logika percabangan kondisional yang bersih dan efisien.',
                    'concept' => 'Fungsi IF mengevaluasi kondisi True/False. Jika kondisi memiliki lebih dari 3 tingkat, gunakan SWITCH(TRUE(), ...) yang jauh lebih mudah dibaca dan cepat dieksekusi dibanding nested IF yang berbelit-belit.',
                    'principle' => 'Gunakan SWITCH(TRUE(), ...) untuk mengklasifikasikan rentang umur, strata performa, atau kategori omset.',
                    'example_content' => "Contoh DAX SWITCH:\nKategori_Omset = \nSWITCH(\n    TRUE(),\n    Transaksi[Nilai] >= 100000000, \"Platinum\",\n    Transaksi[Nilai] >= 50000000, \"Gold\",\n    Transaksi[Nilai] >= 10000000, \"Silver\",\n    \"Bronze\"\n)",
                    'exercise_checkpoints' => "Menulis kondisi IF dua cabang;;Mengganti IF bertingkat dengan sintaks SWITCH(TRUE());;Menentukan nilai fallback default di parameter terakhir"
                ],
                [
                    'title' => 'Rumus Agregasi & Modifikasi Filter: SUM vs CALCULATE',
                    'duration' => '20 menit',
                    'objective' => 'Menguasai CALCULATE sebagai fungsi terpenting di Power BI.',
                    'concept' => 'Fungsi SUM hanya menjumlahkan baris yang aktif. CALCULATE adalah satu-satunya fungsi yang bisa memodifikasi atau menimpa Filter Context yang ada (contoh: menghitung penjualan khusus cabang Jakarta meskipun slicer memilih cabang lain).',
                    'principle' => 'CALCULATE adalah jantung dari 90% kalkulasi analitik tingkat lanjut di Power BI.',
                    'example_content' => "Sintaks CALCULATE:\nPenjualan Jakarta = \nCALCULATE(\n    [Total Penjualan],\n    DimCabang[Kota] = \"Jakarta\"\n)\n\nPersen Dari Total = \nDIVIDE([Total Penjualan], CALCULATE([Total Penjualan], ALL(Transaksi)))",
                    'exercise_checkpoints' => "Memahami cara kerja CALCULATE;;Menggunakan fungsi ALL untuk menghapus filter;;Menghitung kontribusi persentase terhadap total keseluruhan"
                ],
                [
                    'title' => 'Rumus Teks: CONCATENATE, FORMAT, dan String Manipulation',
                    'duration' => '15 menit',
                    'objective' => 'Menggabungkan teks informasi dan memformat angka secara dinamis.',
                    'concept' => 'Gunakan operator & atau CONCATENATE untuk menggabungkan nama depan dan belakang. Gunakan fungsi FORMAT untuk mengubah angka numerik menjadi label mata uang atau tanggal yang siap ditampilkan di judul grafik dinamis.',
                    'principle' => 'Hasil fungsi FORMAT selalu bertipe Text. Jangan gunakan kolom hasil FORMAT untuk sumbu angka kalkulasi.',
                    'example_content' => "Contoh Judul Dinamis:\nJudulDashboard = \"Laporan Penjualan Bulan \" & SELECTEDVALUE(DimDate[Bulan], \"Semua Bulan\")\n\nFormat Rupiah = FORMAT([Total Penjualan], \"Rp #,##0\")",
                    'exercise_checkpoints' => "Menggabungkan dua string dengan operator &;;Mengatur format angka ke format Rupiah/Persentase;;Membuat judul grafik dinamis berdasarkan filter yang dipilih"
                ],
                [
                    'title' => 'Rumus Relasi: RELATED & RELATEDTABLE',
                    'duration' => '20 menit',
                    'objective' => 'Mengambil nilai dari tabel lain yang sudah memiliki hubungan relasi.',
                    'concept' => 'RELATED digunakan di sisi "Many" untuk mengambil 1 nilai spesifik dari sisi "One" (mirip VLOOKUP otomatis tanpa komputasi berat). Sebaliknya, RELATEDTABLE digunakan di sisi "One" untuk mengambil seluruh tabel baris terkait di sisi "Many".',
                    'principle' => 'RELATED hanya bekerja jika kedua tabel sudah dihubungkan relasi aktif di Model View.',
                    'example_content' => "Contoh di FactPenjualan (Many side):\nHargaSatuan = RELATED(DimProduk[HargaStandard])\nNamaKategori = RELATED(DimProduk[Kategori])",
                    'exercise_checkpoints' => "Menggunakan RELATED untuk menarik data referensi;;Memahami syarat relasi aktif agar formula berfungsi;;Mengetahui perbedaan konteks RELATED vs RELATEDTABLE"
                ],
                [
                    'title' => 'Rumus Waktu: DATEDIFF, DATEADD, dan YTD',
                    'duration' => '20 menit',
                    'objective' => 'Menghitung durasi selisih waktu dan pertumbuhan periode sebelumnya.',
                    'concept' => 'DATEDIFF menghitung selisih antara dua tanggal (dalam satuan DAY, MONTH, atau YEAR). Fungsi Time Intelligence seperti TOTALYTD atau DATEADD memungkinkan perbandingan performa bulan ini dibanding bulan lalu (MoM) secara instan.',
                    'principle' => 'Fungsi Time Intelligence mewajibkan adanya tabel kalender standar yang terhubung dengan relasi 1:* ke tanggal transaksi.',
                    'example_content' => "Kalkulasi Waktu:\nLama Pengiriman (Hari) = DATEDIFF(Transaksi[TglKirim], Transaksi[TglSampai], DAY)\n\nPenjualan Bulan Lalu = \nCALCULATE(\n    [Total Penjualan],\n    DATEADD(DimDate[Date], -1, MONTH)\n)",
                    'exercise_checkpoints' => "Menghitung selisih hari dengan DATEDIFF;;Menerapkan TOTALYTD untuk akumulasi tahunan;;Membuat metrik pertumbuhan dibanding periode lalu"
                ]
            ]
        ],
        [
            'number' => '07',
            'title' => 'Publish & Distribusi Laporan',
            'duration' => '45 menit',
            'lessons' => [
                [
                    'title' => 'Publish Laporan ke Power BI Service (Cloud)',
                    'duration' => '25 menit',
                    'objective' => 'Mempublikasikan file .pbix ke portal cloud agar bisa diakses lewat browser dan mobile.',
                    'concept' => 'Tombol Publish di Power BI Desktop mengunggah dataset dan laporan ke Power BI Service (app.powerbi.com). Di cloud, pengguna tidak perlu menginstal aplikasi desktop untuk melihat, memfilter, dan berinteraksi dengan visual.',
                    'principle' => 'Pilih Workspace tim yang sesuai sebelum menekan tombol Publish. Jangan unggah data rahasia ke "My Workspace" pribadi.',
                    'example_content' => "Langkah Publikasi:\n1. Klik tombol 'Publish' di ujung kanan Home ribbon\n2. Masukkan akun organisasi/bisnis\n3. Pilih Workspace: 'Finance & Operasional Workspace'\n4. Klik Select -> Tunggu status 'Success!' dengan tautan web langsung.",
                    'exercise_checkpoints' => "Melakukan publish ke Power BI Service;;Membuka laporan interaktif melalui browser;;Menguji cross-filtering pada tampilan web"
                ],
                [
                    'title' => 'Membuat Dashboard & Manajemen Hak Akses Workspace',
                    'duration' => '20 menit',
                    'objective' => 'Menyematkan visual kunci ke dashboard eksekutif dan mengelola perizinan pengguna.',
                    'concept' => 'Di Power BI Service, "Report" bisa terdiri dari banyak halaman detail, sedangkan "Dashboard" adalah kanvas 1 halaman yang mengumpulkan pin visual paling penting dari berbagai laporan. Hak akses workspace dibagi menjadi Admin, Member, Contributor, dan Viewer.',
                    'principle' => 'Berikan peran "Viewer" untuk pengguna yang hanya bertugas membaca laporan tanpa izin mengubah formula data.',
                    'example_content' => "Tingkatan Hak Akses:\n• Admin: Mengelola izin, menghapus workspace\n• Contributor: Dapat membuat dan mengedit laporan\n• Viewer: Hanya membaca data dan mengekspor visual yang diizinkan",
                    'exercise_checkpoints' => "Menyematkan (Pin) visual ke Dashboard;;Memahami perbedaan Report vs Dashboard di cloud;;Mengatur peran Viewer untuk pengguna akhir"
                ]
            ]
        ],
        [
            'number' => '08',
            'title' => 'Tips Performa & Praktik Industri',
            'duration' => '45 menit',
            'lessons' => [
                [
                    'title' => 'Optimasi Performa & Ukuran File Dashboard',
                    'duration' => '25 menit',
                    'objective' => 'Membuat dashboard berjalan cepat dan hemat memori saat dibuka pengguna.',
                    'concept' => 'Ukuran file Power BI ditentukan oleh kardinalitas kolom (jumlah nilai unik). Kolom tanggal-waktu (timestamp detik) atau ID acak memakan memori terbesar. Hapus kolom yang tidak ditampilkan, pisahkan waktu dan tanggal, dan manfaatkan Performance Analyzer untuk mengecek visual yang lambat.',
                    'principle' => 'Golden Rule: Jika kolom tidak pernah dipakai di visual, filter, atau relasi, segera hapus di Power Query.',
                    'example_content' => "Checklist Audit Performa:\n1. Buka View -> Performance Analyzer\n2. Klik 'Start Recording' lalu 'Refresh visuals'\n3. Periksa visual mana yang membutuhkan waktu render >1000ms\n4. Hapus kolom datetime presisi tinggi yang tidak diperlukan.",
                    'exercise_checkpoints' => "Menggunakan Performance Analyzer untuk benchmarking visual;;Menghapus kolom berdensitas tinggi yang tidak terpakai;;Memisahkan DateTime menjadi Date dan Time terpisah"
                ],
                [
                    'title' => 'Ekspor PDF/PPT & Pengaturan Schedule Refresh Otomatis',
                    'duration' => '20 menit',
                    'objective' => 'Mengekspor laporan statis untuk presentasi dan menjadwalkan pembaharuan berkala via Gateway.',
                    'concept' => 'Laporan Power BI dapat diekspor menjadi dokumen PDF atau slide PowerPoint untuk bahan rapat direksi. Untuk database internal kantor (on-premise), pasang On-premises Data Gateway agar Power BI Service dapat memperbarui data otomatis tiap dini hari.',
                    'principle' => 'Gunakan On-Premises Data Gateway dalam mode Standard untuk pembaruan terjadwal data kantor tanpa perlu menyalakan laptop.',
                    'example_content' => "Opsi Distribusi:\n• File -> Export -> Export to PDF\n• Jadwal Refresh di Power BI Service: Setel jam 06.00 WIB setiap hari kerja\n• Notifikasi email otomatis jika proses refresh mengalami kegagalan.",
                    'exercise_checkpoints' => "Mengekspor halaman visual ke PDF;;Memahami fungsi On-Premises Data Gateway;;Mengatur frekuensi scheduled refresh harian"
                ]
            ]
        ]
    ];

    foreach ($pbiModulesData as $mIndex => $m) {
        // Module 01 and 02 are FREE, 03-08 are PRO
        $mTier = in_array($m['number'], ['01', '02']) ? 'free' : 'pro';
        $stmtModule->execute([
            $pbiId,
            $m['number'],
            $m['title'],
            count($m['lessons']),
            $m['duration'],
            0,
            $mTier
        ]);
        $modId = (int)$pdo->lastInsertId();

        foreach ($m['lessons'] as $lIndex => $l) {
            $stmtLesson->execute([
                $modId,
                $l['title'],
                $l['duration'],
                0,
                $l['objective'],
                $l['concept'],
                $l['principle'],
                $l['example_content'],
                $l['exercise_checkpoints'],
                $mTier
            ]);
        }
    }

    // -------------------------------------------------------------
    // COURSE 2: Excel untuk Laporan yang Rapi (excel-fondasi)
    // -------------------------------------------------------------
    $stmtCourse->execute([
        'excel-fondasi',
        'Excel · Beginner to Intermediate',
        'Excel untuk Laporan yang Rapi',
        'Susun → Bersihkan → Ringkas',
        'Bangun tabel kerja yang konsisten, kuasai teknik pembersihan data, formula pencarian modern (XLOOKUP), serta otomasi Power Query sebelum masuk ke visual.',
        68,
        15,
        '6 jam 20 menit',
        'Berjalan',
        'free'
    ]);
    $excelId = (int)$pdo->lastInsertId();

    $excelModulesData = [
        [
            'number' => '01',
            'title' => 'Struktur Tabel Kerja Standar Bisnis',
            'duration' => '1 jam',
            'lessons' => [
                [
                    'title' => 'Prinsip Satu Kolom Satu Jenis Informasi',
                    'duration' => '20 menit',
                    'objective' => 'Menghindari pencampuran data teks, angka, dan tanggal dalam satu kolom.',
                    'concept' => 'Tabel kerja yang sehat memiliki struktur tabular: setiap baris mewakili satu kejadian/entitas, dan setiap kolom mewakili satu atribut spesifik dengan jenis data seragam. Hindari menggabungkan format tanggal dan status dalam kolom yang sama.',
                    'principle' => 'Struktur data yang rapi di awal menghemat 90% waktu pembuatan formula dan grafik di kemudian hari.',
                    'example_content' => "Struktur Benar:\nTanggal    | NoPolisi | BiayaBBM\n2026-08-30 | B1234GA  | 250000\n\nStruktur Salah:\nInfoOperasional\n2026-08-30 - B1234GA (Rp 250.000)",
                    'exercise_checkpoints' => "Memisahkan informasi majemuk menjadi kolom atomik;;Memverifikasi konsistensi jenis data di setiap kolom;;Menghilangkan keterangan manual di dalam sel angka"
                ],
                [
                    'title' => 'Header Unik & Menghindari Merge Cells',
                    'duration' => '20 menit',
                    'objective' => 'Memahami mengapa merged cells merusak formula, filter, dan kompatibilitas database.',
                    'concept' => 'Merge Cells (penggabungan sel) membuat sel di sebelahnya bernilai null/kosong. Hal ini mematahkan fungsi sortir, filter otomatis, dan membuat formula referensi gagal. Sebagai alternatif presentasi, gunakan "Center Across Selection".',
                    'principle' => 'DILARANG keras melakukan merge cells pada area tabel data.',
                    'example_content' => "Alternatif Merge Cells:\n1. Seleksi rentang sel yang ingin ditengahkan (misal A1:D1)\n2. Tekan Ctrl + 1 (Format Cells)\n3. Tab Alignment -> Horizontal: pilih 'Center Across Selection'. Teks berada di tengah tanpa merusak struktur sel!",
                    'exercise_checkpoints' => "Menghilangkan seluruh merge cells di tabel data;;Menggunakan Center Across Selection untuk judul laporan;;Memastikan setiap header kolom memiliki nama unik"
                ],
                [
                    'title' => 'Mengonversi Range Biasa Menjadi Official Excel Table (Ctrl + T)',
                    'duration' => '20 menit',
                    'objective' => 'Memanfaatkan fitur Structured Reference dan ekspansi dinamis tabel resmi Excel.',
                    'concept' => 'Dengan menekan shortcut Ctrl + T, range biasa bertransformasi menjadi Official Table. Keunggulannya: otomatis memperluas formula saat ada baris baru, format zebra yang rapi, dan penulisan formula yang mudah dibaca seperti [@Harga] * [@Qty].',
                    'principle' => 'Selalu beri nama tabel resmi di tab Table Design (contoh: tbl_transaksi, bukan Table1).',
                    'example_content' => "Formula Structured Reference:\n=[@[Jumlah Unit]] * [@[Tarif Sewa]]\nJauh lebih jelas dan mudah diaudit dibanding =C2*D2!",
                    'exercise_checkpoints' => "Mengubah rentang data menjadi Table dengan Ctrl+T;;Memberi nama tabel yang deskriptif di Table Design;;Menambahkan baris baru dan memeriksa ekspansi formula otomatis"
                ]
            ]
        ],
        [
            'number' => '02',
            'title' => 'Pembersihan Data (Data Cleansing)',
            'duration' => '1 jam 15 menit',
            'lessons' => [
                [
                    'title' => 'Membersihkan Spasi Liar dengan TRIM & CLEAN',
                    'duration' => '25 menit',
                    'objective' => 'Mengeliminasi spasi ganda dan karakter tak terlihat yang menyebabkan lookup gagal.',
                    'concept' => 'Spasi di awal atau akhir teks (leading/trailing space) sering tidak kasat mata tetapi menyebabkan pencocokan VLOOKUP gagal ("Jakarta " tidak sama dengan "Jakarta"). Fungsi TRIM membuang semua spasi ekstra, dan CLEAN membuang karakter non-printable.',
                    'principle' => 'Terapkan =TRIM(CLEAN(A2)) pada data yang diekspor dari aplikasi sistem lama.',
                    'example_content' => "Contoh Perbaikan:\nNilai Kotor: '  PT Jaya Mandiri  '\nFormula: =TRIM(A2)\nHasil Bersih: 'PT Jaya Mandiri'",
                    'exercise_checkpoints' => "Mengidentifikasi spasi tersembunyi yang membuat rumus gagal;;Menerapkan fungsi TRIM pada kolom teks nama;;Memastikan pencarian XLOOKUP berhasil setelah data dibersihkan"
                ],
                [
                    'title' => 'Memisahkan Kolom dengan Text to Columns & Flash Fill',
                    'duration' => '25 menit',
                    'objective' => 'Memecah nama lengkap, kode gabungan, atau alamat menjadi bagian-bagian terpisah.',
                    'concept' => 'Text to Columns memecah data berdasarkan pemisah tetap (koma, titik dua, strip, spasi). Flash Fill (Ctrl + E) secara cerdas mempelajari pola ketikan Anda untuk mengekstrak bagian teks tanpa perlu menulis formula kompleks.',
                    'principle' => 'Gunakan Flash Fill (Ctrl+E) untuk pemisahan instan sekali pakai; gunakan Text to Columns untuk data teratur.',
                    'example_content' => "Contoh Flash Fill (Ctrl+E):\nKolom Asli: 'Andi Saputra (Driver)'\nKetik di sel samping: 'Andi Saputra'\nTekan Ctrl + E -> Seluruh baris di bawahnya otomatis terekstrak!",
                    'exercise_checkpoints' => "Menggunakan Text to Columns dengan Delimiter koma/spasi;;Mengekstrak data otomatis dengan shortcut Flash Fill (Ctrl+E);;Memverifikasi tidak ada kolom yang tertimpa"
                ],
                [
                    'title' => 'Menghapus Duplikat & Membangun Validasi Data Dropdown',
                    'duration' => '25 menit',
                    'objective' => 'Menghapus data ganda dan mencegah salah ketik dengan Data Validation list.',
                    'concept' => 'Fitur Remove Duplicates memastikan entitas (seperti daftar armada atau nomor polisi) bersifat unik. Fitur Data Validation -> List membatasi input pengguna hanya pada pilihan dropdown yang telah ditentukan.',
                    'principle' => 'Cegah typo sejak awal dengan dropdown daripada harus membersihkan ribuan kesalahan ejaan di akhir bulan.',
                    'example_content' => "Membuat Dropdown Status:\n1. Seleksi kolom Status\n2. Buka tab Data -> Data Validation\n3. Allow: List\n4. Source: Tersedia, Dalam Dinas, Bengkel Maint, Cuti",
                    'exercise_checkpoints' => "Menjalankan Remove Duplicates pada kolom kunci;;Membuat dropdown list dengan Data Validation;;Menguji pesan error saat ada nilai yang tidak valid diinput"
                ]
            ]
        ],
        [
            'number' => '03',
            'title' => 'Formula Analisis Esensial',
            'duration' => '1 jam 30 menit',
            'lessons' => [
                [
                    'title' => 'Pencarian Modern dengan XLOOKUP (Menggantikan VLOOKUP)',
                    'duration' => '25 menit',
                    'objective' => 'Mengambil data referensi ke kiri atau ke kanan tanpa batas indeks kolom.',
                    'concept' => 'XLOOKUP adalah penerus modern VLOOKUP. Kelebihannya: bisa mencari ke arah kiri, tidak memerlukan nomor indeks kolom manual, default exact match (tidak butuh FALSE), dan memiliki parameter if_not_found bawaan untuk mencegah error #N/A.',
                    'principle' => 'Tinggalkan VLOOKUP tradisional jika Anda menggunakan Excel versi 2021 atau Microsoft 365.',
                    'example_content' => "Sintaks XLOOKUP:\n=XLOOKUP(lookup_value, lookup_array, return_array, [if_not_found])\n\nContoh Kasus:\n=XLOOKUP(B2, tbl_driver[no_sim], tbl_driver[nama_driver], \"Driver Tidak Ditemukan\")",
                    'exercise_checkpoints' => "Memahami kelemahan VLOOKUP dibanding XLOOKUP;;Menulis formula XLOOKUP untuk mengambil data dari tabel referensi;;Mengatur pesan kustom if_not_found untuk menggantikan #N/A"
                ],
                [
                    'title' => 'Agregasi Multi-Kriteria: SUMIFS & COUNTIFS',
                    'duration' => '25 menit',
                    'objective' => 'Menghitung total nilai dan frekuensi kejadian berdasarkan beberapa syarat sekaligus.',
                    'concept' => 'SUMIFS menjumlahkan angka jika memenuhi satu atau lebih kondisi (misal: Total Biaya Servis untuk Mobil Jenis "Pickup" di Tahun 2024). COUNTIFS menghitung jumlah baris yang memenuhi kriteria.',
                    'principle' => 'Ingat urutan parameter SUMIFS: sum_range diletakkan di parameter pertama, diikuti pasangan criteria_range dan criteria.',
                    'example_content' => "Formula SUMIFS:\n=SUMIFS(tbl_transaksi[Nominal], tbl_transaksi[Status], \"Lunas\", tbl_transaksi[Tahun], 2024)",
                    'exercise_checkpoints' => "Menghitung total bersyarat dengan SUMIFS multi-kondisi;;Menghitung frekuensi transaksi dengan COUNTIFS;;Menggunakan wildcard tanda bintang (*) untuk kriteria teks fleksibel"
                ],
                [
                    'title' => 'Menangani Error dengan Elegan Menggunakan IFERROR',
                    'duration' => '20 menit',
                    'objective' => 'Mencegah laporan terlihat kotor oleh tulisan #N/A, #VALUE!, atau #DIV/0!.',
                    'concept' => 'Tampilan laporan bisnis yang dipenuhi kode error membuat pembaca meragukan validitas data. Bungkus formula berisiko dengan IFERROR untuk menampilkan nilai 0, tanda strip (-), atau teks keterangan ramah.',
                    'principle' => 'Gunakan IFERROR hanya pada tahap akhir penyajian setelah formula terbukti benar saat dites.',
                    'example_content' => "Contoh IFERROR:\n=IFERROR(C2/D2, 0)\n=IFERROR(XLOOKUP(A2, tbl_data[ID], tbl_data[Nilai]), \"Data Belum Masuk\")",
                    'exercise_checkpoints' => "Mendeteksi penyebab error #N/A dan #DIV/0!;;Membungkus formula pembagian dan lookup dengan IFERROR;;Menampilkan nilai default nol atau teks pengganti"
                ]
            ]
        ],
        [
            'number' => '04',
            'title' => 'Otomasi dengan Power Query di Excel',
            'duration' => '1 jam 15 menit',
            'lessons' => [
                [
                    'title' => 'Mengenal Power Query di Excel (Get & Transform)',
                    'duration' => '25 menit',
                    'objective' => 'Mengotomatiskan pembersihan data berulang tanpa perlu menulis makro VBA.',
                    'concept' => 'Power Query yang tertanam di tab Data Excel (Get Data) memiliki fungsi identik dengan Power BI. Sekali langkah transformasi disimpan, setiap kali data baru masuk cukup klik Data -> Refresh All.',
                    'principle' => 'Ganti pekerjaan manual copy-paste mingguan dengan query otomatis di Power Query.',
                    'example_content' => "Alur Kerja:\nData Tab -> From Table/Range -> Buka Power Query Editor -> Hapus baris kosong, ganti tipe data -> Close & Load to Table.",
                    'exercise_checkpoints' => "Membuka Power Query Editor dari tabel Excel;;Merekam langkah-langkah Applied Steps;;Melakukan Close & Load kembali ke lembar kerja Excel"
                ],
                [
                    'title' => 'Unpivot Columns: Mengubah Tabel Laporan Menjadi Tabel Database',
                    'duration' => '25 menit',
                    'objective' => 'Menormalkan data dengan kolom bulan melebar (cross-tab) menjadi format baris vertikal.',
                    'concept' => 'Tabel laporan yang memiliki kolom Jan, Feb, Mar, Apr melebar ke samping sangat sulit dianalisis dengan Pivot Table. Fitur "Unpivot Other Columns" di Power Query mengubahnya secara instan menjadi dua kolom rapi: "Bulan" dan "Nilai".',
                    'principle' => 'Selalu unpivot data horizontal agar menjadi data tabular siap olah.',
                    'example_content' => "Transformasi Unpivot:\nSebelum:\nProduk | Jan | Feb | Mar\nKopi   | 100 | 120 | 150\n\nSesudah Unpivot:\nProduk | Bulan | Nilai\nKopi   | Jan   | 100\nKopi   | Feb   | 120\nKopi   | Mar   | 150",
                    'exercise_checkpoints' => "Mengidentifikasi tabel yang perlu di-unpivot;;Menerapkan fitur Unpivot Other Columns di Power Query;;Memverifikasi struktur data vertikal baru"
                ],
                [
                    'title' => 'Menggabungkan Dua Tabel dengan Merge Queries (VLOOKUP Otomatis)',
                    'duration' => '25 menit',
                    'objective' => 'Melakukan join antar dua sumber data tanpa memperlambat file dengan ratusan baris rumus.',
                    'concept' => 'Merge Queries menggabungkan dua tabel berdasarkan kolom kunci yang sama, setara dengan LEFT OUTER JOIN di SQL. Hasil gabungan langsung menjadi kolom permanen tanpa membebani performa CPU.',
                    'principle' => 'Gunakan Merge Queries di Power Query saat mencocokkan lebih dari 10.000 baris data daripada menulis ribuan VLOOKUP.',
                    'example_content' => "Langkah Merge:\n1. Di Power Query: Home -> Merge Queries\n2. Pilih Tabel Transaksi dan Tabel Pelanggan\n3. Klik kolom 'ID_Pelanggan' di kedua tabel\n4. Expand kolom 'Nama Pelanggan' dan 'Kota'.",
                    'exercise_checkpoints' => "Melakukan Merge Queries Left Outer Join;;Memilih kolom yang ingin di-expand;;Membandingkan kecepatan refresh dibanding formula lookup manual"
                ]
            ]
        ],
        [
            'number' => '05',
            'title' => 'Pivot Table & Dynamic Summary',
            'duration' => '1 jam 20 menit',
            'lessons' => [
                [
                    'title' => 'Membuat Pivot Table Standar Bisnis',
                    'duration' => '25 menit',
                    'objective' => 'Meringkas ribuan baris transaksi menjadi laporan ringkas dalam hitungan detik.',
                    'concept' => 'Pivot Table mengelompokkan data berdasarkan Baris (Rows), Kolom (Columns), dan Nilai Agregat (Values). Ubah layout laporan menjadi Tabular Form agar mudah disalin dan dibaca.',
                    'principle' => 'Selalu gunakan Official Excel Table (Ctrl+T) sebagai data source Pivot agar rentang otomatis bertambah saat ada data baru.',
                    'example_content' => "Setup Tampilan Bisnis:\n1. Tab Design pada PivotTable Tools\n2. Report Layout -> Show in Tabular Form\n3. Subtotals -> Do Not Show Subtotals (atau letakkan di bawah)\n4. Number Format -> Format mata uang/angka ribuan.",
                    'exercise_checkpoints' => "Membuat Pivot Table dari tabel resmi;;Mengatur Report Layout ke Tabular Form;;Memformat angka dengan pemisah ribuan"
                ],
                [
                    'title' => 'Grouping Tanggal & Calculated Fields di Pivot Table',
                    'duration' => '25 menit',
                    'objective' => 'Mengelompokkan transaksi harian menjadi kuartal/tahun dan menambahkan rumus kalkulasi.',
                    'concept' => 'Klik kanan pada kolom tanggal di Pivot Table lalu pilih "Group" untuk mengelompokkan data ke level Bulan, Kuartal, dan Tahun secara instan. Fitur Calculated Field memungkinkan penambahan kalkulasi baru seperti komisi atau PPN.',
                    'principle' => 'Grouping tanggal bekerja sempurna jika tidak ada sel kosong atau teks typo pada kolom tanggal data asal.',
                    'example_content' => "Contoh Calculated Field:\nNama Field: Total_Setelah_Pajak\nFormula: = Nominal * 1.11",
                    'exercise_checkpoints' => "Mengelompokkan tanggal ke Tahun dan Bulan;;Membuat Calculated Field untuk menghitung pajak/margin;;Menyesuaikan formula field pada kalkulasi pivot"
                ],
                [
                    'title' => 'Membangun Dashboard Ringkas Interaktif dengan Slicer',
                    'duration' => '30 menit',
                    'objective' => 'Menghubungkan beberapa Pivot Table ke Slicer terpadu untuk dashboard satu halaman.',
                    'concept' => 'Slicer di Excel memberikan filter visual tombol yang menarik. Satu Slicer dapat mengendalikan beberapa Pivot Table sekaligus melalui pengaturan "Report Connections", menciptakan dashboard interaktif mini tanpa macro.',
                    'principle' => 'Gunakan Report Connections pada Slicer agar semua grafik dan pivot tabel bergerak serentak saat tombol diklik.',
                    'example_content' => "Langkah Report Connections:\n1. Klik Slicer (misal Slicer Divisi)\n2. Tab Slicer -> Report Connections\n3. Centang semua Pivot Table yang ada di sheet laporan\n4. Sekarang klik pada slicer akan memperbarui seluruh tabel dan grafik serentak!",
                    'exercise_checkpoints' => "Menyisipkan Slicer dan Timeline visual;;Mengaktifkan Report Connections untuk multi-pivot;;Merapikan tata letak dashboard 1 halaman"
                ]
            ]
        ]
    ];

    foreach ($excelModulesData as $mIndex => $m) {
        // All Excel Foundation modules are 100% FREE
        $mTier = 'free';
        $stmtModule->execute([
            $excelId,
            $m['number'],
            $m['title'],
            count($m['lessons']),
            $m['duration'],
            0,
            $mTier
        ]);
        $modId = (int)$pdo->lastInsertId();

        foreach ($m['lessons'] as $lIndex => $l) {
            $stmtLesson->execute([
                $modId,
                $l['title'],
                $l['duration'],
                0,
                $l['objective'],
                $l['concept'],
                $l['principle'],
                $l['example_content'],
                $l['exercise_checkpoints'],
                $mTier
            ]);
        }
    }

    // -------------------------------------------------------------
    // COURSE 3: SQL untuk Data Analyst (sql-analyst)
    // -------------------------------------------------------------
    $stmtCourse->execute([
        'sql-analyst',
        'SQL · Beginner to Intermediate',
        'SQL untuk Data Analyst',
        'SELECT → JOIN → Aggregate',
        'Ambil data bisnis yang tepat langsung dari basis data tanpa bergantung pada ekspor manual. Terhubung langsung dengan arena interaktif SQL Quest.',
        0,
        12,
        '7 jam',
        'Belum mulai',
        'freemium'
    ]);
    $sqlId = (int)$pdo->lastInsertId();

    $sqlModulesData = [
        [
            'number' => '01',
            'title' => 'Fondasi Query Data Relasional',
            'duration' => '1 jam 30 menit',
            'lessons' => [
                [
                    'title' => 'Pengenalan Perintah SELECT & Proyeksi Kolom',
                    'duration' => '20 menit',
                    'objective' => 'Menulis kueri pertama untuk mengambil atribut tertentu dari tabel basis data.',
                    'concept' => 'Perintah SELECT menentukan kolom apa saja yang ingin ditampilkan dalam hasil kueri. Hindari penggunaan SELECT * pada database produksi skala besar karena memboroskan bandwidth jaringan dan memperlambat I/O server.',
                    'principle' => 'Tuliskan nama kolom secara eksplisit (misal SELECT plat_nomor, jenis) dan gunakan huruf kapital pada kata kunci SQL.',
                    'example_content' => "-- Contoh Kueri Dasar:\nSELECT plat_nomor, merek_model, tahun, status_armada\nFROM armada_mobil;",
                    'exercise_checkpoints' => "Memahami struktur sintaks SELECT ... FROM ...;;Menampilkan kolom spesifik tanpa SELECT *;;Menjalankan kueri di SQL Quest Workspace"
                ],
                [
                    'title' => 'Memfilter Data Spesifik dengan Klausul WHERE',
                    'duration' => '25 menit',
                    'objective' => 'Menyaring baris data berdasarkan kriteria logika numerik dan string.',
                    'concept' => 'Klausul WHERE membatasi baris data yang dikembalikan. Operator yang umum digunakan meliputi perbandingan (=, !=, <, >, <=, >=), logika (AND, OR, NOT), serta pengecekan daftar (IN) dan rentang nilai (BETWEEN).',
                    'principle' => 'Kondisi AND mengharuskan kedua syarat terpenuhi; kondisi OR hanya membutuhkan minimal salah satu syarat terpenuhi.',
                    'example_content' => "-- Mencari armada yang aktif beroperasi:\nSELECT plat_nomor, merek_model, status_armada\nFROM armada_mobil\nWHERE status_armada = 'Tersedia' AND tipe_bbm = 'Solar Dex';",
                    'exercise_checkpoints' => "Menulis kondisi filter teks dengan tanda kutip tunggal;;Menggabungkan dua syarat dengan operator AND / OR;;Menggunakan operator IN (...) untuk pilihan jamak"
                ],
                [
                    'title' => 'Mengurutkan Hasil dengan ORDER BY & Membatasi Baris dengan LIMIT',
                    'duration' => '25 menit',
                    'objective' => 'Menyusun urutan ranking data dan mengambil top N records.',
                    'concept' => 'ORDER BY mengatur urutan hasil data secara membesar (ASC - default) atau mengecil (DESC). LIMIT membatasi jumlah baris yang ditampilkan, sangat berguna untuk mengambil data terbaru atau nilai tertinggi.',
                    'principle' => 'Urutan klausa dalam kueri harus patuh: SELECT -> FROM -> WHERE -> ORDER BY -> LIMIT.',
                    'example_content' => "-- 3 Armada Keluaran Terbaru:\nSELECT merek_model, tahun, tipe_bbm\nFROM armada_mobil\nORDER BY tahun DESC\nLIMIT 3;",
                    'exercise_checkpoints' => "Mengurutkan data numerik dan tanggal secara menurun (DESC);;Membatasi hasil ke 5 atau 10 baris teratas dengan LIMIT;;Memahami posisi urutan penulisan klausa SQL"
                ]
            ]
        ],
        [
            'number' => '02',
            'title' => 'Agregasi & Analisis Metrik Bisnis',
            'duration' => '1 jam 45 menit',
            'lessons' => [
                [
                    'title' => 'Fungsi Agregasi: COUNT, SUM, AVG, MIN, MAX',
                    'duration' => '25 menit',
                    'objective' => 'Menghitung statistik ringkasan data numerik dari satu tabel.',
                    'concept' => 'Fungsi agregat mengomputasi sekumpulan baris menjadi satu nilai ringkasan. COUNT menghitung banyaknya baris, SUM menjumlahkan total angka, AVG mencari nilai rata-rata, sedangkan MIN dan MAX mencari batas ekstrem.',
                    'principle' => 'COUNT(kolom) mengabaikan baris dengan nilai NULL, sedangkan COUNT(*) menghitung seluruh baris fisik tabel.',
                    'example_content' => "-- Ringkasan Nilai Tagihan:\nSELECT \n    COUNT(*) AS total_faktur,\n    SUM(nominal) AS total_tagihan_rp,\n    AVG(nominal) AS rata_rata_tagihan\nFROM invoice_tagihan;",
                    'exercise_checkpoints' => "Menghitung jumlah baris dengan COUNT(*);;Menghitung total uang dengan SUM dan memberi alias (AS);;Menghitung rata-rata nilai dengan AVG"
                ],
                [
                    'title' => 'Pengelompokan Kategori dengan GROUP BY',
                    'duration' => '30 menit',
                    'objective' => 'Menghitung metrik agregat untuk setiap kategori data bisnis.',
                    'concept' => 'Klausul GROUP BY membagi baris data ke dalam kelompok berdasarkan nilai kolom tertentu, lalu menjalankan fungsi agregat untuk setiap kelompok (seperti Pivot Table di SQL).',
                    'principle' => 'Setiap kolom non-agregat yang tercantum di SELECT WAJIB dituliskan dalam klausa GROUP BY.',
                    'example_content' => "-- Jumlah Karyawan per Posisi:\nSELECT posisi, COUNT(*) AS jumlah_orang\nFROM karyawan_hr\nGROUP BY posisi\nORDER BY jumlah_orang DESC;",
                    'exercise_checkpoints' => "Memahami aturan kolom di SELECT dan GROUP BY;;Mengelompokkan data berdasarkan satu atau dua kolom;;Mengurutkan hasil agregasi dari yang terbesar"
                ],
                [
                    'title' => 'Memfilter Hasil Agregat dengan HAVING',
                    'duration' => '25 menit',
                    'objective' => 'Membedakan penggunaan WHERE sebelum agregasi vs HAVING setelah agregasi.',
                    'concept' => 'WHERE menyaring baris individu sebelum perhitungan agregasi dilakukan. HAVING menyaring kelompok setelah perhitungan agregasi selesai (misal: hanya tampilkan posisi yang memiliki lebih dari 2 karyawan).',
                    'principle' => 'Jangan pernah meletakkan fungsi agregat di klausul WHERE (contoh salah: WHERE COUNT(*) > 1). Gunakan HAVING.',
                    'example_content' => "-- Posisi yang memiliki lebih dari 1 karyawan:\nSELECT posisi, COUNT(*) AS total\nFROM karyawan_hr\nGROUP BY posisi\nHAVING COUNT(*) > 1;",
                    'exercise_checkpoints' => "Mengetahui kapan menggunakan WHERE vs HAVING;;Menulis klausa HAVING dengan fungsi agregat;;Menggabungkan WHERE dan HAVING dalam satu kueri analitik"
                ]
            ]
        ],
        [
            'number' => '03',
            'title' => 'Relasi & Penggabungan Multi Tabel (JOIN)',
            'duration' => '2 jam',
            'lessons' => [
                [
                    'title' => 'Memahami Kunci Relasi (Primary Key & Foreign Key)',
                    'duration' => '25 menit',
                    'objective' => 'Mempelajari bagaimana tabel-tabel dalam database saling berhubungan.',
                    'concept' => 'Primary Key (PK) adalah identitas unik dari sebuah baris dalam tabel (misal id di tabel divisi). Foreign Key (FK) adalah kolom di tabel lain yang mereferensikan Primary Key tersebut (misal divisi_id di tabel karyawan_hr).',
                    'principle' => 'Pastikan tipe data Primary Key dan Foreign Key identik (misal sama-sama INT) untuk efisiensi indeks.',
                    'example_content' => "Skema Relasi:\ntabel divisi (id [PK], nama_divisi, lokasi)\n      ↑ (1)\n      │\n      └─── (Many)\ntabel karyawan_hr (id, nik, nama_lengkap, divisi_id [FK], posisi)",
                    'exercise_checkpoints' => "Mengidentifikasi Primary Key pada tabel master;;Mengidentifikasi Foreign Key pada tabel transaksi;;Memahami integritas referensial data"
                ],
                [
                    'title' => 'Penggabungan Data yang Cocok dengan INNER JOIN',
                    'duration' => '30 menit',
                    'objective' => 'Menggabungkan dua tabel dan hanya mengambil baris yang memiliki pasangan cocok di kedua tabel.',
                    'concept' => 'INNER JOIN mencari irisan antara dua tabel berdasarkan kondisi ON. Jika ada karyawan yang divisi_id-nya tidak terdaftar di tabel divisi, maka baris tersebut tidak akan muncul dalam hasil kueri.',
                    'principle' => 'Gunakan alias tabel singkat (misal k untuk karyawan_hr, d untuk divisi) untuk menjaga kueri tetap ringkas dan mudah dibaca.',
                    'example_content' => "-- Menampilkan Nama Karyawan Beserta Nama Divisi dan Lokasinya:\nSELECT \n    k.nik, \n    k.nama_lengkap, \n    k.posisi, \n    d.nama_divisi, \n    d.lokasi\nFROM karyawan_hr k\nINNER JOIN divisi d ON k.divisi_id = d.id;",
                    'exercise_checkpoints' => "Menulis sintaks INNER JOIN dengan kondisi ON;;Menggunakan alias tabel untuk prefix nama kolom;;Menguji kueri gabungan multi-tabel di SQL Quest"
                ],
                [
                    'title' => 'Menemukan Data yang Hilang dengan LEFT JOIN',
                    'duration' => '30 menit',
                    'objective' => 'Mengambil seluruh data tabel kiri meskipun tidak memiliki pasangan di tabel kanan.',
                    'concept' => 'LEFT JOIN (atau LEFT OUTER JOIN) mengembalikan semua baris dari tabel kiri. Jika tabel kanan tidak memiliki data yang cocok, nilainya diisi NULL. Teknik ini sangat berguna untuk mendeteksi data yang belum diproses (misal vendor yang belum pernah ada tagihan).',
                    'principle' => 'Untuk mencari entitas yang tidak aktif/tidak memiliki riwayat, gunakan LEFT JOIN dengan filter WHERE tabel_kanan.id IS NULL.',
                    'example_content' => "-- Menemukan Vendor yang Belum Memiliki Tagihan:\nSELECT v.id, v.nama_vendor, v.kategori\nFROM vendor v\nLEFT JOIN invoice_tagihan i ON v.id = i.vendor_id\nWHERE i.id IS NULL;",
                    'exercise_checkpoints' => "Memahami perbedaan hasil INNER JOIN vs LEFT JOIN;;Mendeteksi nilai NULL pada tabel kanan;;Menemukan record yang tidak memiliki relasi transaksi"
                ]
            ]
        ],
        [
            'number' => '04',
            'title' => 'Studi Kasus Bisnis & SQL Quest Challenge',
            'duration' => '1 jam 45 menit',
            'lessons' => [
                [
                    'title' => 'Studi Kasus 1: Audit Ketersediaan Armada Operasional',
                    'duration' => '25 menit',
                    'objective' => 'Menganalisis ketersediaan armada mobil dinas berdasarkan jenis kendaraan dan bahan bakar.',
                    'concept' => 'Menerapkan kombinasi WHERE, GROUP BY, dan ORDER BY pada tabel armada_mobil untuk memberikan laporan utilisasi armada kepada manajer operasional.',
                    'principle' => 'Laporan audit harus menyajikan angka yang dapat ditindaklanjuti, bukan sekadar daftar mentah.',
                    'example_content' => "-- Rekap Armada Siap Dinas per Jenis:\nSELECT \n    jenis, \n    COUNT(*) AS total_unit,\n    SUM(CASE WHEN status_armada = 'Tersedia' THEN 1 ELSE 0 END) AS unit_siap_pakai\nFROM armada_mobil\nGROUP BY jenis;",
                    'exercise_checkpoints' => "Menghitung distribusi armada per jenis kendaraan;;Mengidentifikasi unit yang sedang berada di bengkel;;Menyelesaikan challenge Quest Armada"
                ],
                [
                    'title' => 'Studi Kasus 2: Analisis Persebaran Karyawan HR & Status Kontrak',
                    'duration' => '25 menit',
                    'objective' => 'Menghitung komposisi karyawan aktif, kontrak, dan probation per divisi kerja.',
                    'concept' => 'Menggabungkan tabel karyawan_hr dan divisi untuk memetakan kekuatan tim di setiap lantai kantor HO.',
                    'principle' => 'Manfaatkan JOIN dan conditional aggregation untuk menghasilkan tabel matriks ringkas.',
                    'example_content' => "-- Jumlah Karyawan Aktif per Lokasi Lantai:\nSELECT \n    d.lokasi, \n    d.nama_divisi, \n    COUNT(k.id) AS total_personel\nFROM divisi d\nLEFT JOIN karyawan_hr k ON d.id = k.divisi_id AND k.status_karyawan = 'Aktif'\nGROUP BY d.lokasi, d.nama_divisi;",
                    'exercise_checkpoints' => "Menggabungkan tabel HR dengan divisi;;Memfilter status kepegawaian aktif vs probation;;Menyelesaikan challenge Quest Karyawan"
                ],
                [
                    'title' => 'Studi Kasus 3: Rekonsiliasi Tagihan Vendor & Status Pembayaran',
                    'duration' => '25 menit',
                    'objective' => 'Menghitung total utang usaha kepada vendor yang belum dibayar atau sedang diproses.',
                    'concept' => 'Menggabungkan tabel vendor dan invoice_tagihan untuk menyajikan laporan aging payable dan memprioritaskan vendor dengan nilai tagihan terbesar.',
                    'principle' => 'Selalu format angka nominal dengan jelas dan urutkan dari nilai eksposur risiko terbesar.',
                    'example_content' => "-- Vendor dengan Tagihan Belum Lunas:\nSELECT \n    v.nama_vendor,\n    COUNT(i.id) AS jumlah_faktur,\n    SUM(i.nominal) AS total_tertunggak_rp\nFROM vendor v\nINNER JOIN invoice_tagihan i ON v.id = i.vendor_id\nWHERE i.status_bayar != 'Lunas'\nGROUP BY v.nama_vendor\nORDER BY total_tertunggak_rp DESC;",
                    'exercise_checkpoints' => "Menghitung akumulasi tagihan belum lunas per vendor;;Mengurutkan risiko utang usaha terbesar;;Menyelesaikan challenge Quest Finansial"
                ]
            ]
        ]
    ];

    foreach ($sqlModulesData as $mIndex => $m) {
        // SQL Module 01 is FREE, 02-04 are PRO
        $mTier = ($m['number'] === '01') ? 'free' : 'pro';
        $stmtModule->execute([
            $sqlId,
            $m['number'],
            $m['title'],
            count($m['lessons']),
            $m['duration'],
            0,
            $mTier
        ]);
        $modId = (int)$pdo->lastInsertId();

        foreach ($m['lessons'] as $lIndex => $l) {
            $stmtLesson->execute([
                $modId,
                $l['title'],
                $l['duration'],
                0,
                $l['objective'],
                $l['concept'],
                $l['principle'],
                $l['example_content'],
                $l['exercise_checkpoints'],
                $mTier
            ]);
        }
    }

    // -------------------------------------------------------------
    // COURSE 4: Java Fundamental hingga Enterprise OOP (java-fundamental)
    // -------------------------------------------------------------
    $stmtCourse->execute([
        'java-fundamental',
        'Java · Beginner to Advanced',
        'Pemrograman Java Fundamental hingga Enterprise OOP',
        'Sintaks Dasar → OOP (Class/Object) → Collections → JDBC Backend',
        'Kuasai fondasi bahasa Java modern, paradigma Object-Oriented Programming (OOP) enterprise, penanganan error tangguh, manipulasi Collections framework, hingga koneksi basis data relasional.',
        0,
        18,
        '12 jam 45 menit',
        'Berjalan',
        'freemium'
    ]);
    $javaId = (int)$pdo->lastInsertId();

    $javaModulesData = [
        [
            'number' => '01',
            'title' => 'Fondasi Bahasa Java & Algoritma',
            'duration' => '2 jam 30 menit',
            'lessons' => [
                [
                    'title' => 'Arsitektur JVM, JRE, JDK, dan Program Pertama',
                    'duration' => '30 menit',
                    'objective' => 'Memahami siklus kompilasi bytecode Java dan eksekusi lintas platform Write Once, Run Anywhere (WORA).',
                    'concept' => 'Java adalah bahasa berorientasi objek yang dikompilasi menjadi bytecode (.class) oleh compiler javac. Bytecode ini kemudian dieksekusi oleh Java Virtual Machine (JVM). JDK (Java Development Kit) memuat compiler dan perkakas pengembang, sedangkan JRE (Java Runtime Environment) menyediakan runtime untuk menjalankan aplikasi.',
                    'principle' => 'Nama file sumber .java harus sama persis dengan nama public class di dalamnya (case-sensitive).',
                    'example_content' => "// Program Pertama: HelloWorld.java\npublic class HelloWorld {\n    public static void main(String[] args) {\n        System.out.println(\"Halo Dunia Industri Java!\");\n    }\n}",
                    'exercise_checkpoints' => "Memahami perbedaan JDK vs JRE vs JVM;;Mengetahui fungsi method signature public static void main;;Berhasil mengkompilasi file .java dengan javac dan menjalankannya dengan java"
                ],
                [
                    'title' => 'Tipe Data Primitif, Variabel, dan Type Casting',
                    'duration' => '40 menit',
                    'objective' => 'Memilih tipe data yang tepat (byte, short, int, long, float, double, boolean, char) dan konversi tipe data.',
                    'concept' => 'Java adalah bahasa statically-typed di mana setiap variabel harus memiliki deklarasi tipe yang pasti. Konversi tipe data dapat terjadi secara implisit (widening casting dari int ke double) atau eksplisit (narrowing casting dari double ke int menggunakan casting operator).',
                    'principle' => 'Gunakan BigDecimal untuk kalkulasi nilai moneter/keuangan presisi guna mencegah galat floating-point binary IEEE 754.',
                    'example_content' => "int idBarang = 101;\ndouble hargaSatuan = 1250000.50;\nboolean statusTersedia = true;\n\n// Explicit Casting (Narrowing)\nint hargaBulat = (int) hargaSatuan;\nSystem.out.println(\"Harga Bulat: \" + hargaBulat); // 1250000",
                    'exercise_checkpoints' => "Menghafal 8 tipe data primitif Java;;Menghindari overflow pada tipe data integer;;Mempraktikkan widening vs narrowing type casting"
                ],
                [
                    'title' => 'Struktur Kontrol Alur: Logika IF-ELSE & Looping',
                    'duration' => '40 menit',
                    'objective' => 'Membangun alur algoritma percabangan kondisi dan iterasi perulangan efisien.',
                    'concept' => 'Percabangan dikendalikan oleh pernyataan if, else if, else, serta switch-case (termasuk Switch Expression modern di Java 14+). Perulangan didukung oleh for loop standar, enhanced for-each loop untuk array/koleksi, while loop, dan do-while loop.',
                    'principle' => 'Pilihlah enhanced for-each loop saat hanya perlu membaca seluruh elemen array tanpa memerlukan manipulasi indeks.',
                    'example_content' => "// Enhanced For Loop & Switch Expression\nString[] peranUser = {\"ADMIN\", \"STAFF\", \"GUEST\"};\n\nfor (String peran : peranUser) {\n    String hakAkses = switch (peran) {\n        case \"ADMIN\" -> \"Akses Penuh Server\";\n        case \"STAFF\" -> \"Akses Input Data\";\n        default -> \"Akses Baca Saja\";\n    };\n    System.out.println(peran + \" : \" + hakAkses);\n}",
                    'exercise_checkpoints' => "Menulis kondisi logika majemuk dengan operator && dan ||;;Menggunakan switch expression modern dengan lambda arrow (->);;Menghindari infinite loop pada while loop"
                ],
                [
                    'title' => 'Fungsi (Methods), Parameter Passing, dan Return Value',
                    'duration' => '40 menit',
                    'objective' => 'Memecah kode menjadi blok method modular yang dapat digunakan kembali (reusable).',
                    'concept' => 'Method di Java terdiri atas return type, nama method, daftar parameter, dan body. Java selalu menerapkan konsep pass-by-value saat meneruskan argumen ke dalam method (untuk tipe referensi objek, yang disalin adalah nilai referensi alamat memori objek tersebut).',
                    'principle' => 'Satu method sebaiknya hanya menjalankan satu tanggung jawab spesifik (Single Responsibility Principle).',
                    'example_content' => "public class KalkulatorBisnis {\n    public static double hitungPpn(double subtotal, double tarifPersen) {\n        return subtotal * (tarifPersen / 100.0);\n    }\n\n    public static void main(String[] args) {\n        double pajak = hitungPpn(5000000, 11.0);\n        System.out.println(\"Nilai PPN: Rp \" + pajak);\n    }\n}",
                    'exercise_checkpoints' => "Memahami method dengan void vs tipe kembalian (return);;Memahami mekanisme pass-by-value pada Java;;Mendefinisikan parameter formal dan argumen aktual"
                ]
            ]
        ],
        [
            'number' => '02',
            'title' => 'Paradigma Object-Oriented Programming (OOP) Dasar',
            'duration' => '2 jam 15 menit',
            'lessons' => [
                [
                    'title' => 'Fondasi Class, Object, dan Instansiasi Memori',
                    'duration' => '45 menit',
                    'objective' => 'Memahami cetak biru (Class) dan wujud nyata (Object) dalam memori aplikasi.',
                    'concept' => 'Class adalah blueprint atau cetakan yang mendefinisikan state (variabel/atribut) dan behavior (method). Object adalah instansiasi nyata dari class yang dialokasikan di Heap memory menggunakan kata kunci new, sedangkan variabel referensinya disimpan di Stack memory.',
                    'principle' => 'Kelompokkan atribut dan fungsi yang saling berkaitan erat ke dalam satu kelas entitas yang utuh.',
                    'example_content' => "public class Karyawan {\n    String nik;\n    String namaLengkap;\n    String divisi;\n\n    void cetakProfil() {\n        System.out.println(nik + \" - \" + namaLengkap + \" [\" + divisi + \"]\");\n    }\n}\n\n// Instansiasi di main:\nKaryawan k1 = new Karyawan();\nk1.nik = \"EMP-001\";\nk1.namaLengkap = \"Budi Santoso\";\nk1.divisi = \"IT Support\";\nk1.cetakProfil();",
                    'exercise_checkpoints' => "Dapat membedakan konsep class dan object;;Mengerti siklus hidup objek di memori heap;;Mampu memanggil method instansi objek"
                ],
                [
                    'title' => 'Konstruktor (Constructor) & Kata Kunci this',
                    'duration' => '45 menit',
                    'objective' => 'Menginisialisasi nilai awal atribut objek saat proses pembuatan instansi.',
                    'concept' => 'Konstruktor adalah method khusus yang memiliki nama sama persis dengan nama class dan tidak memiliki return type. Konstruktor dipanggil secara otomatis saat kata kunci new dieksekusi. Kata kunci this digunakan untuk mereferensikan variabel instansi dari class saat terjadi penamaan parameter yang sama (shadowing).',
                    'principle' => 'Sediakan konstruktor berparameter untuk memastikan objek tidak pernah berada dalam kondisi state yang tidak valid (null).',
                    'example_content' => "public class Produk {\n    private String kodeSku;\n    private String nama;\n    private double harga;\n\n    // Parameterized Constructor\n    public Produk(String kodeSku, String nama, double harga) {\n        this.kodeSku = kodeSku;\n        this.nama = nama;\n        this.harga = harga;\n    }\n}",
                    'exercise_checkpoints' => "Membuat default constructor dan overloaded constructor;;Menggunakan kata kunci this untuk mengatasi name shadowing;;Mencegah instansiasi objek tanpa data wajib"
                ],
                [
                    'title' => 'Enkapsulasi, Access Modifiers, dan Getter/Setter',
                    'duration' => '45 menit',
                    'objective' => 'Melindungi integritas data internal objek dari manipulasi langsung pihak luar.',
                    'concept' => 'Enkapsulasi adalah pilar OOP yang membungkus data dan menyembunyikannya dari akses langsung menggunakan access modifier private. Akses data hanya diizinkan melalui method publik (Getter untuk membaca data dan Setter untuk memvalidasi perubahan data).',
                    'principle' => 'Seluruh variabel atribut class harus private, kecuali konstanta statis (public static final).',
                    'example_content' => "public class RekeningBank {\n    private double saldo;\n\n    public double getSaldo() {\n        return this.saldo;\n    }\n\n    public void setor(double jumlah) {\n        if (jumlah > 0) {\n            this.saldo += jumlah;\n        } else {\n            System.out.println(\"Jumlah setor harus positif!\");\n        }\n    }\n}",
                    'exercise_checkpoints' => "Memahami 4 tingkatan akses: private, default, protected, public;;Menulis method getter dan setter standar Javabean;;Menyisipkan logika validasi bisnis di dalam setter"
                ]
            ]
        ],
        [
            'number' => '03',
            'title' => 'OOP Tingkat Lanjut, Pewarisan, dan Polimorfisme',
            'duration' => '2 jam 45 menit',
            'lessons' => [
                [
                    'title' => 'Pewarisan Kelas (Inheritance) & Kata Kunci super',
                    'duration' => '40 menit',
                    'objective' => 'Membangun hierarki kelas induk (superclass) dan kelas anak (subclass) dengan reuse kode.',
                    'concept' => 'Pewarisan diwujudkan dengan kata kunci extends. Subclass mewarisi seluruh atribut dan method non-private milik superclass. Kata kunci super digunakan untuk memanggil konstruktor atau method milik superclass induk.',
                    'principle' => 'Gunakan pewarisan hanya jika terdapat hubungan hubungan konseptual yang nyata is-a (Manager is a Karyawan).',
                    'example_content' => "public class Pegawai {\n    protected String nama;\n    public Pegawai(String nama) { this.nama = nama; }\n}\n\npublic class Manager extends Pegawai {\n    private double tunjangan;\n    public Manager(String nama, double tunjangan) {\n        super(nama); // Memanggil konstruktor superclass\n        this.tunjangan = tunjangan;\n    }\n}",
                    'exercise_checkpoints' => "Memahami sintaks pewarisan dengan kata kunci extends;;Menggunakan super() untuk menginisialisasi state kelas induk;;Mengetahui bahwa Java tidak mendukung multiple inheritance kelas"
                ],
                [
                    'title' => 'Polimorfisme: Method Overloading vs Method Overriding',
                    'duration' => '45 menit',
                    'objective' => 'Menerapkan perilaku polimorfis dinamis saat runtime dan statis saat compile-time.',
                    'concept' => 'Overloading terjadi saat dua method dalam satu class memiliki nama sama namun parameter berbeda (polimorfisme compile-time). Overriding terjadi saat subclass menimpa implementasi method dari superclass dengan signature yang identik, ditandai anotasi @Override (polimorfisme runtime).',
                    'principle' => 'Selalu sertakan anotasi @Override agar compiler mendeteksi kesalahan jika signature method berubah.',
                    'example_content' => "public class Kendaraan {\n    public void klakson() {\n        System.out.println(\"Bunyi klakson standar\");\n    }\n}\n\npublic class TrukLogistik extends Kendaraan {\n    @Override\n    public void klakson() {\n        System.out.println(\"HONK HONK! Suara klakson angin keras!\");\n    }\n}",
                    'exercise_checkpoints' => "Membedakan aturan overloading vs overriding;;Menggunakan tipe referensi superclass untuk memegang objek subclass;;Menggunakan anotasi @Override dengan disiplin"
                ],
                [
                    'title' => 'Abstraksi: Abstract Class vs Interface Modern',
                    'duration' => '40 menit',
                    'objective' => 'Mendefinisikan kontrak fungsionalitas tanpa terikat pada detail implementasi spesifik.',
                    'concept' => 'Abstract Class adalah kelas yang tidak dapat diinstansiasi secara langsung dan dapat memuat method abstrak maupun konkret. Interface adalah kontrak murni (100% abstract secara konvensional, dan mendukung default/static method sejak Java 8). Sebuah class dapat mengimplementasikan banyak interface sekaligus (implements A, B).',
                    'principle' => 'Program to an interface, not an implementation — gunakan Interface sebagai tipe referensi variabel publik.',
                    'example_content' => "public interface LayananPembayaran {\n    boolean prosesTransaksi(double nominal);\n}\n\npublic class PembayaranQris implements LayananPembayaran {\n    @Override\n    public boolean prosesTransaksi(double nominal) {\n        System.out.println(\"Membuat Dynamic QRIS untuk Rp \" + nominal);\n        return true;\n    }\n}",
                    'exercise_checkpoints' => "Membuat interface dan mengimplementasikannya pada class konkret;;Memahami kapan memilih Abstract Class vs Interface;;Mengetahui bahwa satu kelas dapat mengimplementasikan multi-interface"
                ],
                [
                    'title' => 'Struktur Paket (Packages) & Manajemen Dependensi',
                    'duration' => '40 menit',
                    'objective' => 'Mengorganisasi berkas kode Java ke dalam package namespace modular dan standar industri.',
                    'concept' => 'Package berfungsi sebagai folder pengelompokan class (contoh: com.lensa.model, com.lensa.service). Kata kunci import digunakan untuk mendatangkan class dari package lain. Proyek Java skala besar umumnya dikelola oleh build tool Maven (pom.xml) atau Gradle (build.gradle).',
                    'principle' => 'Gunakan konvensi penamaan domain terbalik untuk package (misal: id.co.perusahaan.modul).',
                    'example_content' => "package com.lensalaporan.model;\n\nimport java.time.LocalDate;\nimport java.util.List;\n\npublic class LaporanBulanan {\n    private LocalDate tanggalCetak;\n}",
                    'exercise_checkpoints' => "Membuat deklarasi package di baris pertama file;;Melakukan import spesifik vs wildcard import;;Memahami peran direktori src/main/java pada proyek Maven"
                ]
            ]
        ],
        [
            'number' => '04',
            'title' => 'Penanganan Eksepsi & Java Collections Framework',
            'duration' => '2 jam 45 menit',
            'lessons' => [
                [
                    'title' => 'Penanganan Error Tangguh dengan Try-Catch-Finally',
                    'duration' => '40 menit',
                    'objective' => 'Mencegah aplikasi berhenti tiba-tiba (crash) akibat error kondisi runtime tak terduga.',
                    'concept' => 'Blok try membungkus kode yang berpotensi melempar eksepsi. Blok catch menangkap dan mengisolasi objek Throwable/Exception. Blok finally selalu dieksekusi terlepas dari apakah error terjadi atau tidak (biasanya untuk menutup resource). Java 7+ mendukung try-with-resources untuk otomatis menutup AutoCloseable.',
                    'principle' => 'Jangan pernah menelan eksepsi (empty catch block) tanpa mencatat pesan error ke logger.',
                    'example_content' => "try {\n    int hasil = 100 / 0;\n} catch (ArithmeticException ex) {\n    System.err.println(\"Galat pembagian nol: \" + ex.getMessage());\n} finally {\n    System.out.println(\"Pembersihan blok memori selesai.\");\n}",
                    'exercise_checkpoints' => "Membedakan Checked Exception (wajib try-catch) vs Unchecked Exception;;Menerapkan sintaks try-with-resources untuk pembacaan berkas;;Membuat kelas Custom Exception turunan dari Exception"
                ],
                [
                    'title' => 'Java Collections: Struktur Data List (ArrayList vs LinkedList)',
                    'duration' => '45 menit',
                    'objective' => 'Menyimpan dan memanipulasi sekumpulan data berurutan yang dinamis dan bertambah fleksibel.',
                    'concept' => 'List adalah koleksi berurutan yang mengizinkan elemen duplikat. ArrayList menggunakan array internal yang dapat bertambah ukurannya secara dinamis (sangat cepat untuk akses indeks O(1)). LinkedList menggunakan rantai simpul node berantai (efisien untuk penambahan/penghapusan di awal/tengah).',
                    'principle' => 'Gunakan ArrayList sebagai pilihan utama 95% kebutuhan list di aplikasi bisnis.',
                    'example_content' => "import java.util.List;\nimport java.util.ArrayList;\n\nList<String> daftarArmada = new ArrayList<>();\ndaftarArmada.add(\"Toyota Hilux\");\ndaftarArmada.add(\"Avanza 1.3\");\n\nfor (String mobil : daftarArmada) {\n    System.out.println(\"Unit: \" + mobil);\n}",
                    'exercise_checkpoints' => "Mendeklarasikan List dengan Generics type-safety <T>;;Memanipulasi elemen dengan method add(), get(), remove(), size();;Mengetahui perbedaan performa ArrayList vs LinkedList"
                ],
                [
                    'title' => 'Java Collections: Map (HashMap) & Set (HashSet)',
                    'duration' => '40 menit',
                    'objective' => 'Menyimpan pasangan Key-Value dan memastikan keunikan elemen tanpa duplikasi.',
                    'concept' => 'Set adalah koleksi yang tidak mengizinkan elemen duplikat (HashSet menggunakan hashing untuk lookup O(1)). Map adalah koleksi yang memetakan Kunci unik ke Nilai (Key-Value pair). Kunci dalam Map tidak boleh duplikat.',
                    'principle' => 'Gunakan HashMap untuk caching atau pengelompokan data berdasarkan ID entitas unik.',
                    'example_content' => "import java.util.Map;\nimport java.util.HashMap;\n\nMap<String, String> kodeDepartemen = new HashMap<>();\nkodeDepartemen.put(\"HR\", \"Human Resources\");\nkodeDepartemen.put(\"FIN\", \"Finance & Accounting\");\n\nSystem.out.println(\"Nama Dept: \" + kodeDepartemen.get(\"HR\"));",
                    'exercise_checkpoints' => "Menghilangkan duplikat otomatis menggunakan HashSet;;Menyimpan relasi data kamus dengan HashMap;;Melakukan iterasi keySet() dan entrySet() pada Map"
                ],
                [
                    'title' => 'Pemrosesan Data Modern dengan Stream API & Lambda',
                    'duration' => '40 menit',
                    'objective' => 'Melakukan filter, transformasi, dan agregasi koleksi data secara deklaratif dan ringkas.',
                    'concept' => 'Stream API (Java 8+) memungkinkan pemrosesan koleksi secara fungsional pipeline: filter (menyaring baris), map (mengubah bentuk data), sorted (mengurutkan), dan collect (mengumpulkan kembali menjadi List baru). Lambda expression (->) membuat penulisan fungsi anonim sangat elegan.',
                    'principle' => 'Stream tidak memodifikasi data sumber asli, melainkan menghasilkan stream data baru.',
                    'example_content' => "List<Integer> daftarGaji = List.of(5000000, 12000000, 8500000, 15000000);\n\nList<Integer> gajiTinggi = daftarGaji.stream()\n    .filter(gaji -> gaji >= 10000000)\n    .sorted()\n    .toList();\n\nSystem.out.println(\"Gaji di atas 10 Juta: \" + gajiTinggi);",
                    'exercise_checkpoints' => "Menulis sintaks lambda expression sederhana;;Menggunakan pipeline stream().filter().map().toList();;Menghitung agregasi nilai dengan method reduce() atau mapToInt().sum()"
                ]
            ]
        ],
        [
            'number' => '05',
            'title' => 'Akses Basis Data Relasional & Desain Backend DAO',
            'duration' => '2 jam 15 menit',
            'lessons' => [
                [
                    'title' => 'Konektivitas Database dengan JDBC Standar',
                    'duration' => '45 menit',
                    'objective' => 'Menghubungkan aplikasi Java ke database MySQL/MariaDB menggunakan driver JDBC.',
                    'concept' => 'Java Database Connectivity (JDBC) adalah API standar Java untuk berinteraksi dengan database relasional. Siklus JDBC meliputi: memuat driver, membuat Connection via DriverManager, mengeksekusi Statement, dan membaca ResultSet kursor data.',
                    'principle' => 'Selalu tutup objek Connection, Statement, dan ResultSet menggunakan try-with-resources.',
                    'example_content' => "String url = \"jdbc:mysql://localhost:3306/lensa_lms\";\nString user = \"root\";\nString pass = \"\";\n\ntry (Connection conn = DriverManager.getConnection(url, user, pass)) {\n    System.out.println(\"Berhasil tersambung ke database!\");\n} catch (SQLException e) {\n    e.printStackTrace();\n}",
                    'exercise_checkpoints' => "Memasang JDBC driver connector library jar;;Membuka koneksi ke MySQL dengan Connection string;;Membaca baris tabel menggunakan ResultSet.next()"
                ],
                [
                    'title' => 'PreparedStatement & Keamanan Terhadap SQL Injection',
                    'duration' => '45 menit',
                    'objective' => 'Mengeksekusi kueri berparameter secara aman dan terlindung dari celah injeksi kode SQL.',
                    'concept' => 'Statement biasa yang menggabungkan string parameter (+ inputUser) sangat rentan serangan SQL Injection. PreparedStatement mengkompilasi kueri terlebih dahulu di server basis data dan menggantikan placeholder tanda tanya (?) dengan parameter yang telah di-escape secara aman.',
                    'principle' => 'DILARANG menggunakan Statement biasa untuk query yang menerima input variabel dari pengguna.',
                    'example_content' => "String sql = \"SELECT * FROM armada_mobil WHERE status_armada = ? AND tahun >= ?\";\ntry (PreparedStatement ps = conn.prepareStatement(sql)) {\n    ps.setString(1, \"Tersedia\");\n    ps.setInt(2, 2022);\n    \n    ResultSet rs = ps.executeQuery();\n    while (rs.next()) {\n        System.out.println(rs.getString(\"plat_nomor\") + \" - \" + rs.getString(\"merek_model\"));\n    }\n}",
                    'exercise_checkpoints' => "Mengganti parameter query dengan placeholder tanda tanya (?);;Menggunakan setter type-safe (setString, setInt, setDouble);;Mengetahui mengapa PreparedStatement tahan terhadap serangan SQL Injection"
                ],
                [
                    'title' => 'Pola Desain Data Access Object (DAO) & Arsitektur Bersih',
                    'duration' => '45 menit',
                    'objective' => 'Memisahkan logika akses basis data dari model entitas dan antarmuka bisnis.',
                    'concept' => 'Pattern DAO memisahkan layer persistensi basis data dari kode logika bisnis. Kelas entitas (Model POJO) hanya menyimpan data murni, sedangkan interface DAO dan implementasinya memuat operasi CRUD (Create, Read, Update, Delete) yang terisolasi dan mudah diuji.',
                    'principle' => 'Perubahan skema SQL hanya boleh memengaruhi kelas DAO, tanpa merusak kelas service atau antarmuka aplikasi.',
                    'example_content' => "public interface ArmadaDao {\n    Armada findById(int id);\n    List<Armada> findAll();\n    void save(Armada armada);\n}\n\npublic class ArmadaDaoImpl implements ArmadaDao {\n    // Implementasi JDBC murni di dalam sini...\n}",
                    'exercise_checkpoints' => "Merancang interface DAO dengan metode CRUD standar;;Membuat kelas POJO Model dengan enkapsulasi getter/setter;;Menghubungkan DAO dengan aplikasi kontroler utama"
                ]
            ]
        ]
    ];

    foreach ($javaModulesData as $mIndex => $m) {
        $mTier = in_array($m['number'], ['01', '02']) ? 'free' : 'pro';
        $stmtModule->execute([
            $javaId,
            $m['number'],
            $m['title'],
            count($m['lessons']),
            $m['duration'],
            0,
            $mTier
        ]);
        $modId = (int)$pdo->lastInsertId();

        foreach ($m['lessons'] as $lIndex => $l) {
            $stmtLesson->execute([
                $modId,
                $l['title'],
                $l['duration'],
                0,
                $l['objective'],
                $l['concept'],
                $l['principle'],
                $l['example_content'],
                $l['exercise_checkpoints'],
                $mTier
            ]);
        }
    }

    // -------------------------------------------------------------
    // COURSE 5: HTML5, CSS3 Modern & Bootstrap 5 (html-css-bootstrap)
    // -------------------------------------------------------------
    $stmtCourse->execute([
        'html-css-bootstrap',
        'Front-End Web · Beginner to Intermediate',
        'Pengembangan Web Modern: HTML5, CSS3 & Bootstrap 5',
        'Semantik HTML5 → Tata Letak Flexbox/Grid → Responsif Bootstrap 5',
        'Bangun antarmuka web modern, responsif, dan aksesibel mulai dari struktur semantik HTML5 standar, teknik tata letak CSS modern (Flexbox & CSS Grid), hingga perakitan cepat komponen UI dengan Bootstrap 5.',
        0,
        18,
        '11 jam 30 menit',
        'Berjalan',
        'freemium'
    ]);
    $webId = (int)$pdo->lastInsertId();

    $webModulesData = [
        [
            'number' => '01',
            'title' => 'Fondasi Struktur Semantik HTML5',
            'duration' => '2 jam 15 menit',
            'lessons' => [
                [
                    'title' => 'Anatomi Dokumen HTML5 Standar & Meta Viewport',
                    'duration' => '30 menit',
                    'objective' => 'Menyusun kerangka dasar dokumen HTML5 yang valid, ramah SEO, dan responsif terhadap perangkat mobile.',
                    'concept' => 'Dokumen HTML5 diawali deklarasi <!DOCTYPE html>. Bagian <head> memuat metadata esensial: charset UTF-8 untuk karakter internasional, title halaman, serta meta viewport yang wajib ada agar browser ponsel merender skala layar 1:1 tanpa zoom out otomatis.',
                    'principle' => 'Selalu sertakan atribut lang=\"id\" pada tag <html> untuk aksesibilitas screen reader dan indexing mesin pencari.',
                    'example_content' => "<!doctype html>\n<html lang=\"id\">\n<head>\n    <meta charset=\"utf-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n    <title>Dasbor Eksekutif · Lensa</title>\n</head>\n<body>\n    <h1>Selamat Datang di Portal Analisis</h1>\n</body>\n</html>",
                    'exercise_checkpoints' => "Membuat boilerplate HTML5 lengkap tanpa generator;;Memahami peran meta viewport width=device-width;;Memvalidasi markup dokumen menggunakan W3C Validator"
                ],
                [
                    'title' => 'Elemen Semantik Struktural Modern',
                    'duration' => '35 menit',
                    'objective' => 'Mengganti penggunaan <div> berlebihan dengan tag semantik yang bermakna bagi browser dan screen reader.',
                    'concept' => 'HTML5 memperkenalkan elemen semantik yang menjelaskan perannya secara eksplisit: <header> untuk kepala halaman/bagian, <nav> untuk navigasi menu, <main> untuk konten inti utama, <section> untuk kelompok topik, <article> untuk konten mandiri, <aside> untuk sidebar pelengkap, dan <footer> untuk penutup.',
                    'principle' => 'Hanya boleh ada 1 elemen <main> dan 1 elemen <h1> per halaman untuk menjaga hierarki konten yang sempurna.',
                    'example_content' => "<header>\n    <nav><a href=\"#\">Home</a> <a href=\"#\">Katalog</a></nav>\n</header>\n<main>\n    <article>\n        <h2>Tutorial Power BI</h2>\n        <p>Langkah demi langkah pengolahan data...</p>\n    </article>\n</main>\n<footer>\n    <p>&copy; 2026 LensaLaporan.</p>\n</footer>",
                    'exercise_checkpoints' => "Mengeliminasi fenomena 'div soup' dengan tag semantik;;Menata hierarki heading h1 hingga h6 secara berurutan;;Menggunakan elemen figure dan figcaption untuk ilustrasi data"
                ],
                [
                    'title' => 'Formulir Interaktif, Tipe Input, dan Validasi HTML5',
                    'duration' => '35 menit',
                    'objective' => 'Merancang formulir input data yang aman, mudah diisi, dan tervalidasi secara native.',
                    'concept' => 'Elemen <form> memuat komponen input modern: text, email, password, number, date, dan select dropdown. HTML5 menyediakan validasi bawaan tanpa JavaScript menggunakan atribut required, min, max, pattern, dan placeholder.',
                    'principle' => 'Setiap elemen <input> wajib memiliki pasangan <label for=\"id_input\"> demi aksesibilitas dan kemudahan klik.',
                    'example_content' => "<form action=\"/submit\" method=\"POST\">\n    <label for=\"emailUser\">Email Kantor:</label>\n    <input type=\"email\" id=\"emailUser\" name=\"email\" required placeholder=\"nama@perusahaan.com\">\n\n    <label for=\"tglLapor\">Tanggal Kejadian:</label>\n    <input type=\"date\" id=\"tglLapor\" name=\"tanggal\" required>\n\n    <button type=\"submit\">Kirim Laporan</button>\n</form>",
                    'exercise_checkpoints' => "Menghubungkan label dan input menggunakan atribut id dan for;;Menerapkan atribut required dan type=email;;Menguji validasi otomatis saat form disubmit"
                ],
                [
                    'title' => 'Tabel Data Bisnis, Gambar Responsif, dan Aksesibilitas',
                    'duration' => '35 menit',
                    'objective' => 'Menyajikan data tabular terstruktur dengan thead, tbody, tfoot dan gambar yang ramah aksesibilitas.',
                    'concept' => 'Tabel HTML dibangun menggunakan <table>, <caption> (judul ringkas), <thead> untuk baris header kolom (<th>), <tbody> untuk baris data (<tr> dan <td>), serta <tfoot> untuk total ringkasan. Gambar dioptimasi menggunakan tag <img> dengan atribut alt deskriptif.',
                    'principle' => 'Jangan pernah mengosongkan atribut alt pada gambar informatif; beri alt=\"\" hanya jika gambar murni dekoratif.',
                    'example_content' => "<table>\n    <caption>Rekapitulasi Armada Aktif</caption>\n    <thead>\n        <tr><th scope=\"col\">Plat Nomor</th><th scope=\"col\">Merek</th></tr>\n    </thead>\n    <tbody>\n        <tr><td>B 1234 GA</td><td>Toyota Hilux</td></tr>\n    </tbody>\n</table>",
                    'exercise_checkpoints' => "Membuat tabel data dengan struktur thead dan tbody;;Menggunakan atribut scope=\"col\" pada th;;Menuliskan alt text yang informatif pada elemen img"
                ]
            ]
        ],
        [
            'number' => '02',
            'title' => 'Fondasi Styling CSS3 & Desain Visual',
            'duration' => '2 jam',
            'lessons' => [
                [
                    'title' => 'CSS Box Model & Penghitungan Dimensi (box-sizing)',
                    'duration' => '40 menit',
                    'objective' => 'Menguasai kalkulasi ukuran elemen web: Margin, Border, Padding, dan Content Area.',
                    'concept' => 'Setiap elemen HTML diperlakukan sebagai kotak persegi panjang dalam CSS Box Model. Secara default (content-box), penambahan padding dan border akan memperlebar ukuran fisik elemen melebihi width yang ditentukan. Dengan menyetel box-sizing: border-box, padding dan border dihitung di dalam batas width.',
                    'principle' => 'Selalu terapkan reset global *, *::before, *::after { box-sizing: border-box; } di baris pertama stylesheet.',
                    'example_content' => "*, *::before, *::after {\n    box-sizing: border-box;\n    margin: 0;\n    padding: 0;\n}\n\n.kartu-metrik {\n    width: 300px;\n    padding: 24px;\n    border: 1px solid #e2e8f0;\n    margin-bottom: 16px;\n    /* Lebar total tetap presisi 300px! */\n}",
                    'exercise_checkpoints' => "Memahami diagram Box Model (Margin, Border, Padding, Content);;Menerapkan border-box universal reset;;Menghindari overflow horizontal akibat margin/padding tak terkendali"
                ],
                [
                    'title' => 'Tipografi Modern, Google Fonts, dan Token Variabel CSS',
                    'duration' => '40 menit',
                    'objective' => 'Membangun hierarki tipografi profesional menggunakan font kustom dan CSS Custom Properties (:root).',
                    'concept' => 'CSS Custom Properties (variabel CSS) memungkinkan pendefinisian token desain terpusat seperti warna tema, ukuran font, dan radius sudut. Variabel dideklarasikan pada pseudo-class :root dan dipanggil menggunakan fungsi var(--nama-variabel).',
                    'principle' => 'Gunakan unit rem untuk ukuran font agar desain menghormati pengaturan preferensi ukuran teks pengguna di browser.',
                    'example_content' => ":root {\n    --warna-primer: #0284c7;\n    --warna-latar: #0f172a;\n    --font-utama: 'Inter', sans-serif;\n}\n\nbody {\n    font-family: var(--font-utama);\n    background-color: var(--warna-latar);\n    color: #f8fafc;\n    font-size: 1rem;\n    line-height: 1.6;\n}",
                    'exercise_checkpoints' => "Mengimpor Google Fonts via link tag di HTML;;Mendeklarasikan palet warna di dalam :root;;Memanfaatkan var() untuk mempermudah penggantian tema dark/light"
                ],
                [
                    'title' => 'State Interaktif: Pseudo-classes & CSS Transitions',
                    'duration' => '40 menit',
                    'objective' => 'Memberikan umpan balik visual yang hidup saat elemen disentuh, diklik, atau difokus.',
                    'concept' => 'Pseudo-classes menargetkan elemen pada kondisi tertentu: :hover (saat kursor mouse berada di atas elemen), :focus (saat elemen aktif via tab keyboard), :active (saat tombol ditekan). CSS transition mengatur durasi dan easing perpindahan perubahan gaya agar terasa halus dan tidak kaku.',
                    'principle' => 'Selalu sediakan outline fokus yang kontras pada :focus-visible demi kepatuhan aksesibilitas keyboard (WCAG).',
                    'example_content' => ".tombol-aksi {\n    background-color: var(--warna-primer);\n    color: white;\n    padding: 12px 24px;\n    border: none;\n    border-radius: 8px;\n    cursor: pointer;\n    transition: background-color 0.2s ease, transform 0.1s ease;\n}\n\n.tombol-aksi:hover {\n    background-color: #0369a1;\n    transform: translateY(-2px);\n}\n\n.tombol-aksi:active {\n    transform: translateY(0);\n}",
                    'exercise_checkpoints' => "Menerapkan efek hover dan active pada tombol;;Menambahkan CSS transition untuk kehalusan animasi;;Mempertahankan indikator focus yang jelas bagi navigasi keyboard"
                ]
            ]
        ],
        [
            'number' => '03',
            'title' => 'Tata Letak Modern: Flexbox & CSS Grid',
            'duration' => '2 jam 30 menit',
            'lessons' => [
                [
                    'title' => 'Menguasai Tata Letak 1-Dimensi dengan CSS Flexbox',
                    'duration' => '40 menit',
                    'objective' => 'Menata jajaran elemen horizontal maupun vertikal dengan distribusi ruang otomatis.',
                    'concept' => 'Flexbox diaktifkan dengan display: flex. Flexbox mengatur tata letak pada satu sumbu utama (main axis) dan sumbu silang (cross axis). Properti kunci: flex-direction, justify-content (penataan di sumbu utama), align-items (penjajaran di sumbu silang), flex-wrap, dan gap.',
                    'principle' => 'Gunakan Flexbox untuk komponen antarmuka baris tunggal seperti navbar menu, badge list, atau tombol aksi berjajar.',
                    'example_content' => ".nav-bar {\n    display: flex;\n    justify-content: space-between;\n    align-items: center;\n    padding: 16px;\n    gap: 12px;\n}\n\n.nav-links {\n    display: flex;\n    gap: 20px;\n    list-style: none;\n}",
                    'exercise_checkpoints' => "Membuat navbar sejajar dengan justify-content: space-between;;Mengetengahkan elemen secara vertikal dengan align-items: center;;Menggunakan properti gap modern untuk memberi jarak antar flex item"
                ],
                [
                    'title' => 'Menguasai Tata Letak 2-Dimensi dengan CSS Grid',
                    'duration' => '40 menit',
                    'objective' => 'Membangun tata letak multi-kolom dan multi-baris yang adaptif tanpa float atau kalkulasi rumit.',
                    'concept' => 'CSS Grid diaktifkan dengan display: grid. Grid membagi kanvas menjadi baris dan kolom. Fitur terkuatnya adalah fungsi repeat(), fungsi minmax(), serta kata kunci auto-fit yang memungkinkan kartu layout otomatis bertransformasi dari 1 kolom di HP menjadi 4 kolom di desktop tanpa satu baris pun media query.',
                    'principle' => 'Gunakan formula repeat(auto-fit, minmax(280px, 1fr)) untuk katalog kartu responsif instan.',
                    'example_content' => ".grid-kartu {\n    display: grid;\n    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));\n    gap: 24px;\n}",
                    'exercise_checkpoints' => "Mendefinisikan kolom dengan grid-template-columns unit fr;;Membangun grid katalog kartu yang adaptif otomatis;;Mengatur jarak baris dan kolom menggunakan properti gap"
                ],
                [
                    'title' => 'Prinsip Desain Responsif & Media Queries Mobile-First',
                    'duration' => '35 menit',
                    'objective' => 'Menyesuaikan tampilan halaman web pada berbagai resolusi layar ponsel, tablet, dan monitor desktop.',
                    'concept' => 'Media query (@media) menerapkan aturan CSS spesifik saat kriteria layar terpenuhi. Pendekatan Mobile-First memulai styling dasar untuk ukuran layar terkecil (ponsel), kemudian menambahkan breakpoint bertahap menggunakan min-width (misal: 640px untuk tablet, 1024px untuk desktop).',
                    'principle' => 'Utamakan aturan min-width daripada max-width agar kode CSS lebih ramping dan hemat komputasi.',
                    'example_content' => "/* Gaya Default: Ponsel (1 Kolom) */\n.sidebar-layout {\n    display: flex;\n    flex-direction: column;\n}\n\n/* Breakpoint Desktop: Layar >= 900px */\n@media (min-width: 900px) {\n    .sidebar-layout {\n        flex-direction: row;\n    }\n    .sidebar {\n        width: 280px;\n        flex-shrink: 0;\n    }\n}",
                    'exercise_checkpoints' => "Menulis sintaks @media screen and (min-width: 768px);;Menguji tampilan via Chrome DevTools Device Mode;;Menghindari layout patah atau horizontal scrollbar liar di mobile"
                ],
                [
                    'title' => 'Positioning Elemen (Fixed, Sticky) & Pengelolaan Z-Index',
                    'duration' => '35 menit',
                    'objective' => 'Mengendalikan posisi elemen melayang (sticky navbar, modal popup, floating action button).',
                    'concept' => 'Properti position mengatur alur dokumen: static (default), relative (referensi koordinat), absolute (melayang relatif ke ancestor terdekat), fixed (terkunci di layar viewport browser), dan sticky (berpindah dari relatif menjadi fixed saat scroll mencapai ambang batas top). Z-index menentukan tumpukan kedalaman layar.',
                    'principle' => 'Pastikan elemen dengan position: sticky memiliki nilai batas (misal: top: 0) dan kontainernya tidak memiliki overflow: hidden.',
                    'example_content' => ".top-header {\n    position: sticky;\n    top: 0;\n    z-index: 100;\n    background-color: rgba(15, 23, 42, 0.95);\n    backdrop-filter: blur(8px);\n}",
                    'exercise_checkpoints' => "Membuat sticky navigation header yang menempel saat scroll;;Menumpuk modal dialog di atas konten lain dengan z-index;;Mengetahui kaitan antara position: relative dan position: absolute"
                ]
            ]
        ],
        [
            'number' => '04',
            'title' => 'Framework Bootstrap 5: Sistem Grid & Komponen UI',
            'duration' => '2 jam 30 menit',
            'lessons' => [
                [
                    'title' => 'Setup Bootstrap 5 & Hirarki 12-Column Grid System',
                    'duration' => '40 menit',
                    'objective' => 'Memasang Bootstrap 5 via CDN dan memahami pembagian kontainer, baris, dan kolom.',
                    'concept' => 'Bootstrap 5 adalah framework CSS paling populer di dunia. Grid system Bootstrap berbasis Flexbox 12-kolom dengan hirarki: .container (pembungkus berpusat), .row (baris penampung kolom), dan .col-* (lebar kolom). Total kolom dalam satu baris berjumlah maksimal 12.',
                    'principle' => 'Elemen kolom (.col-*) hanya boleh menjadi anak langsung dari elemen baris (.row).',
                    'example_content' => "<div class=\"container\">\n    <div class=\"row g-3\">\n        <div class=\"col-12 col-md-8\">\n            <div class=\"p-3 bg-light border\">Area Grafik Penjualan (Lebar 8 Kolom)</div>\n        </div>\n        <div class=\"col-12 col-md-4\">\n            <div class=\"p-3 bg-light border\">Kartu Ringkasan (Lebar 4 Kolom)</div>\n        </div>\n    </div>\n</div>",
                    'exercise_checkpoints' => "Memasang link CSS dan script JS bundle Bootstrap 5 via CDN;;Membuat grid pembagian 2 kolom (8:4) dan 3 kolom (4:4:4);;Memahami perbedaan container vs container-fluid"
                ],
                [
                    'title' => 'Breakpoints Responsif & Utilitas Spacing Bootstrap',
                    'duration' => '35 menit',
                    'objective' => 'Mengatur margin, padding, dan lebar kolom dinamis di berbagai ukuran layar secara instan.',
                    'concept' => 'Bootstrap memiliki 6 breakpoint bawaan: xs (<576px), sm (≥576px), md (≥768px), lg (≥992px), xl (≥1200px), dan xxl (≥1400px). Utilitas kelas spacing: m-* (margin), p-* (padding), t/b/s/e (top, bottom, start, end), x/y (horizontal, vertikal) dengan skala nilai 0 sampai 5.',
                    'principle' => 'Gunakan utilitas kelas Bootstrap untuk merapikan jarak antarelemen tanpa perlu menulis baris CSS manual.',
                    'example_content' => "<!-- Padding 4 di desktop, Padding 2 di ponsel, Margin bawah 3 -->\n<div class=\"p-2 p-md-4 mb-3 bg-white rounded shadow-sm\">\n    <h3 class=\"text-primary fw-bold\">Laporan Finansial</h3>\n    <p class=\"text-muted mb-0\">Data diperbarui otomatis tiap akhir pekan.</p>\n</div>",
                    'exercise_checkpoints' => "Membuat kolom responsif: col-12 col-md-6 col-lg-4;;Menguasai utilitas spacing p-3, mb-4, gap-2;;Menggunakan utilitas teks text-center, fw-bold, text-muted"
                ],
                [
                    'title' => 'Komponen Navigasi: Navbar Responsif & Menu Toggle',
                    'duration' => '40 menit',
                    'objective' => 'Merakit bilah navigasi dengan logo brand dan menu hamburger otomatis di layar ponsel.',
                    'concept' => 'Kelas .navbar menyediakan bilah navigasi modern. Dengan kelas .navbar-expand-lg, menu navigasi akan tampil horizontal di layar desktop lebar, dan otomatis terlipat menjadi tombol menu hamburger (toggler) yang interaktif di layar ponsel tanpa coding JS manual.',
                    'principle' => 'Pastikan script bootstrap.bundle.min.js terpasang sebelum tag penutup </body> agar tombol menu toggle berfungsi.',
                    'example_content' => "<nav class=\"navbar navbar-expand-lg navbar-dark bg-dark\">\n  <div class=\"container\">\n    <a class=\"navbar-brand fw-bold\" href=\"#\">LENSA ANALYTICS</a>\n    <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarNav\">\n      <span class=\"navbar-toggler-icon\"></span>\n    </button>\n    <div class=\"collapse navbar-collapse\" id=\"navbarNav\">\n      <ul class=\"navbar-nav ms-auto\">\n        <li class=\"nav-item\"><a class=\"nav-link active\" href=\"#\">Dashboard</a></li>\n        <li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">Laporan</a></li>\n      </ul>\n    </div>\n  </div>\n</nav>",
                    'exercise_checkpoints' => "Membuat navbar dengan logo brand dan link menu;;Menghubungkan data-bs-toggle=\"collapse\" dengan data-bs-target;;Menggeser menu ke sisi kanan menggunakan kelas ms-auto"
                ],
                [
                    'title' => 'Komponen Konten Esensial: Card, Table, Button & Badge',
                    'duration' => '35 menit',
                    'objective' => 'Menyusun elemen antarmuka kartu bisnis dan tabel data yang elegan dan terstandarisasi.',
                    'concept' => 'Komponen .card menyediakan pembungkus fleksibel dengan .card-header, .card-body, dan .card-footer. Komponen .table dilengkapi kelas .table-striped, .table-hover, dan .table-responsive untuk mencegah tabel meluap di ponsel. Tombol diatur dengan .btn dan varian tema seperti .btn-primary, .btn-success.',
                    'principle' => 'Selalu bungkus tabel dalam elemen <div class=\"table-responsive\"> agar pengguna ponsel dapat menggeser tabel secara halus.',
                    'example_content' => "<div class=\"card shadow-sm border-0\">\n    <div class=\"card-body\">\n        <span class=\"badge bg-success mb-2\">Aktif</span>\n        <h5 class=\"card-title\">Total Pendapatan Q3</h5>\n        <h2 class=\"text-primary fw-bold\">Rp 4.250.000.000</h2>\n        <button class=\"btn btn-outline-primary btn-sm mt-2\">Lihat Rincian &rarr;</button>\n    </div>\n</div>",
                    'exercise_checkpoints' => "Membuat Card metrik bisnis dengan badge status;;Menata tabel data dengan kelas table table-hover;;Menggunakan tombol ukuran kecil (btn-sm) dan tombol outline (btn-outline-*)"
                ]
            ]
        ],
        [
            'number' => '05',
            'title' => 'Interaktivitas Komponen & Proyek Dashboard Responsif',
            'duration' => '2 jam 15 menit',
            'lessons' => [
                [
                    'title' => 'Komponen Interaktif Bootstrap: Modal Dialog & Accordion',
                    'duration' => '45 menit',
                    'objective' => 'Membuat jendela popup konfirmasi (Modal) dan daftar materi lipat (Accordion).',
                    'concept' => 'Modal Bootstrap (.modal) menampilkan jendela dialog di atas halaman untuk form input atau konfirmasi aksi kritis. Accordion (.accordion) menyajikan konten bertingkat yang dapat diciutkan dan dimekarkan untuk menghemat ruang kanvas dashboard.',
                    'principle' => 'Sertakan tombol penutup dengan atribut data-bs-dismiss=\"modal\" di dalam header dan footer modal dialog.',
                    'example_content' => "<!-- Tombol Pemicu Modal -->\n<button type=\"button\" class=\"btn btn-danger\" data-bs-toggle=\"modal\" data-bs-target=\"#modalHapus\">\n  Hapus Kursus\n</button>\n\n<!-- Struktur Modal -->\n<div class=\"modal fade\" id=\"modalHapus\" tabindex=\"-1\">\n  <div class=\"modal-dialog\">\n    <div class=\"modal-content\">\n      <div class=\"modal-header\"><h5 class=\"modal-title\">Konfirmasi Hapus</h5></div>\n      <div class=\"modal-body\">Yakin ingin menghapus data ini secara permanen?</div>\n      <div class=\"modal-footer\">\n        <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Batal</button>\n        <button type=\"button\" class=\"btn btn-danger\">Ya, Hapus</button>\n      </div>\n    </div>\n  </div>\n</div>",
                    'exercise_checkpoints' => "Memicu modal dialog menggunakan data-bs-toggle=\"modal\";;Membuat daftar accordion silabus kursus yang bisa buka-tutup;;Menutup modal melalui tombol batal data-bs-dismiss"
                ],
                [
                    'title' => 'Kustomisasi Tema Bootstrap & CSS Variables Override',
                    'duration' => '45 menit',
                    'objective' => 'Mengubah warna default Bootstrap agar sesuai dengan identitas visual merek (Brand Identity).',
                    'concept' => 'Di Bootstrap 5, tema dapat dikustomisasi dengan mudah melalui penimpaan variabel CSS (:root) tanpa wajib mengompilasi SCSS ulang. Variabel seperti --bs-primary, --bs-body-bg, dan --bs-border-radius dapat dimodifikasi langsung di berkas CSS utama aplikasi.',
                    'principle' => 'Muat stylesheet CSS kustom Anda setelah berkas bootstrap.min.css agar aturan override memiliki prioritas lebih tinggi.',
                    'example_content' => "/* Override CSS Variabel Bootstrap di app.css */\n:root {\n    --bs-primary: #0284c7;        /* Warna Biru Lensa */\n    --bs-primary-rgb: 2, 132, 199;\n    --bs-body-bg: #f8fafc;        /* Latar Slate Bersih */\n    --bs-border-radius: 10px;\n}",
                    'exercise_checkpoints' => "Mengubah warna primer Bootstrap menjadi warna brand perusahaan;;Mengatur radius kelengkungan sudut komponen secara global;;Memastikan kontras warna teks dan latar belakang memenuhi standar WCAG"
                ],
                [
                    'title' => 'Proyek Nyata: Merakit Halaman Dashboard Admin Responsif',
                    'duration' => '45 menit',
                    'objective' => 'Mengintegrasikan seluruh materi menjadi satu halaman dashboard bisnis utuh yang siap pakai.',
                    'concept' => 'Proyek akhir ini merangkum seluruh fondasi: layout responsif dengan navbar atas, kartu KPI ringkasan 3-kolom, grafik analitik tersemat, tabel transaksi terkini dengan badge status, serta modal dialog untuk aksi cepat manajemen data.',
                    'principle' => 'Ujilah dashboard pada 3 skenario perangkat: ponsel (375px), tablet (768px), dan desktop (1440px) sebelum dideploy.',
                    'example_content' => "<!-- Layout Dashboard Utuh -->\n<div class=\"container-fluid py-4\">\n    <div class=\"row g-3 mb-4\">\n        <div class=\"col-12 col-sm-6 col-xl-3\"><!-- Kartu KPI 1 --></div>\n        <div class=\"col-12 col-sm-6 col-xl-3\"><!-- Kartu KPI 2 --></div>\n        <div class=\"col-12 col-sm-6 col-xl-3\"><!-- Kartu KPI 3 --></div>\n        <div class=\"col-12 col-sm-6 col-xl-3\"><!-- Kartu KPI 4 --></div>\n    </div>\n    <div class=\"card shadow-sm\"><!-- Tabel Data Bisnis --></div>\n</div>",
                    'exercise_checkpoints' => "Menyatukan komponen navbar, grid kartu, dan tabel ke dalam satu file;;Memverifikasi tidak adanya horizontal scrollbar pada layar mobile;;Menyelesaikan proyek dashboard siap presentasi"
                ]
            ]
        ]
    ];

    foreach ($webModulesData as $mIndex => $m) {
        $mTier = in_array($m['number'], ['01', '02']) ? 'free' : 'pro';
        $stmtModule->execute([
            $webId,
            $m['number'],
            $m['title'],
            count($m['lessons']),
            $m['duration'],
            0,
            $mTier
        ]);
        $modId = (int)$pdo->lastInsertId();

        foreach ($m['lessons'] as $lIndex => $l) {
            $stmtLesson->execute([
                $modId,
                $l['title'],
                $l['duration'],
                0,
                $l['objective'],
                $l['concept'],
                $l['principle'],
                $l['example_content'],
                $l['exercise_checkpoints'],
                $mTier
            ]);
        }
    }

    echo "ALL MODULES AND LESSONS SEEDED SUCCESSFULLY!\n";
    echo "Total courses: 5\n";
    echo "1. Power BI: 8 modules, 28 lessons\n";
    echo "2. Excel: 5 modules, 15 lessons\n";
    echo "3. SQL: 4 modules, 12 lessons\n";
    echo "4. Java: 5 modules, 18 lessons\n";
    echo "5. HTML CSS Bootstrap: 5 modules, 18 lessons\n";
    echo "TOTAL: 27 modules, 91 lessons\n";

} catch (Exception $e) {
    die("Setup failed: " . $e->getMessage() . "\n" . $e->getTraceAsString());
}
