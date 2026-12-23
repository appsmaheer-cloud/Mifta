<link rel="stylesheet" href="assets/css/lab.css">

<section class="page-heading">
    <div>
        <p class="eyebrow">STUDIO PEMBELAJARAN INTERAKTIF</p>
        <h2>Lab Web Interaktif: HTML, CSS, JS & PHP</h2>
        <p>Eksplorasi bagaimana halaman, dashboard, dan formulir interaktif live bekerja secara harmonis dari data hingga visual.</p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a class="button button-secondary" href="<?= page_url('dashboard') ?>">Ke Dashboard</a>
        <a class="button button-primary" href="<?= page_url('quest') ?>">⚡ Buka SQL Quest Arena</a>
    </div>
</section>

<!-- Tab Navigasi Lab -->
<div class="lab-tabs">
    <button class="lab-tab-btn active" data-tab="tab-form-live">1. Form Interaktif & Live Card</button>
    <button class="lab-tab-btn" data-tab="tab-dashboard-sim">2. Simulator Dashboard & KPI</button>
    <button class="lab-tab-btn" data-tab="tab-architecture">3. Arsitektur & Code Inspector</button>
</div>

<!-- ==========================================
     PANEL 1: FORM INTERAKTIF LIVE
     ========================================== -->
<div class="lab-tab-panel" id="tab-form-live" style="display: block;">
    <div class="split-layout">
        <!-- Sisi Kiri: Form Input -->
        <div class="panel">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <div>
                    <span class="eyebrow" style="font-size: 10.5px;">INPUT DATA FORMULIR</span>
                    <h3 style="margin: 4px 0 0 0; font-size: 1.15rem;">Editor Kursus / Modul</h3>
                </div>
                <span class="live-indicator">Realtime Sync</span>
            </div>
            
            <p style="font-size: 12.5px; color: var(--text-muted); margin-bottom: 20px;">
                Ketik atau geser input di bawah ini. JavaScript mendengarkan event <code>input</code> dan seketika membentuk kartu visual di sebelah kanan tanpa perlu reload halaman!
            </p>

            <form onsubmit="event.preventDefault();" style="display: flex; flex-direction: column; gap: 14px;">
                <div>
                    <label style="display:block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">Kategori / Eyebrow</label>
                    <input type="text" data-live-source="eyebrow" value="Power BI · Advanced Analytics" class="input-field" style="width: 100%; padding: 8px 12px; border: 1px solid var(--border-medium); border-radius: 6px;" placeholder="Contoh: Excel · Beginner">
                </div>

                <div>
                    <label style="display:block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">Judul Kursus</label>
                    <input type="text" data-live-source="title" value="Automasi Dashboard Enterprise dengan DAX & Power Query" class="input-field" style="width: 100%; padding: 8px 12px; border: 1px solid var(--border-medium); border-radius: 6px;" placeholder="Ketik judul kursus di sini...">
                </div>

                <div style="display: flex; gap: 12px;">
                    <div style="flex: 1;">
                        <label style="display:block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">Slug URL (Otomatis)</label>
                        <input type="text" data-live-source="slug" value="automasi-dashboard-enterprise" class="input-field" style="width: 100%; padding: 8px 12px; border: 1px solid var(--border-medium); border-radius: 6px;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display:block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">Alur Belajar (Route)</label>
                        <input type="text" data-live-source="route" value="ETL ➔ Data Model ➔ DAX ➔ Storytelling" class="input-field" style="width: 100%; padding: 8px 12px; border: 1px solid var(--border-medium); border-radius: 6px;">
                    </div>
                </div>

                <div>
                    <label style="display:block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">Ringkasan Modul</label>
                    <textarea data-live-source="summary" style="width: 100%; height: 75px; padding: 8px 12px; border: 1px solid var(--border-medium); border-radius: 6px; font-family: inherit; font-size: 13px;" placeholder="Jelaskan ringkasan materi...">Membangun arsitektur pelaporan analitik berskala korporat dengan teknik pemodelan Star Schema, optimasi DAX engine, dan visual interaktif.</textarea>
                </div>

                <div style="display: flex; gap: 12px;">
                    <div style="flex: 1;">
                        <label style="display:block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">Total Lesson</label>
                        <input type="number" data-live-source="lessons" value="24" style="width: 100%; padding: 8px 12px; border: 1px solid var(--border-medium); border-radius: 6px;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display:block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">Durasi</label>
                        <input type="text" data-live-source="duration" value="6.5 Jam" style="width: 100%; padding: 8px 12px; border: 1px solid var(--border-medium); border-radius: 6px;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display:block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">Status</label>
                        <select data-live-source="status" style="width: 100%; padding: 8px 12px; border: 1px solid var(--border-medium); border-radius: 6px;">
                            <option value="Berjalan" selected>Berjalan</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Belum mulai">Belum mulai</option>
                        </select>
                    </div>
                </div>

                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 12px; font-weight: 700; margin-bottom: 4px;">
                        <span>Simulasi Progres Penyelesaian</span>
                        <span data-live-target="progress-text">65% Selesai</span>
                    </div>
                    <input type="range" data-live-source="progress" min="0" max="100" value="65" style="width: 100%; cursor: pointer;">
                </div>
            </form>
        </div>

        <!-- Sisi Kanan: Live Visual Preview Card -->
        <div class="sticky-preview">
            <div class="preview-badge-header">
                <span class="eyebrow" style="font-size: 11px;">HASIL VISUAL (PREVIEW INSTAN)</span>
                <span style="font-size: 11px; color: var(--text-muted);">Diperbarui seketika oleh JavaScript DOM</span>
            </div>

            <div class="card-preview">
                <span class="card-eyebrow" data-live-target="eyebrow">Power BI · Advanced Analytics</span>
                <h3 class="card-title" data-live-target="title">Automasi Dashboard Enterprise dengan DAX & Power Query</h3>
                <div class="card-route">
                    <span>🧭</span>
                    <span data-live-target="route">ETL ➔ Data Model ➔ DAX ➔ Storytelling</span>
                </div>
                <p class="card-summary" data-live-target="summary">
                    Membangun arsitektur pelaporan analitik berskala korporat dengan teknik pemodelan Star Schema, optimasi DAX engine, dan visual interaktif.
                </p>

                <!-- Visual Progress Bar -->
                <div style="margin-bottom: 14px;">
                    <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 6px;">
                        <strong style="color: var(--text-primary);">Progres Pembelajaran</strong>
                        <span style="color: #0284c7; font-weight: 700;" data-live-target="status-badge">Berjalan</span>
                    </div>
                    <div class="progress-track" style="height: 8px; background: var(--bg-surface-muted, #e2e8f0); border-radius: 99px; overflow: hidden;">
                        <span data-live-target="progress-bar" style="display: block; height: 100%; width: 65%; background: linear-gradient(90deg, #0284c7, #38bdf8); transition: width 0.15s ease;"></span>
                    </div>
                </div>

                <div class="card-meta">
                    <div>
                        <span>📚 <strong data-live-target="lessons">24 Lesson</strong></span>
                        <span style="margin: 0 8px;">·</span>
                        <span>⏱️ <strong data-live-target="duration">6.5 Jam</strong></span>
                    </div>
                    <span style="font-size: 11px; font-family: monospace; color: var(--text-muted); background: var(--bg-surface-muted); padding: 2px 6px; border-radius: 4px;" data-live-target="slug">automasi-dashboard-enterprise</span>
                </div>

                <div style="margin-top: 18px; display: flex; gap: 8px;">
                    <button class="button button-primary" style="flex: 1; font-size: 12.5px; padding: 8px 12px;">▶ Mulai Pelajari</button>
                    <button class="button button-secondary" style="font-size: 12.5px; padding: 8px 12px;">📥 Silabus PPT</button>
                </div>
            </div>

            <div style="margin-top: 14px; padding: 12px 16px; background: rgba(2, 132, 199, 0.05); border: 1px dashed var(--border-medium); border-radius: 8px; font-size: 12px; color: var(--text-secondary);">
                💡 <strong>Kunci Arsitektur:</strong> Formulir di kiri tidak melakukan reload halaman. JavaScript menangkap event <code>input</code>, membaca nilainya, dan langsung memperbarui teks serta style CSS atribut <code>width</code> pada progress bar secara instan.
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     PANEL 2: SIMULATOR DASHBOARD & KPI
     ========================================== -->
<div class="lab-tab-panel" id="tab-dashboard-sim" style="display: none;">
    <div class="panel">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">SIMULASI REAKTIF</p>
                <h3>Dashboard KPI & Progress Engine</h3>
                <p>Ubah variabel di bawah untuk melihat kalkulasi persentase dan visual metrik bereaksi secara live.</p>
            </div>
            <span class="live-indicator">Live Calculation</span>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
            <div style="background: var(--bg-surface-muted); padding: 16px; border-radius: 8px;">
                <label style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; margin-bottom: 8px;">
                    <span>Total Lesson Tersedia:</span>
                    <strong id="simTotalText" style="color: var(--primary);">27</strong>
                </label>
                <input type="range" id="simTotalLessons" min="5" max="50" value="27" style="width: 100%;">
            </div>

            <div style="background: var(--bg-surface-muted); padding: 16px; border-radius: 8px;">
                <label style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; margin-bottom: 8px;">
                    <span>Lesson Selesai Dipelajari:</span>
                    <strong id="simCompletedText" style="color: #10b981;">18</strong>
                </label>
                <input type="range" id="simCompletedLessons" min="0" max="50" value="18" style="width: 100%;">
            </div>
        </div>

        <!-- Live KPI Strip -->
        <div class="metric-strip" style="margin-bottom: 24px;">
            <div>
                <strong id="simPercentText" style="color: var(--primary);">67%</strong>
                <span>Persentase Tuntas</span>
            </div>
            <div>
                <strong id="simStatusBadge" style="display: inline-block; padding: 2px 8px; border-radius: 6px; font-size: 14px; background: #e0f2fe; color: #0369a1;">⚡ Sedang Berjalan</strong>
                <span>Status Kelulusan</span>
            </div>
            <div>
                <strong style="color: #f59e0b;">+1,350 XP</strong>
                <span>XP Terkumpul</span>
            </div>
            <div>
                <strong style="color: #10b981;">Aktif</strong>
                <span>Database Synced</span>
            </div>
        </div>

        <!-- Live Dynamic Progress Bar -->
        <div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); padding: 18px; border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px;">
                <strong>Visualisasi Progres Global LMS</strong>
                <small style="color: var(--text-muted);">Rumus: (completed / total) * 100</small>
            </div>
            <div class="progress-track" style="height: 12px; background: var(--bg-surface-muted); border-radius: 99px; overflow: hidden;">
                <span id="simProgressBar" style="display: block; height: 100%; width: 67%; background: linear-gradient(90deg, #0284c7, #10b981); transition: width 0.2s ease;"></span>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     PANEL 3: ARSITEKTUR & CODE INSPECTOR
     ========================================== -->
<div class="lab-tab-panel" id="tab-architecture" style="display: none;">
    <div class="panel">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">TEKNOLOGI STACK LENGKAP</p>
                <h3>Bagaimana 4 Teknologi Ini Bekerja Bersama</h3>
                <p>Klik tab bahasa di bawah untuk melihat contoh implementasi nyata dari setiap lapisan kode.</p>
            </div>
        </div>

        <div class="code-inspector-container">
            <div class="code-inspector-header">
                <button class="code-tab-btn active" data-lang="html">1. HTML (Kerangka)</button>
                <button class="code-tab-btn" data-lang="css">2. CSS (Styling & Layout)</button>
                <button class="code-tab-btn" data-lang="js">3. JavaScript (Live Interaksi)</button>
                <button class="code-tab-btn" data-lang="php">4. PHP (Server & DB)</button>
            </div>

            <!-- HTML Code -->
            <pre class="code-content-block active" data-lang="html"><code>&lt;!-- 1. STRUKTUR HTML --&gt;
&lt;div class="split-layout"&gt;
  &lt;!-- Form Input --&gt;
  &lt;form id="courseForm"&gt;
    &lt;label&gt;Judul Kursus:&lt;/label&gt;
    &lt;input type="text" id="inputTitle" placeholder="Ketik judul..."&gt;

    &lt;label&gt;Progres:&lt;/label&gt;
    &lt;input type="range" id="inputProgress" min="0" max="100" value="50"&gt;
  &lt;/form&gt;

  &lt;!-- Kotak Visual Preview yang Langsung Berubah --&gt;
  &lt;div class="card-preview"&gt;
    &lt;h3 id="previewTitle"&gt;Judul akan tampil di sini&lt;/h3&gt;
    &lt;div class="progress-bar"&gt;
      &lt;span id="previewProgressTrack" style="width: 50%"&gt;&lt;/span&gt;
    &lt;/div&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>

            <!-- CSS Code -->
            <pre class="code-content-block" data-lang="css"><code>/* 2. PENATAAN GAYA & DESAIN DENGAN CSS */
.split-layout {
  display: grid;
  grid-template-columns: 1fr 1fr; /* Dua kolom berdampingan */
  gap: 24px;
}

.card-preview {
  background: var(--bg-surface, #ffffff);
  border: 1px solid var(--border-medium, #cbd5e1);
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s ease;
}

.progress-bar span {
  display: block;
  height: 8px;
  background: linear-gradient(90deg, #0284c7, #38bdf8);
  border-radius: 99px;
  transition: width 0.15s ease; /* Efek transisi halus saat progress bergerak */
}</code></pre>

            <!-- JS Code -->
            <pre class="code-content-block" data-lang="js"><code>// 3. LOGIKA INTERAKTIF CLIENT-SIDE (JAVASCRIPT)
const inputTitle = document.getElementById('inputTitle');
const previewTitle = document.getElementById('previewTitle');
const inputProgress = document.getElementById('inputProgress');
const previewProgressTrack = document.getElementById('previewProgressTrack');

// Tangkap event 'input' seketika saat user mengetik
inputTitle.addEventListener('input', (e) => {
  previewTitle.textContent = e.target.value || 'Judul Default';
});

// Tangkap event geser slider
inputProgress.addEventListener('input', (e) => {
  const percent = e.target.value;
  previewProgressTrack.style.width = percent + '%';
});

// Mengirim data ke server via fetch (AJAX) tanpa reload halaman
async function simpanData(data) {
  const response = await fetch('?page=api_save', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });
  return await response.json();
}</code></pre>

            <!-- PHP Code -->
            <pre class="code-content-block" data-lang="php"><code>&lt;?php
// 4. LOGIKA SERVER & DATABASE (PHP MVC CONTROLLER)
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Course;

class DashboardController extends BaseController
{
    public function index(): void
    {
        // Ambil data langsung dari MySQL Database
        $courses = Course::getAllCourses();
        $stats = Course::getOverallStats();

        // Hitung persentase dinamis
        $globalPercentage = $stats['total_lessons'] > 0
            ? round(($stats['completed_lessons'] / $stats['total_lessons']) * 100)
            : 0;

        // Render ke view HTML dengan menyertakan data hasil kalkulasi
        $this->render('dashboard', [
            'pageTitle' => 'Ruang Belajar',
            'courses' => $courses,
            'stats' => $stats,
            'globalPercentage' => $globalPercentage
        ]);
    }
}
</code></pre>
        </div>
    </div>
</div>

<script src="assets/js/interactive_lab.js"></script>
