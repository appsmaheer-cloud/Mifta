<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

use App\Config\Database;

try {
    $pdo = Database::getConnection();

    // Create armada_mobil table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS armada_mobil (
            id INT AUTO_INCREMENT PRIMARY KEY,
            plat_nomor VARCHAR(20) NOT NULL,
            merek_model VARCHAR(100) NOT NULL,
            jenis VARCHAR(50) NOT NULL,
            tipe_bbm VARCHAR(50) NOT NULL,
            tahun INT NOT NULL,
            status_armada VARCHAR(50) NOT NULL,
            lokasi_pool VARCHAR(100) DEFAULT 'Pusat'
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Create sopir_driver table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS sopir_driver (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama_driver VARCHAR(100) NOT NULL,
            no_sim VARCHAR(50) NOT NULL,
            no_telp VARCHAR(20) NOT NULL,
            status_tugas VARCHAR(50) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Create HR Tables
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS karyawan_hr (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nik VARCHAR(20) NOT NULL,
            nama_lengkap VARCHAR(100) NOT NULL,
            divisi_id INT NOT NULL,
            posisi VARCHAR(50) NOT NULL,
            tanggal_bergabung DATE NOT NULL,
            status_karyawan VARCHAR(20) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS divisi (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama_divisi VARCHAR(50) NOT NULL,
            lokasi VARCHAR(50) NOT NULL,
            manager_id INT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Create Finance Tables
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS vendor (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama_vendor VARCHAR(100) NOT NULL,
            kategori VARCHAR(50) NOT NULL,
            npwp VARCHAR(20) NOT NULL,
            status_aktif BOOLEAN DEFAULT 1
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS invoice_tagihan (
            id INT AUTO_INCREMENT PRIMARY KEY,
            no_invoice VARCHAR(50) NOT NULL,
            vendor_id INT NOT NULL,
            tanggal_invoice DATE NOT NULL,
            nominal DECIMAL(15,2) NOT NULL,
            status_bayar VARCHAR(20) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Create Warehouse Tables
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS produk_gudang (
            id INT AUTO_INCREMENT PRIMARY KEY,
            kode_sku VARCHAR(30) NOT NULL UNIQUE,
            nama_barang VARCHAR(100) NOT NULL,
            kategori VARCHAR(50) NOT NULL,
            stok INT NOT NULL,
            harga_satuan DECIMAL(15,2) NOT NULL,
            lokasi_rak VARCHAR(30) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS mutasi_stok (
            id INT AUTO_INCREMENT PRIMARY KEY,
            no_mutasi VARCHAR(50) NOT NULL,
            barang_id INT NOT NULL,
            jenis_mutasi VARCHAR(20) NOT NULL,
            jumlah INT NOT NULL,
            tanggal_mutasi DATE NOT NULL,
            keterangan VARCHAR(100) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Create IT Helpdesk Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tiket_helpdesk (
            id INT AUTO_INCREMENT PRIMARY KEY,
            no_tiket VARCHAR(50) NOT NULL,
            nama_karyawan VARCHAR(100) NOT NULL,
            divisi_asal VARCHAR(50) NOT NULL,
            kategori_masalah VARCHAR(50) NOT NULL,
            prioritas VARCHAR(20) NOT NULL,
            status_tiket VARCHAR(20) NOT NULL,
            tanggal_lapor DATE NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    echo "Quest tables created successfully.\n";

    // Clear existing data
    $pdo->exec("TRUNCATE TABLE armada_mobil;");
    $pdo->exec("TRUNCATE TABLE sopir_driver;");
    $pdo->exec("TRUNCATE TABLE karyawan_hr;");
    $pdo->exec("TRUNCATE TABLE divisi;");
    $pdo->exec("TRUNCATE TABLE vendor;");
    $pdo->exec("TRUNCATE TABLE invoice_tagihan;");
    $pdo->exec("TRUNCATE TABLE produk_gudang;");
    $pdo->exec("TRUNCATE TABLE mutasi_stok;");
    $pdo->exec("TRUNCATE TABLE tiket_helpdesk;");

    // Seed armada_mobil
    $stmt = $pdo->prepare("INSERT INTO armada_mobil (plat_nomor, merek_model, jenis, tipe_bbm, tahun, status_armada) VALUES (?, ?, ?, ?, ?, ?)");
    $armada = [
        ['B 1234 GA', 'Toyota Hilux 2.4 D', 'Pickup Double Cabin', 'Solar Dex', 2022, 'Tersedia'],
        ['B 5678 GA', 'Toyota Avanza 1.3 G', 'MPV Operasional', 'Pertalite', 2023, 'Dalam Dinas'],
        ['B 9012 GA', 'Mitsubishi Fuso Canter', 'Truk Box Logistik', 'Solar', 2020, 'Bengkel Maint'],
        ['B 3344 GA', 'Honda CR-V 1.5 Turbo', 'SUV Direksi/Tamu', 'Pertamax', 2024, 'Tersedia'],
        ['B 7788 GA', 'Daihatsu Gran Max', 'Blindvan Kurir', 'Pertalite', 2021, 'Dalam Dinas'],
    ];

    foreach ($armada as $mobil) {
        $stmt->execute($mobil);
    }
    
    // Seed sopir_driver
    $stmtSopir = $pdo->prepare("INSERT INTO sopir_driver (nama_driver, no_sim, no_telp, status_tugas) VALUES (?, ?, ?, ?)");
    $sopir = [
        ['Andi Saputra', 'SIM A - 1234567890', '081234567890', 'Tersedia'],
        ['Budi Santoso', 'SIM B1 - 0987654321', '081987654321', 'Dalam Perjalanan'],
        ['Cipto Mangunkusumo', 'SIM A - 1122334455', '081112233445', 'Cuti'],
        ['Dedi Heryanto', 'SIM B2 - 5544332211', '081554433221', 'Tersedia'],
    ];

    foreach ($sopir as $s) {
        $stmtSopir->execute($s);
    }

    // Seed HR Data
    $stmtDivisi = $pdo->prepare("INSERT INTO divisi (nama_divisi, lokasi, manager_id) VALUES (?, ?, ?)");
    $divisis = [
        ['Human Resources', 'HO Lantai 3', 1],
        ['Finance & Accounting', 'HO Lantai 4', 3],
        ['General Affairs', 'HO Lantai 1', 5],
        ['Information Technology', 'HO Lantai 2', 7]
    ];
    foreach ($divisis as $d) { $stmtDivisi->execute($d); }

    $stmtKaryawan = $pdo->prepare("INSERT INTO karyawan_hr (nik, nama_lengkap, divisi_id, posisi, tanggal_bergabung, status_karyawan) VALUES (?, ?, ?, ?, ?, ?)");
    $karyawans = [
        ['HR-001', 'Sarah Amalia', 1, 'HR Manager', '2019-03-15', 'Aktif'],
        ['HR-002', 'Dian Sastro', 1, 'Recruiter', '2021-08-01', 'Aktif'],
        ['FA-001', 'Budi Hartono', 2, 'Finance Manager', '2018-05-10', 'Aktif'],
        ['FA-002', 'Sri Mulyani', 2, 'Senior Accountant', '2020-01-20', 'Aktif'],
        ['GA-001', 'Rudy Salim', 3, 'GA Manager', '2019-11-01', 'Aktif'],
        ['GA-002', 'Tono Sukirman', 3, 'Driver Pool', '2022-02-15', 'Kontrak'],
        ['IT-001', 'Reza Rahadian', 4, 'IT Manager', '2017-09-01', 'Aktif'],
        ['IT-002', 'Angga Yunanda', 4, 'System Administrator', '2023-04-01', 'Probation']
    ];
    foreach ($karyawans as $k) { $stmtKaryawan->execute($k); }

    // Seed Finance Data
    $stmtVendor = $pdo->prepare("INSERT INTO vendor (nama_vendor, kategori, npwp, status_aktif) VALUES (?, ?, ?, ?)");
    $vendors = [
        ['PT Jaya Abadi IT', 'IT Hardware', '01.234.567.8-091.000', 1],
        ['CV Berkah Catering', 'Konsumsi', '02.345.678.9-012.000', 1],
        ['PT Indah Logistik', 'Ekspedisi', '03.456.789.0-123.000', 1],
        ['CV Maju Terus', 'Alat Tulis Kantor', '04.567.890.1-234.000', 0]
    ];
    foreach ($vendors as $v) { $stmtVendor->execute($v); }

    $stmtInvoice = $pdo->prepare("INSERT INTO invoice_tagihan (no_invoice, vendor_id, tanggal_invoice, nominal, status_bayar) VALUES (?, ?, ?, ?, ?)");
    $invoices = [
        ['INV-JA-2023-001', 1, '2023-10-05', 25000000.00, 'Lunas'],
        ['INV-JA-2023-002', 1, '2023-11-10', 12500000.50, 'Menunggu Pembayaran'],
        ['INV-BC-2023-015', 2, '2023-10-25', 4500000.00, 'Lunas'],
        ['INV-IL-2023-088', 3, '2023-11-01', 8900000.00, 'Diproses'],
        ['INV-BC-2023-016', 2, '2023-11-12', 3200000.00, 'Belum Dibayar']
    ];
    foreach ($invoices as $i) { $stmtInvoice->execute($i); }

    // Seed Warehouse Data
    $stmtProduk = $pdo->prepare("INSERT INTO produk_gudang (kode_sku, nama_barang, kategori, stok, harga_satuan, lokasi_rak) VALUES (?, ?, ?, ?, ?, ?)");
    $produks = [
        ['SKU-LAP-001', 'Laptop ThinkPad T14 Gen 3', 'Elektronik IT', 12, 18500000.00, 'Rak A-01'],
        ['SKU-MON-002', 'Monitor Dell 27 Inch 4K', 'Elektronik IT', 8, 4800000.00, 'Rak A-02'],
        ['SKU-KRS-003', 'Kursi Ergonomis Kantor Pro', 'Furnitur', 25, 2400000.00, 'Rak B-01'],
        ['SKU-KRT-004', 'Kertas HVS A4 80gr 1 Dus', 'Alat Tulis Kantor', 60, 275000.00, 'Rak C-03'],
        ['SKU-TNR-005', 'Toner Printer HP LaserJet', 'Alat Tulis Kantor', 5, 1150000.00, 'Rak C-01'],
        ['SKU-SRV-006', 'Server Rack 42U Enclosure', 'Infrastruktur IT', 2, 34000000.00, 'Rak D-01'],
    ];
    foreach ($produks as $p) { $stmtProduk->execute($p); }

    $stmtMutasi = $pdo->prepare("INSERT INTO mutasi_stok (no_mutasi, barang_id, jenis_mutasi, jumlah, tanggal_mutasi, keterangan) VALUES (?, ?, ?, ?, ?, ?)");
    $mutasis = [
        ['MUT-2023-001', 1, 'Masuk', 10, '2023-11-01', 'Pengadaan Laptop Karyawan Baru'],
        ['MUT-2023-002', 1, 'Keluar', 2, '2023-11-05', 'Alokasi Tim Data Analyst'],
        ['MUT-2023-003', 4, 'Keluar', 15, '2023-11-06', 'Kebutuhan Divisi Finance'],
        ['MUT-2023-004', 5, 'Keluar', 3, '2023-11-08', 'Penggantian Toner Lantai 3'],
        ['MUT-2023-005', 3, 'Masuk', 20, '2023-11-10', 'Restock Kursi Kerja Kantor'],
    ];
    foreach ($mutasis as $m) { $stmtMutasi->execute($m); }

    // Seed Helpdesk Data
    $stmtTiket = $pdo->prepare("INSERT INTO tiket_helpdesk (no_tiket, nama_karyawan, divisi_asal, kategori_masalah, prioritas, status_tiket, tanggal_lapor) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $tikets = [
        ['TKT-1001', 'Sarah Amalia', 'Human Resources', 'Printer Tidak Merespon', 'Sedang', 'Selesai', '2023-11-01'],
        ['TKT-1002', 'Budi Hartono', 'Finance & Accounting', 'VPN Lambat saat Close Buku', 'Tinggi', 'Dalam Proses', '2023-11-02'],
        ['TKT-1003', 'Tono Sukirman', 'General Affairs', 'Ganti Mouse Rusak', 'Rendah', 'Selesai', '2023-11-03'],
        ['TKT-1004', 'Sri Mulyani', 'Finance & Accounting', 'Akses Server Database Terkunci', 'Kritis', 'Dalam Proses', '2023-11-04'],
        ['TKT-1005', 'Dian Sastro', 'Human Resources', 'Install Software Power BI Desktop', 'Sedang', 'Menunggu Persetujuan', '2023-11-05'],
        ['TKT-1006', 'Rudy Salim', 'General Affairs', 'Koneksi Wi-Fi Ruang Rapat Putus', 'Tinggi', 'Menunggu Persetujuan', '2023-11-06']
    ];
    foreach ($tikets as $t) { $stmtTiket->execute($t); }

    echo "Quest data seeded successfully with 5 enterprise roles.\n";
} catch (Exception $e) {
    die("Quest Setup failed: " . $e->getMessage());
}
