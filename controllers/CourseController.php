<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Course;
use App\Models\User;

class CourseController extends BaseController
{
    public function catalog(): void
    {
        $pageTitle = 'Katalog Program';
        $courses = Course::getAllCourses();

        $this->render('catalog', [
            'pageTitle' => $pageTitle,
            'courses' => $courses
        ]);
    }

    public function detail(): void
    {
        $pageTitle = 'Detail Program';
        $slug = $_GET['slug'] ?? '';
        $course = Course::getCourseBySlug($slug);
        
        if (!$course) {
            http_response_code(404);
            echo "Course not found.";
            exit;
        }

        $modules = Course::getModulesWithLessons((int)$course['id']);

        $this->render('course', [
            'pageTitle' => $pageTitle,
            'course' => $course,
            'modules' => $modules
        ]);
    }

    public function lesson(): void
    {
        $slug = $_GET['slug'] ?? '';
        $course = Course::getCourseBySlug($slug);
        
        if (!$course) {
            // Default to power-bi-tutorial if no slug provided
            $course = Course::getCourseBySlug('power-bi-tutorial');
        }

        if (!$course) {
            http_response_code(404);
            echo "Course not found.";
            exit;
        }

        $courseId = (int)$course['id'];
        $modules = Course::getModulesWithLessons($courseId);
        $allSteps = Course::getAllLessonStepsByCourse($courseId);

        // Determine active step
        $requestedStepId = isset($_GET['step_id']) ? (int)$_GET['step_id'] : 0;
        $activeStep = null;

        if ($requestedStepId > 0) {
            foreach ($allSteps as $step) {
                if ((int)$step['id'] === $requestedStepId) {
                    $activeStep = Course::getLessonStepById($requestedStepId);
                    break;
                }
            }
        }

        // If not found or not specified, pick first uncompleted step or very first step
        if (!$activeStep && !empty($allSteps)) {
            foreach ($allSteps as $step) {
                if (empty($step['is_complete'])) {
                    $activeStep = Course::getLessonStepById((int)$step['id']);
                    break;
                }
            }
            if (!$activeStep) {
                $activeStep = Course::getLessonStepById((int)$allSteps[0]['id']);
            }
        }

        $currentStepId = $activeStep ? (int)$activeStep['id'] : 0;
        $prevStep = $activeStep ? Course::getPreviousLessonStep($currentStepId, $courseId) : null;
        $nextStep = $activeStep ? Course::getNextLessonStep($currentStepId, $courseId) : null;

        $currentUser = User::getCurrentUser();
        $isLocked = false;
        if ($activeStep && !Course::canAccessLesson($currentUser, $activeStep)) {
            $isLocked = true;
        }

        $pageTitle = $activeStep ? $activeStep['title'] . ' · ' . $course['title'] : 'Lesson Player';

        $this->render('lesson', [
            'pageTitle' => $pageTitle,
            'course' => $course,
            'modules' => $modules,
            'allSteps' => $allSteps,
            'activeStep' => $activeStep,
            'prevStep' => $prevStep,
            'nextStep' => $nextStep,
            'currentUser' => $currentUser,
            'isLocked' => $isLocked,
        ]);
    }

    public function toggleComplete(): void
    {
        $stepId = isset($_POST['step_id']) ? (int)$_POST['step_id'] : (isset($_GET['step_id']) ? (int)$_GET['step_id'] : 0);
        $isComplete = isset($_POST['is_complete']) ? (bool)$_POST['is_complete'] : true;
        $slug = $_GET['slug'] ?? 'power-bi-tutorial';

        if ($stepId > 0) {
            Course::toggleStepCompletion($stepId, $isComplete);
        }

        // If AJAX request
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'step_id' => $stepId]);
            exit;
        }

        // If next step is requested to jump to
        $nextStepId = isset($_GET['next_step_id']) ? (int)$_GET['next_step_id'] : 0;
        if ($nextStepId > 0) {
            header('Location: ' . page_url('lesson', ['slug' => $slug, 'step_id' => $nextStepId]));
            exit;
        }

        header('Location: ' . page_url('lesson', ['slug' => $slug, 'step_id' => $stepId]));
        exit;
    }

    public function downloadSyllabus(): void
    {
        $slug = $_GET['slug'] ?? 'power-bi-tutorial';
        $currentUser = User::getCurrentUser();

        // If user is guest, redirect to login
        if (!$currentUser['is_logged_in']) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['login_error'] = 'Silakan masuk atau daftar akun terlebih dahulu untuk mengunduh Silabus PowerPoint.';
            header('Location: ' . page_url('login', ['redirect' => 'course', 'slug' => $slug]));
            exit;
        }

        // Hanya member PRO atau Admin/Owner yang boleh mengunduh file PPT asli
        $isPro = ($currentUser['tier'] ?? 'free') === 'pro' || ($currentUser['raw_role'] ?? '') === 'admin';
        if (!$isPro) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['flash_info'] = 'Download file PPT asli hanya tersedia untuk member PRO / Kelas Private.';
            header('Location: ' . page_url('landing') . '#paket-section');
            exit;
        }

        // Ambil file PPT asli saja
        $baseDir = dirname(__DIR__);
        $candidates = [
            'storage/ppt/Silabus_Data_Analytics_PowerBI_CleanWhite.pptx',
            'storage/ppt/Materi Power Bi [Silabus Mifta].pptx',
            'storage/ppt/Silabus_Tutorial_Power_BI.pptx',
            'Silabus_Data_Analytics_PowerBI_CleanWhite.pptx',
            'Materi Power Bi [Silabus Mifta].pptx',
            'Silabus_Tutorial_Power_BI.pptx',
            'assets/downloads/Silabus_Tutorial_Power_BI.pptx'
        ];
        
        $filePath = null;
        foreach ($candidates as $cand) {
            $check = $baseDir . '/' . $cand;
            if (file_exists($check)) {
                $filePath = $check;
                break;
            }
        }

        if (!$filePath || !file_exists($filePath)) {
            http_response_code(404);
            echo "File silabus presentasi tidak ditemukan.";
            exit;
        }

        // Clean any output buffer to ensure clean binary download
        if (ob_get_level()) {
            ob_end_clean();
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/vnd.openxmlformats-officedocument.presentationml.presentation');
        header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');
        header('Content-Length: ' . (string)filesize($filePath));
        
        readfile($filePath);
        exit;
    }

    public function downloadSample(): void
    {
        $currentUser = User::getCurrentUser();
        if (empty($currentUser['is_logged_in'])) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['register_error'] = 'Daftar email gratis terlebih dahulu untuk mengunduh Dataset & SQL Trial sesuai jabatan Anda.';
            header('Location: ' . page_url('register'));
            exit;
        }

        $biz = $_GET['biz'] ?? 'agro';
        $role = $_GET['role'] ?? 'staff';
        $type = $_GET['type'] ?? 'csv';

        $allowedBiz = ['agro', 'retail', 'hrga', 'finance'];
        $allowedRole = ['staff', 'spv', 'mgr'];
        if (!in_array($biz, $allowedBiz, true)) $biz = 'agro';
        if (!in_array($role, $allowedRole, true)) $role = 'staff';
        if (!in_array($type, ['csv', 'sql'], true)) $type = 'csv';

        $datasets = [
            'agro' => [
                'table' => 'produksi_harian',
                'cols'  => ['tanggal', 'shift', 'unit_mesin', 'tonase_masuk', 'hasil_produksi', 'jam_downtime', 'status_target'],
                'rows'  => [
                    ['2026-12-01', 'Shift 1', 'Gilingan-A', '1250', '118.5', '0.5', 'Tercapai'],
                    ['2026-12-01', 'Shift 2', 'Gilingan-A', '1180', '104.2', '2.0', 'Perlu Evaluasi'],
                    ['2026-12-02', 'Shift 1', 'Gilingan-B', '1300', '126.1', '0.0', 'Tercapai'],
                    ['2026-12-02', 'Shift 2', 'Gilingan-B', '980',  '85.0',  '3.5', 'Di Bawah Target'],
                    ['2026-12-03', 'Shift 1', 'Gilingan-A', '1275', '121.0', '0.5', 'Tercapai'],
                ],
            ],
            'retail' => [
                'table' => 'transaksi_penjualan',
                'cols'  => ['no_faktur', 'tanggal', 'cabang', 'kategori_sku', 'qty_terjual', 'omzet', 'hpp', 'stok_akhir'],
                'rows'  => [
                    ['INV-1001', '2026-12-01', 'Jakarta',  'Elektronik', '4',  '12000000', '8800000', '18'],
                    ['INV-1002', '2026-12-01', 'Bandung',  'Kebutuhan',  '25', '2500000',  '1750000', '120'],
                    ['INV-1003', '2026-12-02', 'Surabaya', 'Elektronik', '2',  '6400000',  '4900000', '6'],
                    ['INV-1004', '2026-12-02', 'Jakarta',  'Kebutuhan',  '40', '4000000',  '2800000', '85'],
                    ['INV-1005', '2026-12-03', 'Bandung',  'Elektronik', '5',  '15500000', '11400000', '9'],
                ],
            ],
            'hrga' => [
                'table' => 'layanan_hrga',
                'cols'  => ['nik', 'departemen', 'jenis_layanan', 'tanggal_pengajuan', 'sla_jam', 'biaya_operasional', 'status'],
                'rows'  => [
                    ['2026001', 'Produksi', 'Permintaan ATK', '2026-12-01', '4',  '450000', 'Selesai'],
                    ['2026002', 'Keuangan', 'Ruang Meeting',  '2026-12-01', '1',  '0',      'Selesai'],
                    ['2026003', 'Logistik', 'Mobil Dinas',    '2026-12-02', '8',  '650000', 'Proses'],
                    ['2026004', 'IT',       'E-DOC Kirim',    '2026-12-02', '2',  '120000', 'Selesai'],
                    ['2026005', 'Produksi', 'Mobil Dinas',    '2026-12-03', '14', '900000', 'Terlambat SLA'],
                ],
            ],
            'finance' => [
                'table' => 'realisasi_budget',
                'cols'  => ['kode_akun', 'cost_center', 'periode', 'anggaran', 'realisasi', 'selisih_pct', 'status_jatuh_tempo'],
                'rows'  => [
                    ['5101', 'Produksi', '2026-12', '500000000', '472000000', '-5.6',  'Lancar'],
                    ['5201', 'HRGA',     '2026-12', '120000000', '131000000', '9.2',   'Over Budget'],
                    ['5301', 'Marketing','2026-12', '200000000', '185000000', '-7.5',  'Lancar'],
                    ['5401', 'IT',       '2026-12', '95000000',  '94500000',  '-0.5',  'Lancar'],
                    ['5501', 'Logistik', '2026-12', '180000000', '201000000', '11.7',  'Perlu Review'],
                ],
            ],
        ];

        $ds = $datasets[$biz];
        $roleLabelMap = [
            'staff' => 'Staff / Admin Pelaksana',
            'spv'   => 'Supervisor / Data Analyst',
            'mgr'   => 'Manager / Pengambil Keputusan',
        ];
        $roleLabel = $roleLabelMap[$role];
        $filename = "LensaLaporan_Trial_{$biz}_{$role}.{$type}";

        if (ob_get_level()) {
            ob_end_clean();
        }

        if ($type === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            $out = fopen('php://output', 'w');
            fputcsv($out, $ds['cols']);
            foreach ($ds['rows'] as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
            exit;
        }

        // Build role-specific SQL trial script
        $tbl = $ds['table'];
        $colsDef = implode(",\n  ", array_map(static fn(string $c): string => "`{$c}` VARCHAR(100)", $ds['cols']));
        $sqlLines = [
            "-- =============================================================",
            "-- LensaLaporan · File Latihan SQL Trial (Sesuai Role)",
            "-- Bidang Bisnis : " . strtoupper($biz),
            "-- Jabatan/Role  : {$roleLabel}",
            "-- Catatan       : Versi penuh & studi kasus perusahaan dibahas di Kelas Private.",
            "-- =============================================================",
            "",
            "CREATE TABLE IF NOT EXISTS `{$tbl}` (",
            "  id INT AUTO_INCREMENT PRIMARY KEY,",
            "  {$colsDef}",
            ");",
            "",
        ];
        $colList = implode(', ', array_map(static fn(string $c): string => "`{$c}`", $ds['cols']));
        foreach ($ds['rows'] as $row) {
            $vals = implode(', ', array_map(static fn(string $v): string => "'" . addslashes($v) . "'", $row));
            $sqlLines[] = "INSERT INTO `{$tbl}` ({$colList}) VALUES ({$vals});";
        }
        $sqlLines[] = "";
        if ($role === 'staff') {
            $sqlLines[] = "-- [Latihan Trial Staff] 1. Cek seluruh input data harian";
            $sqlLines[] = "SELECT * FROM `{$tbl}` LIMIT 20;";
            $sqlLines[] = "";
            $sqlLines[] = "-- [Latihan Trial Staff] 2. Filter baris yang masih perlu tindak lanjut";
            $lastCol = $ds['cols'][count($ds['cols']) - 1];
            $sqlLines[] = "SELECT * FROM `{$tbl}` WHERE `{$lastCol}` <> 'Tercapai' AND `{$lastCol}` <> 'Selesai' AND `{$lastCol}` <> 'Lancar';";
        } elseif ($role === 'spv') {
            $groupCol = $ds['cols'][2];
            $sqlLines[] = "-- [Latihan Trial Supervisor/Analyst] 1. Hitung jumlah catatan per kelompok";
            $sqlLines[] = "SELECT `{$groupCol}`, COUNT(*) AS total_transaksi FROM `{$tbl}` GROUP BY `{$groupCol}` ORDER BY total_transaksi DESC;";
            $sqlLines[] = "";
            $sqlLines[] = "-- [Latihan Trial Supervisor/Analyst] 2. Lanjutan (Private): JOIN antar tabel, KPI deviasi & otomasi";
        } else {
            $lastCol = $ds['cols'][count($ds['cols']) - 1];
            $sqlLines[] = "-- [Latihan Trial Manager] 1. Ringkasan status eksekutif 1 layar";
            $sqlLines[] = "SELECT `{$lastCol}` AS status_kinerja, COUNT(*) AS jumlah FROM `{$tbl}` GROUP BY `{$lastCol}`;";
            $sqlLines[] = "";
            $sqlLines[] = "-- [Latihan Trial Manager] 2. Lanjutan (Private): Desain dashboard KPI eksekutif 30 detik baca";
        }

        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo implode("\n", $sqlLines) . "\n";
        exit;
    }

    public function completeAll(): void
    {
        $all = isset($_GET['all']) && $_GET['all'] === '1';
        $slug = $_GET['slug'] ?? 'power-bi-tutorial';
        
        if ($all) {
            Course::markAllCoursesCompleted();
        } else {
            $course = Course::getCourseBySlug($slug);
            if ($course) {
                Course::markAllCompleted((int)$course['id']);
            }
        }
        
        $redirectTo = $_GET['redirect'] ?? 'course';
        if ($redirectTo === 'lesson') {
            header('Location: ' . page_url('lesson', ['slug' => $slug]));
        } elseif ($redirectTo === 'dashboard') {
            header('Location: ' . page_url('dashboard'));
        } else {
            header('Location: ' . page_url('course', ['slug' => $slug]));
        }
        exit;
    }

    public function resetProgress(): void
    {
        $all = isset($_GET['all']) && $_GET['all'] === '1';
        $slug = $_GET['slug'] ?? 'power-bi-tutorial';
        
        if ($all) {
            Course::resetAllCourses();
        } else {
            $course = Course::getCourseBySlug($slug);
            if ($course) {
                Course::resetProgress((int)$course['id']);
            }
        }

        $redirectTo = $_GET['redirect'] ?? 'course';
        if ($redirectTo === 'dashboard') {
            header('Location: ' . page_url('dashboard'));
        } elseif ($redirectTo === 'lesson') {
            header('Location: ' . page_url('lesson', ['slug' => $slug]));
        } else {
            header('Location: ' . page_url('course', ['slug' => $slug]));
        }
        exit;
    }
}
