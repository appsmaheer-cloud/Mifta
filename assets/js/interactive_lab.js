/**
 * INTERACTIVE LAB & LIVE FORM HANDLER
 * Lensa LMS - Real-time Form Preview, Dashboard Simulator, and Code Inspector
 */

document.addEventListener('DOMContentLoaded', () => {
    initLiveFormPreview();
    initLabTabs();
    initCodeInspector();
    initDashboardLiveFilter();
    initDashboardSimulator();
});

/**
 * 1. Live Form Preview:
 * Mengaitkan input form ke visual preview secara real-time saat pengguna mengetik.
 */
function initLiveFormPreview() {
    const titleInput = document.querySelector('[data-live-source="title"]');
    const slugInput = document.querySelector('[data-live-source="slug"]');
    const eyebrowInput = document.querySelector('[data-live-source="eyebrow"]');
    const routeInput = document.querySelector('[data-live-source="route"]');
    const summaryInput = document.querySelector('[data-live-source="summary"]');
    const lessonsInput = document.querySelector('[data-live-source="lessons"]');
    const durationInput = document.querySelector('[data-live-source="duration"]');
    const statusInput = document.querySelector('[data-live-source="status"]');
    const progressInput = document.querySelector('[data-live-source="progress"]');

    // Auto-generate slug from title jika slug belum diisi manual
    let userEditedSlug = false;
    if (slugInput) {
        slugInput.addEventListener('input', () => {
            userEditedSlug = slugInput.value.trim() !== '';
        });
    }

    if (titleInput) {
        titleInput.addEventListener('input', (e) => {
            const val = e.target.value.trim();
            const target = document.querySelector('[data-live-target="title"]');
            if (target) {
                target.textContent = val || 'Judul Program / Modul Belajar';
            }

            if (slugInput && !userEditedSlug) {
                const generatedSlug = val.toLowerCase()
                    .replace(/[^\w\s-]/g, '')
                    .replace(/[\s_-]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                slugInput.value = generatedSlug;
                const slugTarget = document.querySelector('[data-live-target="slug"]');
                if (slugTarget) slugTarget.textContent = generatedSlug || 'slug-url';
            }
        });
    }

    if (eyebrowInput) {
        eyebrowInput.addEventListener('input', (e) => {
            const target = document.querySelector('[data-live-target="eyebrow"]');
            if (target) target.textContent = e.target.value.trim() || 'KATEGORI · LEVEL';
        });
    }

    if (routeInput) {
        routeInput.addEventListener('input', (e) => {
            const target = document.querySelector('[data-live-target="route"]');
            if (target) target.textContent = e.target.value.trim() || 'Alur belajar kursus';
        });
    }

    if (summaryInput) {
        summaryInput.addEventListener('input', (e) => {
            const target = document.querySelector('[data-live-target="summary"]');
            if (target) target.textContent = e.target.value.trim() || 'Ringkasan materi akan muncul secara realtime di sini begitu Anda mengetik...';
        });
    }

    if (durationInput) {
        durationInput.addEventListener('input', (e) => {
            const target = document.querySelector('[data-live-target="duration"]');
            if (target) target.textContent = e.target.value.trim() || '0 Jam';
        });
    }

    if (lessonsInput) {
        lessonsInput.addEventListener('input', (e) => {
            const target = document.querySelector('[data-live-target="lessons"]');
            if (target) target.textContent = `${e.target.value || 0} Lesson`;
        });
    }

    if (statusInput) {
        statusInput.addEventListener('change', (e) => {
            updateStatusBadge(e.target.value);
        });
    }

    if (progressInput) {
        progressInput.addEventListener('input', (e) => {
            updateProgressVisual(parseInt(e.target.value, 10) || 0);
        });
    }
}

function updateProgressVisual(percent) {
    const clamped = Math.min(100, Math.max(0, percent));
    const bar = document.querySelector('[data-live-target="progress-bar"]');
    const text = document.querySelector('[data-live-target="progress-text"]');
    
    if (bar) bar.style.width = `${clamped}%`;
    if (text) text.textContent = `${clamped}% Selesai`;

    // Otomatis sinkron status jika progress mencapai 100%
    const statusInput = document.querySelector('[data-live-source="status"]');
    if (clamped === 100 && statusInput) {
        statusInput.value = 'Selesai';
        updateStatusBadge('Selesai');
    } else if (clamped > 0 && statusInput && statusInput.value === 'Belum mulai') {
        statusInput.value = 'Berjalan';
        updateStatusBadge('Berjalan');
    }
}

function updateStatusBadge(status) {
    const badge = document.querySelector('[data-live-target="status-badge"]');
    if (!badge) return;

    badge.textContent = status;
    if (status === 'Selesai') {
        badge.style.color = '#16a34a';
        badge.style.fontWeight = '700';
    } else if (status === 'Berjalan') {
        badge.style.color = '#0284c7';
        badge.style.fontWeight = '600';
    } else {
        badge.style.color = '#64748b';
        badge.style.fontWeight = '500';
    }
}

/**
 * 2. Lab Tabs (Form Studio, Simulator, Code Inspector)
 */
function initLabTabs() {
    const tabButtons = document.querySelectorAll('.lab-tab-btn');
    const tabPanels = document.querySelectorAll('.lab-tab-panel');

    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-tab');
            tabButtons.forEach(b => b.classList.remove('active'));
            tabPanels.forEach(p => p.style.display = 'none');

            btn.classList.add('active');
            const targetPanel = document.getElementById(targetId);
            if (targetPanel) targetPanel.style.display = 'block';
        });
    });
}

/**
 * 3. Code Inspector Tab Switcher
 */
function initCodeInspector() {
    const codeTabs = document.querySelectorAll('.code-tab-btn');
    codeTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const lang = tab.getAttribute('data-lang');
            const container = tab.closest('.code-inspector-container');
            if (!container) return;

            container.querySelectorAll('.code-tab-btn').forEach(b => b.classList.remove('active'));
            container.querySelectorAll('.code-content-block').forEach(c => c.classList.remove('active'));

            tab.classList.add('active');
            const targetBlock = container.querySelector(`.code-content-block[data-lang="${lang}"]`);
            if (targetBlock) targetBlock.classList.add('active');
        });
    });
}

/**
 * 4. Dashboard Live Search & Filter
 */
function initDashboardLiveFilter() {
    const searchInput = document.getElementById('courseSearchInput');
    const filterPills = document.querySelectorAll('.filter-pill');
    const courseRows = document.querySelectorAll('.course-row');

    if (!courseRows.length) return;

    let activeFilter = 'all';
    let searchQuery = '';

    function applyFilter() {
        courseRows.forEach(row => {
            const title = (row.querySelector('h4')?.textContent || '').toLowerCase();
            const category = (row.querySelector('small')?.textContent || '').toLowerCase();
            const statusText = (row.querySelector('.course-row-progress small')?.textContent || '').toLowerCase();

            const matchesSearch = title.includes(searchQuery) || category.includes(searchQuery);

            let matchesStatus = true;
            if (activeFilter === 'berjalan') {
                matchesStatus = statusText.includes('sedang berjalan') || statusText.includes('berjalan');
            } else if (activeFilter === 'selesai') {
                matchesStatus = statusText.includes('selesai');
            } else if (activeFilter === 'belum') {
                matchesStatus = statusText.includes('belum mulai');
            }

            if (matchesSearch && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            searchQuery = e.target.value.toLowerCase().trim();
            applyFilter();
        });
    }

    filterPills.forEach(pill => {
        pill.addEventListener('click', () => {
            filterPills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            activeFilter = pill.getAttribute('data-status-filter') || 'all';
            applyFilter();
        });
    });
}

/**
 * 5. Dashboard Simulator
 */
function initDashboardSimulator() {
    const totalLessonSlider = document.getElementById('simTotalLessons');
    const completedLessonSlider = document.getElementById('simCompletedLessons');
    
    if (!totalLessonSlider || !completedLessonSlider) return;

    function recalculateSimulator() {
        const total = parseInt(totalLessonSlider.value, 10) || 1;
        let completed = parseInt(completedLessonSlider.value, 10) || 0;
        if (completed > total) {
            completed = total;
            completedLessonSlider.value = total;
        }

        const percentage = Math.round((completed / total) * 100);

        // Update indicators
        const totalText = document.getElementById('simTotalText');
        const completedText = document.getElementById('simCompletedText');
        const percentText = document.getElementById('simPercentText');
        const progressBar = document.getElementById('simProgressBar');
        const statusBadge = document.getElementById('simStatusBadge');

        if (totalText) totalText.textContent = total;
        if (completedText) completedText.textContent = completed;
        if (percentText) percentText.textContent = `${percentage}%`;
        if (progressBar) progressBar.style.width = `${percentage}%`;

        if (statusBadge) {
            if (percentage === 100) {
                statusBadge.textContent = '✓ Lulus 100%';
                statusBadge.style.background = '#dcfce7';
                statusBadge.style.color = '#15803d';
            } else if (percentage > 0) {
                statusBadge.textContent = '⚡ Sedang Berjalan';
                statusBadge.style.background = '#e0f2fe';
                statusBadge.style.color = '#0369a1';
            } else {
                statusBadge.textContent = '○ Belum Mulai';
                statusBadge.style.background = '#f1f5f9';
                statusBadge.style.color = '#64748b';
            }
        }
    }

    totalLessonSlider.addEventListener('input', recalculateSimulator);
    completedLessonSlider.addEventListener('input', recalculateSimulator);
}
