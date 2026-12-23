const questRoles = [
    {
        id: "ga",
        name: "1. General Affairs (GA) - FL",
        targetRoleText: "★ Target Role: Junior GA Data Admin",
        tables: [
            {
                name: "armada_mobil",
                rowCount: 5,
                desc: "Daftar seluruh kendaraan operasional kantor (plat nomor, jenis, tipe bbm, status)",
                columns: [
                    { name: "id", type: "INTEGER (PK)" },
                    { name: "plat_nomor", type: "TEXT" },
                    { name: "merek_model", type: "TEXT" },
                    { name: "jenis", type: "TEXT" },
                    { name: "tipe_bbm", type: "TEXT" },
                    { name: "tahun", type: "INTEGER" },
                    { name: "status_armada", type: "TEXT" },
                    { name: "lokasi_pool", type: "TEXT" }
                ]
            },
            {
                name: "sopir_driver",
                rowCount: 4,
                desc: "Informasi pengemudi dinas, nomor SIM, status tugas lapangan.",
                columns: [
                    { name: "id", type: "INTEGER (PK)" },
                    { name: "nama_driver", type: "TEXT" },
                    { name: "no_sim", type: "TEXT" },
                    { name: "no_telp", type: "TEXT" },
                    { name: "status_tugas", type: "TEXT" }
                ]
            }
        ],
        episodes: [
            {
                id: 1,
                title: "Menarik Semua Data Armada",
                avatarChar: "M",
                avatarName: "DIREKTUR OPERASIONAL",
                dialog: "Selamat datang <strong>Budi</strong> di tim General Affairs & Operasional! Tugas pertamamu adalah menarik seluruh rekaman data dari tabel <strong>armada_mobil</strong> kantor. Kita butuh gambaran keseluruhan aset kendaraan saat ini.",
                targetText: "Tulis query SQL untuk mengambil seluruh baris dan kolom dari tabel <strong>armada_mobil</strong>.",
                hints: [
                    "Gunakan perintah dasar pengambilan data <code>SELECT</code> dengan simbol <code>*</code> untuk seluruh kolom.",
                    "Jangan lupa gunakan <code>FROM</code> untuk menyebutkan tabelnya."
                ],
                expectedQuery: "SELECT * FROM armada_mobil",
                targetTableHTML: `
                    <tr><th>id</th><th>plat_nomor</th><th>merek_model</th><th>...</th></tr>
                    <tr><td>1</td><td>B 1234 GA</td><td>Toyota Hilux 2.4 D</td><td>...</td></tr>
                    <tr><td>2</td><td>B 5678 GA</td><td>Toyota Avanza 1.3 G</td><td>...</td></tr>
                `,
                xp: 100
            },
            {
                id: 2,
                title: "Proyeksi Kolom Penting",
                avatarChar: "M",
                avatarName: "DIREKTUR OPERASIONAL",
                dialog: "Bagus! Sekarang laporannya terlalu panjang. Bisakah kamu tampilkan hanya kolom <strong>plat_nomor</strong>, <strong>merek_model</strong>, dan <strong>jenis</strong> saja dari tabel <strong>armada_mobil</strong>?",
                targetText: "Tulis query SQL untuk mengambil 3 kolom: <code>plat_nomor</code>, <code>merek_model</code>, dan <code>jenis</code> dari tabel <strong>armada_mobil</strong>.",
                hints: [
                    "Ganti simbol <code>*</code> dengan nama-nama kolom yang diminta, dipisahkan dengan koma."
                ],
                expectedQuery: "SELECT plat_nomor, merek_model, jenis FROM armada_mobil",
                targetTableHTML: `
                    <tr><th>plat_nomor</th><th>merek_model</th><th>jenis</th></tr>
                    <tr><td>B 1234 GA</td><td>Toyota Hilux 2.4 D</td><td>Pickup Double Cabin</td></tr>
                    <tr><td>B 5678 GA</td><td>Toyota Avanza 1.3 G</td><td>MPV Operasional</td></tr>
                `,
                xp: 150
            },
            {
                id: 3,
                title: "Filter Kendaraan Tersedia",
                avatarChar: "D",
                avatarName: "DISPATCHER POOL",
                dialog: "Halo! Saya butuh daftar mobil yang sedang bisa dipakai sekarang. Tolong ambil semua kolom dari <strong>armada_mobil</strong>, tapi hanya yang <strong>status_armada</strong> nya bernilai 'Tersedia'.",
                targetText: "Gunakan klausa <code>WHERE</code> untuk mengambil semua kolom dari <strong>armada_mobil</strong> yang memiliki status 'Tersedia'.",
                hints: [
                    "Klausa filter: <code>WHERE status_armada = 'Tersedia'</code>",
                    "Pastikan menggunakan tanda kutip tunggal (' ') untuk teks string."
                ],
                expectedQuery: "SELECT * FROM armada_mobil WHERE status_armada = 'Tersedia'",
                targetTableHTML: `
                    <tr><th>id</th><th>plat_nomor</th><th>status_armada</th><th>...</th></tr>
                    <tr><td>1</td><td>B 1234 GA</td><td>Tersedia</td><td>...</td></tr>
                    <tr><td>4</td><td>B 3344 GA</td><td>Tersedia</td><td>...</td></tr>
                `,
                xp: 200
            },
            {
                id: 4,
                title: "Kendaraan Terbaru",
                avatarChar: "M",
                avatarName: "DIREKTUR OPERASIONAL",
                dialog: "Tolong berikan daftar semua <strong>armada_mobil</strong>, tapi urutkan dari kendaraan yang paling baru (tahun terbesar ke terkecil).",
                targetText: "Ambil semua data dari <strong>armada_mobil</strong>, dan urutkan berdasarkan <strong>tahun</strong> secara <em>descending</em>.",
                hints: [
                    "Gunakan <code>ORDER BY tahun DESC</code> di akhir query."
                ],
                expectedQuery: "SELECT * FROM armada_mobil ORDER BY tahun DESC",
                targetTableHTML: `
                    <tr><th>id</th><th>plat_nomor</th><th>tahun</th><th>...</th></tr>
                    <tr><td>4</td><td>B 3344 GA</td><td>2024</td><td>...</td></tr>
                    <tr><td>2</td><td>B 5678 GA</td><td>2023</td><td>...</td></tr>
                    <tr><td>1</td><td>B 1234 GA</td><td>2022</td><td>...</td></tr>
                `,
                xp: 250
            },
            {
                id: 5,
                title: "Pencarian Pola Plat Nomor (LIKE)",
                avatarChar: "D",
                avatarName: "DISPATCHER POOL",
                dialog: "Ada laporan tilang elektronik untuk mobil yang platnya berakhiran 'GA'. Bisakah kamu cari semua mobil di <strong>armada_mobil</strong> yang <strong>plat_nomor</strong> nya diakhiri 'GA'?",
                targetText: "Gunakan operator <code>LIKE</code> dengan wildcard persen (<code>%GA</code>) untuk mencocokkan plat nomor berakhiran GA.",
                hints: [
                    "Gunakan: <code>WHERE plat_nomor LIKE '%GA'</code>"
                ],
                expectedQuery: "SELECT * FROM armada_mobil WHERE plat_nomor LIKE '%GA'",
                targetTableHTML: `
                    <tr><th>id</th><th>plat_nomor</th><th>merek_model</th><th>...</th></tr>
                    <tr><td>1</td><td>B 1234 GA</td><td>Toyota Hilux 2.4 D</td><td>...</td></tr>
                    <tr><td>2</td><td>B 5678 GA</td><td>Toyota Avanza 1.3 G</td><td>...</td></tr>
                `,
                xp: 300
            },
            {
                id: 6,
                title: "Pengemudi Siap Tugas Lapangan",
                avatarChar: "D",
                avatarName: "DISPATCHER POOL",
                dialog: "Ada tamu direksi yang perlu diantar. Tolong tampilkan <strong>nama_driver</strong> dan <strong>no_telp</strong> dari tabel <strong>sopir_driver</strong> yang memiliki <strong>status_tugas</strong> 'Tersedia'.",
                targetText: "Tarik kolom <code>nama_driver</code> dan <code>no_telp</code> dari <strong>sopir_driver</strong> yang berstatus 'Tersedia'.",
                hints: [
                    "Gunakan: <code>SELECT nama_driver, no_telp FROM sopir_driver WHERE status_tugas = 'Tersedia'</code>"
                ],
                expectedQuery: "SELECT nama_driver, no_telp FROM sopir_driver WHERE status_tugas = 'Tersedia'",
                targetTableHTML: `
                    <tr><th>nama_driver</th><th>no_telp</th></tr>
                    <tr><td>Andi Saputra</td><td>081234567890</td></tr>
                    <tr><td>Dedi Heryanto</td><td>081554433221</td></tr>
                `,
                xp: 350
            }
        ]
    },
    {
        id: "hr",
        name: "2. Human Resources (HR) - HO",
        targetRoleText: "★ Target Role: HR Data Analyst",
        tables: [
            {
                name: "karyawan_hr",
                rowCount: 8,
                desc: "Data induk karyawan kantor pusat (NIK, Nama, Posisi, Status)",
                columns: [
                    { name: "id", type: "INTEGER (PK)" },
                    { name: "nik", type: "TEXT" },
                    { name: "nama_lengkap", type: "TEXT" },
                    { name: "divisi_id", type: "INTEGER" },
                    { name: "posisi", type: "TEXT" },
                    { name: "tanggal_bergabung", type: "DATE" },
                    { name: "status_karyawan", type: "TEXT" }
                ]
            },
            {
                name: "divisi",
                rowCount: 4,
                desc: "Daftar departemen dan lokasi lantai.",
                columns: [
                    { name: "id", type: "INTEGER (PK)" },
                    { name: "nama_divisi", type: "TEXT" },
                    { name: "lokasi", type: "TEXT" },
                    { name: "manager_id", type: "INTEGER" }
                ]
            }
        ],
        episodes: [
            {
                id: 1,
                title: "Audit Database Karyawan",
                avatarChar: "H",
                avatarName: "HR DIRECTOR",
                dialog: "Kita sedang melakukan audit tahunan. Ambil seluruh data dari tabel <strong>karyawan_hr</strong> agar kita bisa mengecek rekap keseluruhan.",
                targetText: "Tulis query SQL untuk mengambil seluruh baris dan kolom dari tabel <strong>karyawan_hr</strong>.",
                hints: [
                    "Gunakan <code>SELECT * FROM karyawan_hr</code>"
                ],
                expectedQuery: "SELECT * FROM karyawan_hr",
                targetTableHTML: `
                    <tr><th>id</th><th>nik</th><th>nama_lengkap</th><th>...</th></tr>
                    <tr><td>1</td><td>HR-001</td><td>Sarah Amalia</td><td>...</td></tr>
                    <tr><td>2</td><td>HR-002</td><td>Dian Sastro</td><td>...</td></tr>
                `,
                xp: 100
            },
            {
                id: 2,
                title: "Daftar Kontak Internal",
                avatarChar: "H",
                avatarName: "HR DIRECTOR",
                dialog: "Cukup tampilkan kolom <strong>nik</strong>, <strong>nama_lengkap</strong>, dan <strong>posisi</strong> saja dari tabel <strong>karyawan_hr</strong> untuk buku saku.",
                targetText: "Tulis query SQL untuk memunculkan hanya 3 kolom tersebut.",
                hints: [
                    "Ganti * dengan nama ketiga kolom tersebut yang dipisahkan oleh tanda koma."
                ],
                expectedQuery: "SELECT nik, nama_lengkap, posisi FROM karyawan_hr",
                targetTableHTML: `
                    <tr><th>nik</th><th>nama_lengkap</th><th>posisi</th></tr>
                    <tr><td>HR-001</td><td>Sarah Amalia</td><td>HR Manager</td></tr>
                    <tr><td>HR-002</td><td>Dian Sastro</td><td>Recruiter</td></tr>
                `,
                xp: 150
            },
            {
                id: 3,
                title: "Pegawai Masa Percobaan",
                avatarChar: "R",
                avatarName: "RECRUITER",
                dialog: "Halo, tolong tarik semua data dari <strong>karyawan_hr</strong> tapi khusus yang <strong>status_karyawan</strong> nya 'Probation'. Saya mau evaluasi mereka.",
                targetText: "Gunakan klausa WHERE untuk mem-filter status_karyawan.",
                hints: [
                    "Contoh: <code>WHERE status_karyawan = 'Probation'</code>"
                ],
                expectedQuery: "SELECT * FROM karyawan_hr WHERE status_karyawan = 'Probation'",
                targetTableHTML: `
                    <tr><th>id</th><th>nik</th><th>status_karyawan</th><th>...</th></tr>
                    <tr><td>8</td><td>IT-002</td><td>Probation</td><td>...</td></tr>
                `,
                xp: 200
            },
            {
                id: 4,
                title: "Relasi Karyawan & Divisi (INNER JOIN)",
                avatarChar: "H",
                avatarName: "HR DIRECTOR",
                dialog: "Tabel karyawan hanya memuat <code>divisi_id</code> numerik. Gabungkan tabel <strong>karyawan_hr</strong> dengan <strong>divisi</strong> untuk memunculkan <strong>nama_lengkap</strong>, <strong>posisi</strong>, dan <strong>nama_divisi</strong>!",
                targetText: "Gunakan klausa <code>INNER JOIN</code> pada relasi <code>karyawan_hr.divisi_id = divisi.id</code>.",
                hints: [
                    "Tulis: <code>SELECT k.nama_lengkap, k.posisi, d.nama_divisi FROM karyawan_hr k JOIN divisi d ON k.divisi_id = d.id</code>"
                ],
                expectedQuery: "SELECT k.nama_lengkap, k.posisi, d.nama_divisi FROM karyawan_hr k JOIN divisi d ON k.divisi_id = d.id",
                targetTableHTML: `
                    <tr><th>nama_lengkap</th><th>posisi</th><th>nama_divisi</th></tr>
                    <tr><td>Sarah Amalia</td><td>HR Manager</td><td>Human Resources</td></tr>
                    <tr><td>Budi Hartono</td><td>Finance Manager</td><td>Finance & Accounting</td></tr>
                `,
                xp: 300
            },
            {
                id: 5,
                title: "Rekap Jumlah Karyawan per Divisi (GROUP BY)",
                avatarChar: "H",
                avatarName: "HR DIRECTOR",
                dialog: "Manajemen ingin tahu headcount per unit kerja. Hitung jumlah karyawan di setiap divisi menggunakan <code>COUNT</code> dan <code>GROUP BY</code>!",
                targetText: "Tampilkan <code>d.nama_divisi</code> dan <code>COUNT(k.id) AS total_karyawan</code> dari penggabungan tabel divisi dan karyawan.",
                hints: [
                    "Gunakan: <code>SELECT d.nama_divisi, COUNT(k.id) AS total_karyawan FROM divisi d JOIN karyawan_hr k ON d.id = k.divisi_id GROUP BY d.nama_divisi</code>"
                ],
                expectedQuery: "SELECT d.nama_divisi, COUNT(k.id) AS total_karyawan FROM divisi d JOIN karyawan_hr k ON d.id = k.divisi_id GROUP BY d.nama_divisi",
                targetTableHTML: `
                    <tr><th>nama_divisi</th><th>total_karyawan</th></tr>
                    <tr><td>Human Resources</td><td>2</td></tr>
                    <tr><td>Finance & Accounting</td><td>2</td></tr>
                `,
                xp: 350
            },
            {
                id: 6,
                title: "Karyawan Paling Senior (ORDER BY Tanggal)",
                avatarChar: "R",
                avatarName: "RECRUITER",
                dialog: "Kami akan memberikan penghargaan loyalitas. Tampilkan <strong>nama_lengkap</strong>, <strong>posisi</strong>, dan <strong>tanggal_bergabung</strong> diurutkan dari yang paling awal bergabung (ASC)!",
                targetText: "Urutkan data <strong>karyawan_hr</strong> berdasarkan <code>tanggal_bergabung ASC</code>.",
                hints: [
                    "Gunakan: <code>SELECT nama_lengkap, posisi, tanggal_bergabung FROM karyawan_hr ORDER BY tanggal_bergabung ASC</code>"
                ],
                expectedQuery: "SELECT nama_lengkap, posisi, tanggal_bergabung FROM karyawan_hr ORDER BY tanggal_bergabung ASC",
                targetTableHTML: `
                    <tr><th>nama_lengkap</th><th>posisi</th><th>tanggal_bergabung</th></tr>
                    <tr><td>Reza Rahadian</td><td>IT Manager</td><td>2017-09-01</td></tr>
                    <tr><td>Budi Hartono</td><td>Finance Manager</td><td>2018-05-10</td></tr>
                `,
                xp: 400
            }
        ]
    },
    {
        id: "finance",
        name: "3. Finance & Accounting - HO",
        targetRoleText: "★ Target Role: Finance Administrator",
        tables: [
            {
                name: "invoice_tagihan",
                rowCount: 5,
                desc: "Tagihan masuk dari vendor (No Invoice, Nominal, Status)",
                columns: [
                    { name: "id", type: "INTEGER (PK)" },
                    { name: "no_invoice", type: "TEXT" },
                    { name: "vendor_id", type: "INTEGER" },
                    { name: "tanggal_invoice", type: "DATE" },
                    { name: "nominal", type: "DECIMAL" },
                    { name: "status_bayar", type: "TEXT" }
                ]
            },
            {
                name: "vendor",
                rowCount: 4,
                desc: "Mitra pemasok perusahaan.",
                columns: [
                    { name: "id", type: "INTEGER (PK)" },
                    { name: "nama_vendor", type: "TEXT" },
                    { name: "kategori", type: "TEXT" },
                    { name: "npwp", type: "TEXT" },
                    { name: "status_aktif", type: "BOOLEAN" }
                ]
            }
        ],
        episodes: [
            {
                id: 1,
                title: "Tumpukan Invoice Masuk",
                avatarChar: "F",
                avatarName: "CHIEF FINANCIAL OFFICER",
                dialog: "Tolong buka semua data dari <strong>invoice_tagihan</strong>. Saya ingin melihat apa saja tagihan bulan ini.",
                targetText: "Tulis query SQL untuk mengambil seluruh baris dan kolom dari tabel <strong>invoice_tagihan</strong>.",
                hints: [
                    "Gunakan <code>SELECT * FROM invoice_tagihan</code>"
                ],
                expectedQuery: "SELECT * FROM invoice_tagihan",
                targetTableHTML: `
                    <tr><th>id</th><th>no_invoice</th><th>nominal</th><th>...</th></tr>
                    <tr><td>1</td><td>INV-JA-2023-001</td><td>25000000.00</td><td>...</td></tr>
                    <tr><td>2</td><td>INV-JA-2023-002</td><td>12500000.50</td><td>...</td></tr>
                `,
                xp: 100
            },
            {
                id: 2,
                title: "Penyaringan Tagihan Tertunda",
                avatarChar: "F",
                avatarName: "CHIEF FINANCIAL OFFICER",
                dialog: "Manajemen arus kas ingin tahu invoice mana saja yang <strong>status_bayar</strong> nya belum berstatus 'Lunas'!",
                targetText: "Ambil seluruh data <strong>invoice_tagihan</strong> di mana <code>status_bayar != 'Lunas'</code>.",
                hints: [
                    "Gunakan operator tidak sama dengan <code>!=</code> atau <code>&lt;&gt;</code>: <code>WHERE status_bayar != 'Lunas'</code>"
                ],
                expectedQuery: "SELECT * FROM invoice_tagihan WHERE status_bayar != 'Lunas'",
                targetTableHTML: `
                    <tr><th>id</th><th>no_invoice</th><th>nominal</th><th>status_bayar</th></tr>
                    <tr><td>2</td><td>INV-JA-2023-002</td><td>12500000.50</td><td>Menunggu Pembayaran</td></tr>
                    <tr><td>4</td><td>INV-IL-2023-088</td><td>8900000.00</td><td>Diproses</td></tr>
                `,
                xp: 180
            },
            {
                id: 3,
                title: "Total Beban & Rata-rata Invoice (SUM & AVG)",
                avatarChar: "F",
                avatarName: "CHIEF FINANCIAL OFFICER",
                dialog: "Berapa total rupiah tagihan dan rata-rata per invoice bulan ini? Hitung menggunakan fungsi <code>SUM(nominal)</code> dan <code>AVG(nominal)</code>!",
                targetText: "Tulis query untuk menampilkan <code>SUM(nominal) AS total_tagihan</code> dan <code>AVG(nominal) AS rata_rata</code> dari <strong>invoice_tagihan</strong>.",
                hints: [
                    "Tulis: <code>SELECT SUM(nominal) AS total_tagihan, AVG(nominal) AS rata_rata FROM invoice_tagihan</code>"
                ],
                expectedQuery: "SELECT SUM(nominal) AS total_tagihan, AVG(nominal) AS rata_rata FROM invoice_tagihan",
                targetTableHTML: `
                    <tr><th>total_tagihan</th><th>rata_rata</th></tr>
                    <tr><td>54100000.50</td><td>10820000.10</td></tr>
                `,
                xp: 260
            },
            {
                id: 4,
                title: "Audit Vendor Mitra Aktif",
                avatarChar: "V",
                avatarName: "PROCUREMENT SPECIALIST",
                dialog: "Tampilkan <strong>nama_vendor</strong>, <strong>kategori</strong>, dan <strong>npwp</strong> dari tabel <strong>vendor</strong> yang berstatus aktif (<code>status_aktif = 1</code>).",
                targetText: "Ambil kolom <code>nama_vendor</code>, <code>kategori</code>, <code>npwp</code> dari <strong>vendor</strong> dengan filter status aktif.",
                hints: [
                    "Gunakan: <code>SELECT nama_vendor, kategori, npwp FROM vendor WHERE status_aktif = 1</code>"
                ],
                expectedQuery: "SELECT nama_vendor, kategori, npwp FROM vendor WHERE status_aktif = 1",
                targetTableHTML: `
                    <tr><th>nama_vendor</th><th>kategori</th><th>npwp</th></tr>
                    <tr><td>PT Jaya Abadi IT</td><td>IT Hardware</td><td>01.234.567.8-091.000</td></tr>
                    <tr><td>CV Berkah Catering</td><td>Konsumsi</td><td>02.345.678.9-012.000</td></tr>
                `,
                xp: 220
            },
            {
                id: 5,
                title: "Relasi Tagihan & Nama Vendor (JOIN)",
                avatarChar: "F",
                avatarName: "CHIEF FINANCIAL OFFICER",
                dialog: "Laporan invoice harus mencantumkan nama rekanan. Hubungkan tabel <strong>invoice_tagihan</strong> dengan <strong>vendor</strong> untuk menampilkan <strong>no_invoice</strong>, <strong>nama_vendor</strong>, dan <strong>nominal</strong>!",
                targetText: "Gunakan <code>JOIN</code> antara <strong>invoice_tagihan</strong> dan <strong>vendor</strong> pada kolom <code>vendor_id = vendor.id</code>.",
                hints: [
                    "Tulis: <code>SELECT i.no_invoice, v.nama_vendor, i.nominal, i.status_bayar FROM invoice_tagihan i JOIN vendor v ON i.vendor_id = v.id</code>"
                ],
                expectedQuery: "SELECT i.no_invoice, v.nama_vendor, i.nominal, i.status_bayar FROM invoice_tagihan i JOIN vendor v ON i.vendor_id = v.id",
                targetTableHTML: `
                    <tr><th>no_invoice</th><th>nama_vendor</th><th>nominal</th><th>status_bayar</th></tr>
                    <tr><td>INV-JA-2023-001</td><td>PT Jaya Abadi IT</td><td>25000000.00</td><td>Lunas</td></tr>
                    <tr><td>INV-BC-2023-015</td><td>CV Berkah Catering</td><td>4500000.00</td><td>Lunas</td></tr>
                `,
                xp: 380
            }
        ]
    },
    {
        id: "warehouse",
        name: "4. Logistics & Warehouse (Gudang)",
        targetRoleText: "★ Target Role: Inventory Data Controller",
        tables: [
            {
                name: "produk_gudang",
                rowCount: 6,
                desc: "Data inventaris barang gudang (SKU, Nama, Kategori, Stok, Harga Satuan, Rak)",
                columns: [
                    { name: "id", type: "INTEGER (PK)" },
                    { name: "kode_sku", type: "TEXT" },
                    { name: "nama_barang", type: "TEXT" },
                    { name: "kategori", type: "TEXT" },
                    { name: "stok", type: "INTEGER" },
                    { name: "harga_satuan", type: "DECIMAL" },
                    { name: "lokasi_rak", type: "TEXT" }
                ]
            },
            {
                name: "mutasi_stok",
                rowCount: 5,
                desc: "Log keluar-masuk pergerakan barang gudang.",
                columns: [
                    { name: "id", type: "INTEGER (PK)" },
                    { name: "no_mutasi", type: "TEXT" },
                    { name: "barang_id", type: "INTEGER" },
                    { name: "jenis_mutasi", type: "TEXT" },
                    { name: "jumlah", type: "INTEGER" },
                    { name: "tanggal_mutasi", type: "DATE" },
                    { name: "keterangan", type: "TEXT" }
                ]
            }
        ],
        episodes: [
            {
                id: 1,
                title: "Audit Stok Barang Menipis",
                avatarChar: "W",
                avatarName: "KEPALA GUDANG LOGISTIK",
                dialog: "Selamat bertugas di Logistik! Kami harus segera membuat Purchase Order barang yang menipis. Tolong cari semua barang di <strong>produk_gudang</strong> yang <strong>stok</strong> nya kurang dari atau sama dengan 10 unit!",
                targetText: "Tulis query SQL untuk menampilkan seluruh kolom dari <strong>produk_gudang</strong> dengan kondisi <code>stok <= 10</code>.",
                hints: [
                    "Gunakan: <code>SELECT * FROM produk_gudang WHERE stok <= 10</code>"
                ],
                expectedQuery: "SELECT * FROM produk_gudang WHERE stok <= 10",
                targetTableHTML: `
                    <tr><th>kode_sku</th><th>nama_barang</th><th>stok</th><th>lokasi_rak</th></tr>
                    <tr><td>SKU-MON-002</td><td>Monitor Dell 27 Inch 4K</td><td>8</td><td>Rak A-02</td></tr>
                    <tr><td>SKU-TNR-005</td><td>Toner Printer HP LaserJet</td><td>5</td><td>Rak C-01</td></tr>
                    <tr><td>SKU-SRV-006</td><td>Server Rack 42U Enclosure</td><td>2</td><td>Rak D-01</td></tr>
                `,
                xp: 150
            },
            {
                id: 2,
                title: "Barang Bernilai Aset Tertinggi",
                avatarChar: "W",
                avatarName: "KEPALA GUDANG LOGISTIK",
                dialog: "Untuk keperluan asuransi aset gudang, tampilkan <strong>nama_barang</strong>, <strong>kategori</strong>, dan <strong>harga_satuan</strong> diurutkan dari harga termahal ke termurah (DESC).",
                targetText: "Ambil kolom nama, kategori, dan harga dari <strong>produk_gudang</strong> dengan <code>ORDER BY harga_satuan DESC</code>.",
                hints: [
                    "Gunakan: <code>SELECT nama_barang, kategori, harga_satuan FROM produk_gudang ORDER BY harga_satuan DESC</code>"
                ],
                expectedQuery: "SELECT nama_barang, kategori, harga_satuan FROM produk_gudang ORDER BY harga_satuan DESC",
                targetTableHTML: `
                    <tr><th>nama_barang</th><th>kategori</th><th>harga_satuan</th></tr>
                    <tr><td>Server Rack 42U Enclosure</td><td>Infrastruktur IT</td><td>34000000.00</td></tr>
                    <tr><td>Laptop ThinkPad T14 Gen 3</td><td>Elektronik IT</td><td>18500000.00</td></tr>
                `,
                xp: 200
            },
            {
                id: 3,
                title: "Kalkulasi Total Nilai Valuasi Barang",
                avatarChar: "W",
                avatarName: "KEPALA GUDANG LOGISTIK",
                dialog: "Hitung total nilai aset (stok dikalikan harga satuan) untuk setiap barang! Tampilkan <strong>nama_barang</strong>, <strong>stok</strong>, <strong>harga_satuan</strong>, dan kolom kalkulasi <code>(stok * harga_satuan) AS nilai_total</code>.",
                targetText: "Lakukan operasi perkalian kolom numerik dalam klausa SELECT.",
                hints: [
                    "Gunakan formula: <code>SELECT nama_barang, stok, harga_satuan, (stok * harga_satuan) AS nilai_total FROM produk_gudang</code>"
                ],
                expectedQuery: "SELECT nama_barang, stok, harga_satuan, (stok * harga_satuan) AS nilai_total FROM produk_gudang",
                targetTableHTML: `
                    <tr><th>nama_barang</th><th>stok</th><th>harga_satuan</th><th>nilai_total</th></tr>
                    <tr><td>Laptop ThinkPad T14 Gen 3</td><td>12</td><td>18500000.00</td><td>222000000.00</td></tr>
                    <tr><td>Monitor Dell 27 Inch 4K</td><td>8</td><td>4800000.00</td><td>38400000.00</td></tr>
                `,
                xp: 300
            },
            {
                id: 4,
                title: "Pelacakan Mutasi Pengeluaran Barang (JOIN)",
                avatarChar: "W",
                avatarName: "KEPALA GUDANG LOGISTIK",
                dialog: "Ada barang keluar yang perlu diverifikasi. Hubungkan tabel <strong>mutasi_stok</strong> dengan <strong>produk_gudang</strong> untuk menampilkan mutasi dengan <code>jenis_mutasi = 'Keluar'</code>!",
                targetText: "Lakukan JOIN pada <code>mutasi_stok.barang_id = produk_gudang.id</code> dengan filter jenis_mutasi 'Keluar'.",
                hints: [
                    "Tulis: <code>SELECT m.no_mutasi, p.nama_barang, m.jumlah, m.keterangan FROM mutasi_stok m JOIN produk_gudang p ON m.barang_id = p.id WHERE m.jenis_mutasi = 'Keluar'</code>"
                ],
                expectedQuery: "SELECT m.no_mutasi, p.nama_barang, m.jumlah, m.keterangan FROM mutasi_stok m JOIN produk_gudang p ON m.barang_id = p.id WHERE m.jenis_mutasi = 'Keluar'",
                targetTableHTML: `
                    <tr><th>no_mutasi</th><th>nama_barang</th><th>jumlah</th><th>keterangan</th></tr>
                    <tr><td>MUT-2023-002</td><td>Laptop ThinkPad T14 Gen 3</td><td>2</td><td>Alokasi Tim Data Analyst</td></tr>
                    <tr><td>MUT-2023-003</td><td>Kertas HVS A4 80gr 1 Dus</td><td>15</td><td>Kebutuhan Divisi Finance</td></tr>
                `,
                xp: 400
            }
        ]
    },
    {
        id: "helpdesk",
        name: "5. IT Helpdesk & Infrastructure",
        targetRoleText: "★ Target Role: IT Service Desk Analyst",
        tables: [
            {
                name: "tiket_helpdesk",
                rowCount: 6,
                desc: "Daftar tiket aduan insiden teknis karyawan kantor.",
                columns: [
                    { name: "id", type: "INTEGER (PK)" },
                    { name: "no_tiket", type: "TEXT" },
                    { name: "nama_karyawan", type: "TEXT" },
                    { name: "divisi_asal", type: "TEXT" },
                    { name: "kategori_masalah", type: "TEXT" },
                    { name: "prioritas", type: "TEXT" },
                    { name: "status_tiket", type: "TEXT" },
                    { name: "tanggal_lapor", type: "DATE" }
                ]
            }
        ],
        episodes: [
            {
                id: 1,
                title: "Insiden Prioritas Tinggi & Kritis",
                avatarChar: "I",
                avatarName: "IT OPERATIONS LEAD",
                dialog: "SLA layanan kita sedang diawasi. Tolong segera tarik semua tiket di <strong>tiket_helpdesk</strong> yang memiliki <strong>prioritas</strong> 'Tinggi' atau 'Kritis'!",
                targetText: "Gunakan operator <code>IN ('Tinggi', 'Kritis')</code> atau <code>OR</code> untuk menyaring insiden gawat.",
                hints: [
                    "Tulis: <code>SELECT * FROM tiket_helpdesk WHERE prioritas IN ('Tinggi', 'Kritis')</code>"
                ],
                expectedQuery: "SELECT * FROM tiket_helpdesk WHERE prioritas IN ('Tinggi', 'Kritis')",
                targetTableHTML: `
                    <tr><th>no_tiket</th><th>nama_karyawan</th><th>kategori_masalah</th><th>prioritas</th></tr>
                    <tr><td>TKT-1002</td><td>Budi Hartono</td><td>VPN Lambat saat Close Buku</td><td>Tinggi</td></tr>
                    <tr><td>TKT-1004</td><td>Sri Mulyani</td><td>Akses Server Database Terkunci</td><td>Kritis</td></tr>
                `,
                xp: 150
            },
            {
                id: 2,
                title: "Tiket Yang Belum Selesai (Pending Issues)",
                avatarChar: "I",
                avatarName: "IT OPERATIONS LEAD",
                dialog: "Tampilkan <strong>no_tiket</strong>, <strong>nama_karyawan</strong>, <strong>divisi_asal</strong>, dan <strong>status_tiket</strong> yang belum berstatus 'Selesai'!",
                targetText: "Gunakan filter <code>WHERE status_tiket != 'Selesai'</code>.",
                hints: [
                    "Tulis: <code>SELECT no_tiket, nama_karyawan, divisi_asal, status_tiket FROM tiket_helpdesk WHERE status_tiket != 'Selesai'</code>"
                ],
                expectedQuery: "SELECT no_tiket, nama_karyawan, divisi_asal, status_tiket FROM tiket_helpdesk WHERE status_tiket != 'Selesai'",
                targetTableHTML: `
                    <tr><th>no_tiket</th><th>nama_karyawan</th><th>divisi_asal</th><th>status_tiket</th></tr>
                    <tr><td>TKT-1002</td><td>Budi Hartono</td><td>Finance & Accounting</td><td>Dalam Proses</td></tr>
                    <tr><td>TKT-1004</td><td>Sri Mulyani</td><td>Finance & Accounting</td><td>Dalam Proses</td></tr>
                `,
                xp: 220
            },
            {
                id: 3,
                title: "Rekap Frekuensi Masalah per Divisi (GROUP BY)",
                avatarChar: "I",
                avatarName: "IT OPERATIONS LEAD",
                dialog: "Divisi mana yang paling sering melaporkan kendala IT? Rekap jumlah tiket per divisi menggunakan <code>COUNT(*)</code> dan <code>GROUP BY divisi_asal</code>!",
                targetText: "Tulis query agregasi pengelompokan berdasarkan divisi pengirim.",
                hints: [
                    "Tulis: <code>SELECT divisi_asal, COUNT(*) AS jumlah_tiket FROM tiket_helpdesk GROUP BY divisi_asal ORDER BY jumlah_tiket DESC</code>"
                ],
                expectedQuery: "SELECT divisi_asal, COUNT(*) AS jumlah_tiket FROM tiket_helpdesk GROUP BY divisi_asal ORDER BY jumlah_tiket DESC",
                targetTableHTML: `
                    <tr><th>divisi_asal</th><th>jumlah_tiket</th></tr>
                    <tr><td>Finance & Accounting</td><td>2</td></tr>
                    <tr><td>Human Resources</td><td>2</td></tr>
                    <tr><td>General Affairs</td><td>2</td></tr>
                `,
                xp: 320
            },
            {
                id: 4,
                title: "Pencarian Masalah Jaringan & Wi-Fi (LIKE)",
                avatarChar: "I",
                avatarName: "IT OPERATIONS LEAD",
                dialog: "Ada isu konektivitas di kantor. Cari semua tiket yang memuat kata 'VPN' atau 'Wi-Fi' di kolom <strong>kategori_masalah</strong>!",
                targetText: "Gunakan operator <code>LIKE '%VPN%' OR kategori_masalah LIKE '%Wi-Fi%'</code>.",
                hints: [
                    "Tulis: <code>SELECT * FROM tiket_helpdesk WHERE kategori_masalah LIKE '%VPN%' OR kategori_masalah LIKE '%Wi-Fi%'</code>"
                ],
                expectedQuery: "SELECT * FROM tiket_helpdesk WHERE kategori_masalah LIKE '%VPN%' OR kategori_masalah LIKE '%Wi-Fi%'",
                targetTableHTML: `
                    <tr><th>no_tiket</th><th>nama_karyawan</th><th>kategori_masalah</th><th>status_tiket</th></tr>
                    <tr><td>TKT-1002</td><td>Budi Hartono</td><td>VPN Lambat saat Close Buku</td><td>Dalam Proses</td></tr>
                    <tr><td>TKT-1006</td><td>Rudy Salim</td><td>Koneksi Wi-Fi Ruang Rapat Putus</td><td>Menunggu Persetujuan</td></tr>
                `,
                xp: 420
            }
        ]
    }
];

window.questRoles = questRoles;

const questTracks = {
    sql: {
        id: "sql",
        name: "SQL (Database & Query)",
        mode: "text/x-sql",
        editorTitle: "[ SQL Worksheet ]*",
        helperButtons: [
            { label: "SELECT", insert: "SELECT " },
            { label: "*", insert: "* " },
            { label: "FROM", insert: "FROM " },
            { label: "WHERE", insert: "WHERE " },
            { label: "LIKE '%...%'", insert: "LIKE '%...%'" },
            { label: "JOIN", insert: "JOIN " },
            { label: "ON", insert: "ON " },
            { label: "GROUP BY", insert: "GROUP BY " },
            { label: "ORDER BY", insert: "ORDER BY " },
            { label: "COUNT(*)", insert: "COUNT(*)" }
        ],
        roles: questRoles
    },

    html_css: {
        id: "html_css",
        name: "HTML & CSS (Layout Architect)",
        mode: "text/html",
        editorTitle: "[ HTML & CSS Layout Studio ]*",
        helperButtons: [
            { label: "<header>", insert: "<header class=\"app-header\">\n  \n</header>" },
            { label: "<nav>", insert: "<nav class=\"navbar\">\n  \n</nav>" },
            { label: "<div class=\"grid\">", insert: "<div class=\"split-layout\">\n  \n</div>" },
            { label: "<section>", insert: "<section class=\"panel\">\n  \n</section>" },
            { label: "display: flex", insert: "display: flex;\njustify-content: space-between;\nalign-items: center;" },
            { label: "display: grid", insert: "display: grid;\ngrid-template-columns: 1fr 1fr;\ngap: 20px;" },
            { label: "border-radius", insert: "border-radius: 8px;" }
        ],
        roles: [
            {
                id: "layout_architect",
                name: "1. Front-End UI Layout Architect",
                targetRoleText: "★ Target Role: Junior UI/UX & Layout Specialist",
                tables: [
                    {
                        name: "semantic_tags",
                        rowCount: 6,
                        desc: "Tag Semantik HTML5 untuk struktur halaman yang teratur dan SEO-friendly.",
                        columns: [
                            { name: "<header>", type: "Bagian atas (logo, judul)" },
                            { name: "<nav>", type: "Wadah link navigasi" },
                            { name: "<aside>", type: "Sidebar / panel pendukung" },
                            { name: "<main>", type: "Konten utama halaman" },
                            { name: "<section>", type: "Grup konten tematik" }
                        ]
                    },
                    {
                        name: "css_layout_modes",
                        rowCount: 3,
                        desc: "Metode tata letak modern CSS.",
                        columns: [
                            { name: "Flexbox", type: "Tata letak 1 Dimensi (Baris/Kolom)" },
                            { name: "CSS Grid", type: "Tata letak 2 Dimensi (Baris & Kolom)" },
                            { name: "Tokens", type: "Variabel warna, padding, radius" }
                        ]
                    }
                ],
                episodes: [
                    {
                        id: 1,
                        title: "Kerangka Semantik & Header Dashboard",
                        avatarChar: "U",
                        avatarName: "LEAD FRONTEND ENGINEER",
                        dialog: "Halo developer! Mari kita mulai dari dasar. Buatlah elemen <code>&lt;header class=\"app-header\"&gt;</code> yang memuat judul <code>&lt;h1&gt;Lensa Dashboard&lt;/h1&gt;</code> dan subjudul <code>&lt;p&gt;Ruang Belajar Mandiri&lt;/p&gt;</code> dengan gaya CSS latar belakang biru (<code>background: #0284c7; color: white; padding: 18px; border-radius: 8px;</code>).",
                        targetText: "Ketik kode HTML beserta blok <code>&lt;style&gt;</code> untuk menghasilkan Header Dashboard yang rapi.",
                        hints: [
                            "Gunakan tag <code>&lt;header class=\"app-header\"&gt;</code> dan tutup dengan <code>&lt;/header&gt;</code>.",
                            "Tuliskan aturan CSS di dalam tag <code>&lt;style&gt;</code>."
                        ],
                        initialCode: `<style>
  .app-header {
    background: #0284c7;
    color: white;
    padding: 18px;
    border-radius: 8px;
    font-family: sans-serif;
  }
  .app-header h1 { margin: 0 0 4px 0; font-size: 20px; }
  .app-header p { margin: 0; font-size: 13px; opacity: 0.9; }
</style>

<header class="app-header">
  <h1>Lensa Dashboard</h1>
  <p>Ruang Belajar Mandiri</p>
</header>`,
                        expectedKeywords: ["app-header", "Lensa Dashboard", "Ruang Belajar", "background", "#0284c7"],
                        xp: 150
                    },
                    {
                        id: 2,
                        title: "Navigasi Bar dengan Flexbox",
                        avatarChar: "U",
                        avatarName: "LEAD FRONTEND ENGINEER",
                        dialog: "Hebat! Sekarang kita butuh Navbar. Gunakan <code>display: flex</code> dengan <code>justify-content: space-between</code> agar logo berada di ujung kiri dan menu link berada di ujung kanan secara horizontal.",
                        targetText: "Buat elemen <code>&lt;nav class=\"navbar\"&gt;</code> dengan CSS Flexbox.",
                        hints: [
                            "Aturan kunci: <code>display: flex; justify-content: space-between; align-items: center;</code>",
                            "Gunakan elemen <code>&lt;div&gt;Logo&lt;/div&gt;</code> dan <code>&lt;div&gt;Menu&lt;/div&gt;</code> di dalamnya."
                        ],
                        initialCode: `<style>
  .navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    padding: 12px 20px;
    border-radius: 8px;
    font-family: sans-serif;
  }
  .nav-brand { font-weight: bold; color: #0284c7; font-size: 16px; }
  .nav-links a { color: #64748b; text-decoration: none; margin-left: 16px; font-size: 13px; }
</style>

<nav class="navbar">
  <div class="nav-brand">⚡ LensaLaporan</div>
  <div class="nav-links">
    <a href="#">Dashboard</a>
    <a href="#">Katalog</a>
    <a href="#">Akun</a>
  </div>
</nav>`,
                        expectedKeywords: ["display: flex", "justify-content", "space-between", "navbar", "LensaLaporan"],
                        xp: 200
                    },
                    {
                        id: 3,
                        title: "Split Layout 2-Kolom dengan CSS Grid",
                        avatarChar: "U",
                        avatarName: "LEAD FRONTEND ENGINEER",
                        dialog: "Sekarang kita buat pola tata letak yang digunakan pada form kita: dua kolom berdampingan (Form di kiri dan Live Preview di kanan). Gunakan <code>display: grid</code> dan <code>grid-template-columns: 1fr 1fr; gap: 20px;</code>!",
                        targetText: "Buat tata letak grid 2-kolom dengan CSS Grid.",
                        hints: [
                            "Kunci CSS: <code>display: grid; grid-template-columns: 1fr 1fr; gap: 20px;</code>"
                        ],
                        initialCode: `<style>
  .split-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    font-family: sans-serif;
  }
  .box-col {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 16px;
  }
</style>

<div class="split-layout">
  <div class="box-col">
    <h3 style="margin-top:0; color:#0284c7;">Kolom 1: Formulir Input</h3>
    <p style="font-size:13px; color:#64748b;">Tempat memasukkan data kursus...</p>
  </div>
  <div class="box-col">
    <h3 style="margin-top:0; color:#10b981;">Kolom 2: Live Preview</h3>
    <p style="font-size:13px; color:#64748b;">Visual kartu terbentuk seketika...</p>
  </div>
</div>`,
                        expectedKeywords: ["display: grid", "grid-template-columns", "1fr", "gap:", "split-layout"],
                        xp: 250
                    },
                    {
                        id: 4,
                        title: "Kartu KPI Metrik Responsif",
                        avatarChar: "U",
                        avatarName: "LEAD FRONTEND ENGINEER",
                        dialog: "Buatlah kartu KPI yang menampilkan angka metrik besar (contoh: <code>100%</code>) dan label deskripsi (<code>Rata-rata Progres</code>) lengkap dengan progress bar modern!",
                        targetText: "Susun kartu KPI modern dengan CSS styling lengkap.",
                        hints: [
                            "Sertakan elemen angka besar, teks keterangan, dan sebuah <code>&lt;div class=\"progress-bar\"&gt;</code>."
                        ],
                        initialCode: `<style>
  .kpi-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    max-width: 320px;
    font-family: sans-serif;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
  }
  .kpi-num { font-size: 32px; font-weight: bold; color: #0284c7; margin: 0; }
  .kpi-label { font-size: 13px; color: #64748b; margin: 4px 0 14px 0; }
  .kpi-track { height: 8px; background: #f1f5f9; border-radius: 99px; overflow: hidden; }
  .kpi-fill { height: 100%; width: 75%; background: #10b981; border-radius: 99px; }
</style>

<div class="kpi-card">
  <p class="kpi-num">75%</p>
  <p class="kpi-label">Rata-rata Progres Belajar</p>
  <div class="kpi-track">
    <div class="kpi-fill"></div>
  </div>
</div>`,
                        expectedKeywords: ["kpi-card", "kpi-num", "kpi-track", "kpi-fill", "75%"],
                        xp: 300
                    },
                    {
                        id: 5,
                        title: "Sidebar Navigasi dengan Status Badge",
                        avatarChar: "U",
                        avatarName: "LEAD FRONTEND ENGINEER",
                        dialog: "Sekarang buatlah komponen Sidebar Navigasi vertikal dengan daftar menu link dan kotak lencana (Badge) status akun (FREE vs PRO).",
                        targetText: "Susun elemen `<aside class=\"sidebar-box\">` dengan styling CSS vertikal.",
                        hints: [
                            "Gunakan `display: flex; flex-direction: column; gap: 8px;` pada menu."
                        ],
                        initialCode: `<style>
  .sidebar-box {
    width: 220px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 16px;
    font-family: sans-serif;
  }
  .sidebar-menu { display: flex; flex-direction: column; gap: 6px; }
  .sidebar-menu a { padding: 8px 12px; border-radius: 6px; text-decoration: none; color: #334155; font-size: 13px; font-weight: 600; }
  .sidebar-menu a.active { background: #0284c7; color: white; }
  .status-badge { display: inline-block; background: #10b981; color: white; font-size: 10px; font-weight: bold; padding: 2px 6px; border-radius: 4px; margin-top: 10px; }
</style>

<aside class="sidebar-box">
  <div class="sidebar-menu">
    <a href="#" class="active">01 Ruang Belajar</a>
    <a href="#">02 Katalog Modul</a>
    <a href="#">03 SQL Arena</a>
  </div>
  <span class="status-badge">AKUN PRO AKTIF</span>
</aside>`,
                        expectedKeywords: ["sidebar-box", "sidebar-menu", "status-badge", "flex-direction: column"],
                        xp: 350
                    },
                    {
                        id: 6,
                        title: "Layout Dashboard Responsif (Grid & Flex Shell)",
                        avatarChar: "U",
                        avatarName: "LEAD FRONTEND ENGINEER",
                        dialog: "Saatnya menyatukan Sidebar dan Main Area menjadi layout dashboard 2 kolom responsif menggunakan CSS Grid.",
                        targetText: "Buat shell dashboard `.app-layout` dengan grid template 240px dan 1fr.",
                        hints: [
                            "Gunakan `grid-template-columns: 240px 1fr;`."
                        ],
                        initialCode: `<style>
  .app-layout {
    display: grid;
    grid-template-columns: 220px 1fr;
    gap: 20px;
    font-family: sans-serif;
  }
  .main-content {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 20px;
  }
</style>

<div class="app-layout">
  <aside style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px;">
    <strong>Navigasi</strong>
    <p style="font-size:12px; color:#64748b;">Ruang Belajar</p>
  </aside>
  <main class="main-content">
    <h2 style="margin-top:0; color:#0284c7;">Konten Utama Dashboard</h2>
    <p style="font-size:13px; color:#475569;">Seluruh modul pembelajaran terstruktur dimuat di sini.</p>
  </main>
</div>`,
                        expectedKeywords: ["app-layout", "grid-template-columns", "main-content", "220px"],
                        xp: 400
                    }
                ]
            }
        ]
    },

    javascript: {
        id: "javascript",
        name: "JavaScript (Interactive Form)",
        mode: "text/javascript",
        editorTitle: "[ JavaScript Live Form Studio ]*",
        helperButtons: [
            { label: "addEventListener", insert: "inputEl.addEventListener('input', (e) => {\n  \n});" },
            { label: "getElementById", insert: "document.getElementById('...')" },
            { label: "textContent", insert: ".textContent = e.target.value;" },
            { label: "style.width", insert: ".style.width = percent + '%';" },
            { label: "if (val === 100)", insert: "if (percent === 100) {\n  \n}" }
        ],
        roles: [
            {
                id: "form_engineer",
                name: "1. Interactive Form Engineer",
                targetRoleText: "★ Target Role: JavaScript Front-End Developer",
                tables: [
                    {
                        name: "dom_events",
                        rowCount: 4,
                        desc: "Event utama dalam manipulasi formulir interaktif.",
                        columns: [
                            { name: "input", type: "Ditembakkan seketika saat karakter diketik" },
                            { name: "change", type: "Ditembakkan saat fokus berpindah / selesai" },
                            { name: "submit", type: "Ditembakkan saat formulir dikirim" }
                        ]
                    },
                    {
                        name: "dom_methods",
                        rowCount: 3,
                        desc: "Metode JavaScript pengubah tampilan visual.",
                        columns: [
                            { name: "textContent", type: "Mengubah teks aman tanpa reload" },
                            { name: "style.property", type: "Mengubah atribut CSS inline langsung" },
                            { name: "classList", type: "Menambah atau menghapus kelas CSS" }
                        ]
                    }
                ],
                episodes: [
                    {
                        id: 1,
                        title: "Menangkap Ketikan Realtime (Event input)",
                        avatarChar: "J",
                        avatarName: "SENIOR JS ENGINEER",
                        dialog: "Selamat datang di modul JavaScript! Kunci formulir interaktif yang langsung membentuk visual adalah event <code>input</code>. Ambil elemen input teks dan pasang <code>addEventListener('input')</code> untuk membaca nilainya.",
                        targetText: "Lengkapi kode JavaScript di bawah agar membaca nilai input saat diketik.",
                        hints: [
                            "Gunakan <code>const input = document.getElementById('inputJudul');</code>",
                            "Gunakan <code>input.addEventListener('input', (e) => { ... });</code>"
                        ],
                        initialCode: `// Mengaitkan input formulir dengan JavaScript
const inputJudul = document.getElementById('inputJudul');
const previewJudul = document.getElementById('previewJudul');

inputJudul.addEventListener('input', (e) => {
  const teksBaru = e.target.value;
  // Update teks kartu preview secara instan
  previewJudul.textContent = teksBaru || 'Judul Default';
});`,
                        expectedKeywords: ["addEventListener", "'input'", "textContent", "target.value"],
                        xp: 200
                    },
                    {
                        id: 2,
                        title: "Live DOM Manipulation (Update Kartu Seketika)",
                        avatarChar: "J",
                        avatarName: "SENIOR JS ENGINEER",
                        dialog: "Sekarang, mari kita buat interaktivitas untuk dua field sekaligus: Judul Kursus dan Kategori (Eyebrow). Saat salah satu diketik, elemen preview yang bersangkutan harus langsung terupdate!",
                        targetText: "Tambahkan listener untuk `#inputKategori` ke `#previewKategori`.",
                        hints: [
                            "Pasang listener yang sama untuk kategori."
                        ],
                        initialCode: `const inputJudul = document.getElementById('inputJudul');
const previewJudul = document.getElementById('previewJudul');
const inputKategori = document.getElementById('inputKategori');
const previewKategori = document.getElementById('previewKategori');

inputJudul.addEventListener('input', (e) => {
  previewJudul.textContent = e.target.value || 'Judul Kursus';
});

inputKategori.addEventListener('input', (e) => {
  previewKategori.textContent = e.target.value || 'KATEGORI';
});`,
                        expectedKeywords: ["inputKategori", "previewKategori", "addEventListener", "textContent"],
                        xp: 250
                    },
                    {
                        id: 3,
                        title: "Menggerakkan Progress Bar Secara Dinamis",
                        avatarChar: "J",
                        avatarName: "SENIOR JS ENGINEER",
                        dialog: "Pengguna menggeser slider persentase <code>#sliderProgress</code>. Ambil nilainya, lalu ubah properti CSS <code>style.width</code> pada elemen <code>#progressBar</code> dan tampilkan angka persentasenya pada <code>#persenText</code>!",
                        targetText: "Update lebar garis progress bar secara dinamis menggunakan JavaScript.",
                        hints: [
                            "Gunakan: <code>progressBar.style.width = e.target.value + '%';</code>",
                            "Gunakan: <code>persenText.textContent = e.target.value + '% Selesai';</code>"
                        ],
                        initialCode: `const sliderProgress = document.getElementById('sliderProgress');
const progressBar = document.getElementById('progressBar');
const persenText = document.getElementById('persenText');

sliderProgress.addEventListener('input', (e) => {
  const persen = e.target.value;
  // Update lebar progress bar
  progressBar.style.width = persen + '%';
  // Update angka teks persentase
  persenText.textContent = persen + '% Selesai';
});`,
                        expectedKeywords: ["sliderProgress", "progressBar.style.width", "persenText.textContent", "%"],
                        xp: 300
                    },
                    {
                        id: 4,
                        title: "Logika Validasi & Status Kelulusan 100%",
                        avatarChar: "J",
                        avatarName: "SENIOR JS ENGINEER",
                        dialog: "Jika persentase mencapai 100%, ubah status badge <code>#badgeStatus</code> menjadi '✓ Selesai' dengan warna teks hijau (<code>#16a34a</code>). Jika kurang dari 100%, biarkan '⚡ Sedang Berjalan' warna biru.",
                        targetText: "Implementasikan percabangan <code>if (persen == 100)</code> untuk mengubah status lencana.",
                        hints: [
                            "Periksa apakah <code>persen == 100</code>, lalu atur <code>badgeStatus.textContent</code> dan <code>badgeStatus.style.color</code>."
                        ],
                        initialCode: `function updateBadgeStatus(persen) {
  const badgeStatus = document.getElementById('badgeStatus');
  
  if (parseInt(persen, 10) === 100) {
    badgeStatus.textContent = '✓ Selesai';
    badgeStatus.style.color = '#16a34a';
  } else {
    badgeStatus.textContent = '⚡ Sedang Berjalan';
    badgeStatus.style.color = '#0284c7';
  }
}

// Uji panggil fungsi dengan 100
updateBadgeStatus(100);`,
                        expectedKeywords: ["updateBadgeStatus", "100", "badgeStatus.textContent", "badgeStatus.style.color"],
                        xp: 350
                    },
                    {
                        id: 5,
                        title: "Penghitung Karakter & Generator Slug Otomatis",
                        avatarChar: "J",
                        avatarName: "SENIOR JS ENGINEER",
                        dialog: "Saat judul diketik, kita ingin secara otomatis menghasilkan slug ramah-URL (huruf kecil, spasi jadi strip) dan menampilkan sisa karakter yang diperbolehkan.",
                        targetText: "Buat generator slug dari input judul.",
                        hints: [
                            "Gunakan `.toLowerCase().replace(/\\s+/g, '-')`."
                        ],
                        initialCode: `function generateSlug(text) {
  return text.toLowerCase()
    .trim()
    .replace(/[^\\w\\s-]/g, '')
    .replace(/[\\s_-]+/g, '-')
    .replace(/^-+|-+$/g, '');
}

console.log(generateSlug('Tutorial Power BI Enterprise 2026'));`,
                        expectedKeywords: ["generateSlug", "toLowerCase", "replace", "trim"],
                        xp: 400
                    },
                    {
                        id: 6,
                        title: "Reset Form Instan & Notifikasi Toast",
                        avatarChar: "J",
                        avatarName: "SENIOR JS ENGINEER",
                        dialog: "Buat fungsi reset formulir yang mengembalikan seluruh input ke nilai awal dan menampilkan pesan konfirmasi keberhasilan secara singkat.",
                        targetText: "Lengkapi fungsi reset form dan feedback DOM.",
                        hints: [
                            "Gunakan `form.reset()` dan update preview element."
                        ],
                        initialCode: `function resetInteractiveForm() {
  document.getElementById('inputJudul').value = '';
  document.getElementById('previewJudul').textContent = 'Judul Default';
  console.log('Formulir berhasil direset ke kondisi awal.');
}

resetInteractiveForm();`,
                        expectedKeywords: ["resetInteractiveForm", "inputJudul", "previewJudul", "Judul Default"],
                        xp: 450
                    }
                ]
            }
        ]
    },

    php_dashboard: {
        id: "php_dashboard",
        name: "PHP & Fullstack Dashboard",
        mode: "application/x-httpd-php",
        editorTitle: "[ Fullstack Dashboard & API Studio ]*",
        helperButtons: [
            { label: "fetch()", insert: "fetch('?page=quest_api_dashboard')\n  .then(res => res.json())\n  .then(data => {\n    \n  });" },
            { label: "json_encode", insert: "echo json_encode(['success' => true, 'data' => $data]);" },
            { label: "Math.round", insert: "const persen = Math.round((selesai / total) * 100);" },
            { label: "courses.forEach", insert: "courses.forEach(course => {\n  \n});" },
            { label: "initUnifiedDashboard", insert: "initUnifiedDashboard();" }
        ],
        roles: [
            {
                id: "unified_dashboard",
                name: "1. Unified Enterprise Dashboard Architecture",
                targetRoleText: "★ Target Role: Fullstack Enterprise Web Developer",
                tables: [
                    {
                        name: "dashboard_core_architecture",
                        rowCount: 5,
                        desc: "Komponen utama yang menyusun 1 kesatuan sistem Dashboard Enterprise.",
                        columns: [
                            { name: "Shell & Layout", type: "Header, Sidebar, Main Area Grid" },
                            { name: "KPI Metrics", type: "Total Kursus, Lesson, Persentase Tuntas" },
                            { name: "Interactive Form", type: "Live Input dengan Realtime Card Preview" },
                            { name: "Live Search & Filter", type: "Penyaringan modul seketika tanpa reload" },
                            { name: "PHP Backend API", type: "Endpoint ?page=quest_api_dashboard (MySQL)" }
                        ]
                    }
                ],
                episodes: [
                    {
                        id: 1,
                        title: "Kerangka Semantik Shell Dashboard",
                        avatarChar: "F",
                        avatarName: "SOLUTIONS ARCHITECT",
                        dialog: "Mari kita mulai membangun Dashboard Enterprise sebagai satu kesatuan utuh! Langkah pertama adalah menyusun kerangka Shell dasar yang memiliki Header atas (<code>&lt;header class=\"dashboard-header\"&gt;</code>), Sidebar kiri (<code>&lt;aside class=\"sidebar\"&gt;</code>), dan Area Utama (<code>&lt;main class=\"main-content\"&gt;</code>).",
                        targetText: "Susun struktur HTML5 Shell Dashboard yang kokoh dan semantik.",
                        hints: [
                            "Gunakan tag <code>&lt;div class=\"app-shell\"&gt;</code> sebagai kontainer utama.",
                            "Sertakan elemen header, sidebar, dan main-content."
                        ],
                        initialCode: `<!-- Episode 1: Kerangka Semantik Dashboard Shell -->
<div class="app-shell" style="font-family: sans-serif; display: flex; flex-direction: column; gap: 12px;">
  <header class="dashboard-header" style="background: #0284c7; color: white; padding: 14px 20px; border-radius: 8px;">
    <h2 style="margin: 0; font-size: 18px;">⚡ LensaLaporan Enterprise Dashboard</h2>
  </header>
  
  <div style="display: grid; grid-template-columns: 200px 1fr; gap: 16px;">
    <aside class="sidebar" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 14px; border-radius: 8px;">
      <p style="font-size: 11px; font-weight: bold; color: #64748b; margin: 0 0 8px 0;">NAVIGASI</p>
      <a href="#" style="color: #0284c7; text-decoration: none; font-size: 13px; font-weight: bold;">01 Ruang Belajar</a>
    </aside>
    
    <main class="main-content" style="background: #ffffff; border: 1px solid #e2e8f0; padding: 18px; border-radius: 8px;">
      <h3 style="margin-top: 0;">Selamat Datang di Ruang Belajar</h3>
      <p style="font-size: 13px; color: #64748b;">Pondasi dashboard shell telah siap untuk menerima komponen dinamis.</p>
    </main>
  </div>
</div>`,
                        expectedKeywords: ["app-shell", "dashboard-header", "sidebar", "main-content"],
                        xp: 150
                    },
                    {
                        id: 2,
                        title: "Sistem Desain Token & Card Surface",
                        avatarChar: "F",
                        avatarName: "SOLUTIONS ARCHITECT",
                        dialog: "Bagus! Sekarang definisikan variabel CSS (Design Tokens) di <code>:root</code> untuk warna primary, border, dan background surface, lalu gunakan pada class <code>.dashboard-card</code> dengan border-radius dan box-shadow halus.",
                        targetText: "Terapkan variabel CSS Tokens dan styling card surface modern.",
                        hints: [
                            "Definisikan variabel dengan awalan dua strip seperti <code>--primary: #0284c7;</code>.",
                            "Gunakan <code>var(--primary)</code> pada styling komponen."
                        ],
                        initialCode: `<style>
  :root {
    --primary: #0284c7;
    --border: #e2e8f0;
    --bg-surface: #ffffff;
    --text-main: #0f172a;
  }
  .dashboard-card {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 18px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    font-family: sans-serif;
  }
</style>

<div class="dashboard-card">
  <span style="font-size: 11px; font-weight: bold; color: var(--primary);">DESIGN SYSTEM TOKENS</span>
  <h4 style="margin: 6px 0; color: var(--text-main);">Kartu Berstandar Enterprise</h4>
  <p style="font-size: 13px; color: #64748b; margin: 0;">Menggunakan palet warna terpusat yang konsisten dan elegan.</p>
</div>`,
                        expectedKeywords: [":root", "--primary", "--bg-surface", "dashboard-card", "border-radius"],
                        xp: 200
                    },
                    {
                        id: 3,
                        title: "Komponen Kartu Metrik KPI Dinamis",
                        avatarChar: "F",
                        avatarName: "SOLUTIONS ARCHITECT",
                        dialog: "Mari kita buat baris metrik KPI (<code>.kpi-grid</code>) yang menampilkan 4 angka kunci: Total Kursus, Lesson Selesai, Persentase Rata-rata, dan Status Kurikulum.",
                        targetText: "Susun 4 kartu KPI metrik berdampingan menggunakan CSS Flexbox atau Grid.",
                        hints: [
                            "Gunakan <code>display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;</code>.",
                            "Setiap kartu memiliki angka besar dan label deskripsi."
                        ],
                        initialCode: `<style>
  .kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    font-family: sans-serif;
  }
  .kpi-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 14px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  }
  .kpi-number { font-size: 24px; font-weight: bold; color: #0284c7; margin: 0; }
  .kpi-desc { font-size: 12px; color: #64748b; margin-top: 4px; display: block; }
</style>

<div class="kpi-grid">
  <div class="kpi-card">
    <p class="kpi-number" id="kpiTotalCourses">5</p>
    <span class="kpi-desc">Total Kursus</span>
  </div>
  <div class="kpi-card">
    <p class="kpi-number" id="kpiCompletedLessons" style="color: #10b981;">97</p>
    <span class="kpi-desc">Lesson Selesai</span>
  </div>
  <div class="kpi-card">
    <p class="kpi-number" id="kpiPercent">100%</p>
    <span class="kpi-desc">Rata-rata Progres</span>
  </div>
  <div class="kpi-card">
    <p class="kpi-number" style="color: #f59e0b;">5 Siap</p>
    <span class="kpi-desc">Kurikulum Siap</span>
  </div>
</div>`,
                        expectedKeywords: ["kpi-grid", "kpi-card", "kpi-number", "Total Kursus", "Lesson Selesai"],
                        xp: 250
                    },
                    {
                        id: 4,
                        title: "Engine Progress Bar & Kalkulasi Realtime",
                        avatarChar: "F",
                        avatarName: "SOLUTIONS ARCHITECT",
                        dialog: "Sekarang buat fungsi JavaScript <code>updateProgressVisual(completed, total)</code> yang menghitung persentase secara akurat dan menggerakkan lebar garis progress bar secara dinamis!",
                        targetText: "Implementasikan fungsi kalkulasi persentase dan update properti style.width.",
                        hints: [
                            "Rumus: <code>const percent = Math.round((completed / total) * 100);</code>",
                            "Terapkan ke: <code>progressBar.style.width = percent + '%';</code>"
                        ],
                        initialCode: `function updateProgressVisual(completed, total) {
  if (total === 0) return 0;
  const percent = Math.round((completed / total) * 100);
  
  const progressBar = document.getElementById('progressBar');
  const percentText = document.getElementById('percentText');
  
  if (progressBar) progressBar.style.width = percent + '%';
  if (percentText) percentText.textContent = percent + '% Selesai';
  
  return percent;
}

// Simulasi panggilan fungsi: 97 dari 97 lesson selesai
const hasil = updateProgressVisual(97, 97);
console.log('Kalkulasi Berhasil:', hasil + '%');`,
                        expectedKeywords: ["function updateProgressVisual", "Math.round", "style.width", "100", "percentText"],
                        xp: 300
                    },
                    {
                        id: 5,
                        title: "Formulir Live Terpadu di Dalam Dashboard",
                        avatarChar: "F",
                        avatarName: "SOLUTIONS ARCHITECT",
                        dialog: "Dashboard modern memungkinkan admin menambahkan materi kursus baru langsung dari antarmuka. Buat form input dengan live preview kartu seketika saat diketik!",
                        targetText: "Hubungkan input form dengan elemen live preview kartu.",
                        hints: [
                            "Gunakan `inputJudul.addEventListener('input', (e) => { ... })`.",
                            "Perbarui elemen `previewCardTitle.textContent`."
                        ],
                        initialCode: `function setupLiveCourseForm() {
  const inputTitle = document.getElementById('inputTitle');
  const previewTitle = document.getElementById('previewTitle');
  
  if (inputTitle && previewTitle) {
    inputTitle.addEventListener('input', (e) => {
      previewTitle.textContent = e.target.value || 'Judul Kursus Baru';
    });
  }
}

setupLiveCourseForm();
console.log('Live Course Form aktif!');`,
                        expectedKeywords: ["setupLiveCourseForm", "addEventListener", "'input'", "previewTitle", "textContent"],
                        xp: 350
                    },
                    {
                        id: 6,
                        title: "Koneksi Backend PHP Asynchronous (AJAX Fetch)",
                        avatarChar: "F",
                        avatarName: "SOLUTIONS ARCHITECT",
                        dialog: "Sekarang mari hubungkan dashboard dengan basis data nyata! Gunakan fungsi asinkron <code>fetchDashboardData()</code> untuk menarik JSON dari PHP di <code>?page=quest_api_dashboard</code>.",
                        targetText: "Tulis async function `fetchDashboardData()` yang mengambil data dari endpoint PHP.",
                        hints: [
                            "Gunakan `const response = await fetch('?page=quest_api_dashboard');`",
                            "Parse dengan `await response.json();`"
                        ],
                        initialCode: `async function fetchDashboardData() {
  try {
    const response = await fetch('?page=quest_api_dashboard');
    const result = await response.json();
    
    if (result.success) {
      console.log('Data live diterima dari PHP:', result.stats);
      return result;
    }
  } catch (error) {
    console.error('Gagal mengambil data:', error);
  }
}

fetchDashboardData();`,
                        expectedKeywords: ["fetchDashboardData", "fetch('?page=quest_api_dashboard')", "response.json()", "result.success"],
                        xp: 400
                    },
                    {
                        id: 7,
                        title: "Generator Data Table Dinamis dari JSON",
                        avatarChar: "F",
                        avatarName: "SOLUTIONS ARCHITECT",
                        dialog: "Setelah data kursus diterima dari PHP, lakukan perulangan <code>courses.forEach()</code> untuk merender baris tabel HTML secara otomatis!",
                        targetText: "Buat fungsi `renderCourseTable(courses)` yang menghasilkan elemen baris tabel.",
                        hints: [
                            "Looping array dengan `courses.forEach(course => { ... })`.",
                            "Susun string template HTML `<tr><td>...</td></tr>`."
                        ],
                        initialCode: `function renderCourseTable(courses) {
  let tableHtml = '';
  courses.forEach(course => {
    tableHtml += \`
      <tr>
        <td><strong>\${course.title}</strong></td>
        <td>\${course.route}</td>
        <td><span style="color:#0284c7; font-weight:bold;">\${course.progress}%</span></td>
        <td><span style="color:#16a34a; font-weight:bold;">✓ \${course.status}</span></td>
      </tr>
    \`;
  });
  return tableHtml;
}

// Simulasi panggil render
const coursesMock = [{ title: 'Tutorial Power BI', route: 'ETL -> DAX', progress: 100, status: 'Selesai' }];
console.log('Tabel HTML terbentuk:', renderCourseTable(coursesMock));`,
                        expectedKeywords: ["renderCourseTable", "courses.forEach", "course.title", "course.progress", "<tr>", "<td>"],
                        xp: 450
                    },
                    {
                        id: 8,
                        title: "Mesin Pencarian Cepat Realtime (Live Search)",
                        avatarChar: "F",
                        avatarName: "SOLUTIONS ARCHITECT",
                        dialog: "Pengguna ingin menemukan modul kursus dengan cepat tanpa menunggu reload halaman. Buat event listener <code>input</code> pada input pencarian yang langsung menyaring baris tabel!",
                        targetText: "Implementasikan fungsi filter pencarian pada tabel kursus.",
                        hints: [
                            "Gunakan `searchInput.addEventListener('input', (e) => { ... })`.",
                            "Periksa dengan `.toLowerCase().includes(query)`."
                        ],
                        initialCode: `function setupLiveSearch() {
  const searchInput = document.getElementById('searchInput');
  if (!searchInput) return;

  searchInput.addEventListener('input', (e) => {
    const query = e.target.value.toLowerCase().trim();
    const rows = document.querySelectorAll('.course-table-row');
    
    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(query) ? '' : 'none';
    });
  });
}

setupLiveSearch();
console.log('Live Search aktif!');`,
                        expectedKeywords: ["setupLiveSearch", "searchInput.addEventListener", "'input'", "toLowerCase()", "includes", "style.display"],
                        xp: 500
                    },
                    {
                        id: 9,
                        title: "Filter Tabs Status Interaktif",
                        avatarChar: "F",
                        avatarName: "SOLUTIONS ARCHITECT",
                        dialog: "Tambahkan filter pill tabs: 'Semua', 'Sedang Berjalan', dan 'Selesai'. Saat tombol diklik, kelas <code>.active</code> berpindah dan baris tabel disaring seketika!",
                        targetText: "Buat sistem filter tabs berbasis status kursus.",
                        hints: [
                            "Gunakan `filterButtons.forEach(btn => btn.addEventListener('click', ...))`.",
                            "Filter baris sesuai `data-status`."
                        ],
                        initialCode: `function setupStatusFilterTabs() {
  const filterButtons = document.querySelectorAll('.filter-pill');
  
  filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      filterButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      
      const filter = btn.getAttribute('data-status-filter');
      console.log('Status filter dipilih:', filter);
    });
  });
}

setupStatusFilterTabs();`,
                        expectedKeywords: ["setupStatusFilterTabs", "filterButtons.forEach", "classList.add('active')", "data-status-filter"],
                        xp: 550
                    },
                    {
                        id: 10,
                        title: "Master Unified Dashboard (1 Kesatuan Produksi)",
                        avatarChar: "F",
                        avatarName: "SOLUTIONS ARCHITECT",
                        dialog: "Selamat! Kamu telah menguasai seluruh pilar web interaktif: HTML Shell, CSS Tokens, KPI Metrics, Progress Engine, Live Form, Backend PHP AJAX, Data Table, Search, dan Filter. Sekarang jalankan fungsi master <code>initUnifiedDashboard()</code> yang menyatukan seluruh komponen menjadi SATU APLIKASI DASHBOARD ENTERPRISE UTUH!",
                        targetText: "Jalankan inisialisasi Master Unified Dashboard yang menghubungkan seluruh sistem.",
                        hints: [
                            "Panggil fungsi `initUnifiedDashboard()` untuk merakit seluruh komponen."
                        ],
                        initialCode: `// EPISODE 10: SATU KESATUAN MASTER DASHBOARD ENTERPRISE
async function initUnifiedDashboard() {
  console.log('🚀 Menginisialisasi Master Unified Dashboard...');
  
  // 1. Tarik Data Live dari Backend PHP (MySQL)
  const response = await fetch('?page=quest_api_dashboard');
  const data = await response.json();
  
  if (data.success) {
    // 2. Render KPI Metrics & Progress Bar Global
    renderKpiMetrics(data.stats);
    
    // 3. Render Data Table Kursus
    renderCourseTable(data.courses);
    
    // 4. Aktifkan Live Search & Filter Pills
    setupLiveSearch();
    setupStatusFilterTabs();
    
    console.log('✓ Master Dashboard Berhasil Terhubung dan Berjalan 100%!');
  }
}

initUnifiedDashboard();`,
                        expectedKeywords: ["initUnifiedDashboard", "fetch('?page=quest_api_dashboard')", "renderKpiMetrics", "renderCourseTable", "setupLiveSearch", "setupStatusFilterTabs"],
                        xp: 1000
                    }
                ]
            }
        ]
    }
};

window.questTracks = questTracks;


