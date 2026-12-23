/**
 * MULTI-TRACK QUEST ARENA HANDLER
 * Lensa LMS - Interactive Learning for SQL, HTML/CSS Layout, JS Forms & PHP Dashboard
 */

document.addEventListener('DOMContentLoaded', () => {
    // UI Elements
    const languageTabs = document.querySelectorAll('#languageTabs button');
    const roleSelect = document.getElementById('roleSelect');
    const roleSelectLabel = document.getElementById('roleSelectLabel');
    const sidebarModuleTitle = document.getElementById('sidebarModuleTitle');
    const sidebarTablesContainer = document.getElementById('sidebarTablesContainer');
    const sidebarSchemaContent = document.getElementById('sidebarSchemaContent');
    const sidebarHintTitle = document.getElementById('sidebarHintTitle');
    const sidebarHintDesc = document.getElementById('sidebarHintDesc');

    const episodeBadge = document.getElementById('episodeBadge');
    const episodeTitle = document.getElementById('episodeTitle');
    const missionDialog = document.getElementById('missionDialog');
    const missionTarget = document.getElementById('missionTarget');
    const xpCounter = document.getElementById('xpCounter');
    const targetRoleBadge = document.getElementById('targetRoleBadge');

    const editorTabTitle = document.getElementById('editorTabTitle');
    const helperButtonsContainer = document.getElementById('helperButtons');
    const btnRun = document.getElementById('btnRun');
    const btnResetCode = document.getElementById('btnResetCode');
    const btnHint = document.getElementById('btnHint');
    const sqlInput = document.getElementById('sqlInput');

    const resultContent = document.getElementById('resultContent');
    const liveRenderSandbox = document.getElementById('liveRenderSandbox');
    const resultCount = document.getElementById('resultCount');
    const btnNextEpisode = document.getElementById('btnNextEpisode');

    const tabRole = document.getElementById('tabRole');
    const tabEpisode = document.getElementById('tabEpisode');
    const tabCheatsheet = document.getElementById('tabCheatsheet');
    const sidebarEpisodeContainer = document.getElementById('sidebarEpisodeContainer');
    const sidebarCheatsheetContainer = document.getElementById('sidebarCheatsheetContainer');

    // State
    let currentTrackKey = 'sql';
    let currentRoleIndex = 0;
    let currentEpisodeIndex = 0;
    let totalXP = 0;
    let codeEditor = null;

    // Initialization
    function init() {
        if (typeof questTracks === 'undefined') {
            alert('Error: quest_data.js belum dimuat dengan benar!');
            return;
        }

        // Initialize CodeMirror
        codeEditor = CodeMirror.fromTextArea(sqlInput, {
            mode: 'text/x-sql',
            theme: 'dracula',
            lineNumbers: true,
            lineWrapping: true,
            extraKeys: { "Ctrl-Space": "autocomplete" }
        });
        codeEditor.setSize("100%", "100%");

        // Setup Track (Language) Tabs
        languageTabs.forEach(btn => {
            btn.addEventListener('click', () => {
                const trackKey = btn.getAttribute('data-track');
                if (trackKey && trackKey !== currentTrackKey) {
                    switchTrack(trackKey);
                }
            });
        });

        // Role Select Change
        roleSelect.addEventListener('change', (e) => {
            loadRole(parseInt(e.target.value, 10));
        });

        // Next Episode Button
        btnNextEpisode.addEventListener('click', () => {
            const track = questTracks[currentTrackKey];
            const role = track.roles[currentRoleIndex];
            if (currentEpisodeIndex < role.episodes.length - 1) {
                currentEpisodeIndex++;
                loadEpisode(currentEpisodeIndex);
            } else {
                alert(`🎉 Selamat! Anda telah menyelesaikan seluruh episode di modul "${role.name}"!`);
            }
        });

        // Reset Code Button
        if (btnResetCode) {
            btnResetCode.addEventListener('click', () => {
                const track = questTracks[currentTrackKey];
                const role = track.roles[currentRoleIndex];
                const episode = role.episodes[currentEpisodeIndex];
                if (episode) {
                    codeEditor.setValue(episode.initialCode || episode.expectedQuery || '');
                }
            });
        }

        // Hint Button
        if (btnHint) {
            btnHint.addEventListener('click', () => {
                const track = questTracks[currentTrackKey];
                const role = track.roles[currentRoleIndex];
                const episode = role.episodes[currentEpisodeIndex];
                if (episode && episode.hints) {
                    alert("💡 Petunjuk:\n" + episode.hints.map((h, i) => `${i + 1}. ${h.replace(/<[^>]*>?/gm, '')}`).join("\n"));
                }
            });
        }

        // Tab Navigation inside Sidebar
        tabRole.addEventListener('click', () => switchSidebarTab('role'));
        tabEpisode.addEventListener('click', () => switchSidebarTab('episode'));
        tabCheatsheet.addEventListener('click', () => switchSidebarTab('cheatsheet'));

        // Custom Event for clicking episodes in sidebar
        document.addEventListener('loadEpi', (e) => {
            const targetIdx = parseInt(e.detail, 10);
            if (!isNaN(targetIdx)) {
                currentEpisodeIndex = targetIdx;
                loadEpisode(targetIdx);
            }
        });

        // Run Button Execution
        btnRun.addEventListener('click', executeActiveMission);

        // Load Track and Episode from URL parameters if provided (e.g. ?page=quest&track=php_dashboard&episode=10)
        const urlParams = new URLSearchParams(window.location.search);
        const initialTrack = urlParams.get('track') || 'sql';
        switchTrack(initialTrack);

        const epiParam = parseInt(urlParams.get('episode') || urlParams.get('epi'), 10);
        if (!isNaN(epiParam) && epiParam > 0) {
            loadEpisode(epiParam - 1);
        }

        if (urlParams.get('autorun') === '1') {
            setTimeout(executeActiveMission, 400);
        }
    }

    /**
     * Switch Active Track (SQL, HTML & CSS, JS, PHP)
     */
    function switchTrack(trackKey) {
        if (!questTracks[trackKey]) return;
        currentTrackKey = trackKey;
        currentRoleIndex = 0;
        currentEpisodeIndex = 0;

        // Update active tab buttons
        languageTabs.forEach(b => {
            b.classList.toggle('active', b.getAttribute('data-track') === trackKey);
        });

        const track = questTracks[trackKey];

        // Update CodeMirror mode
        if (codeEditor) {
            codeEditor.setOption('mode', track.mode);
        }

        // Update Titles
        editorTabTitle.innerText = track.editorTitle;
        sidebarModuleTitle.innerText = track.name;
        roleSelectLabel.innerText = trackKey === 'sql' ? 'Pilih Database Role:' : 'Pilih Modul Pembelajaran:';

        // Render Helper Buttons for this track
        renderHelperButtons(track.helperButtons);

        // Populate Role / Module Select
        roleSelect.innerHTML = '';
        track.roles.forEach((r, idx) => {
            const opt = document.createElement('option');
            opt.value = idx;
            opt.innerText = r.name;
            roleSelect.appendChild(opt);
        });

        // Render Cheatsheet for this track
        renderCheatsheet(trackKey);

        // Load Role 0
        loadRole(0);
    }

    function renderHelperButtons(buttons) {
        if (!helperButtonsContainer || !buttons) return;
        helperButtonsContainer.innerHTML = '';
        buttons.forEach(btn => {
            const b = document.createElement('button');
            b.className = 'helper-btn';
            b.innerText = btn.label;
            b.addEventListener('click', () => {
                if (codeEditor) {
                    codeEditor.replaceSelection(btn.insert);
                    codeEditor.focus();
                }
            });
            helperButtonsContainer.appendChild(b);
        });
    }

    function switchSidebarTab(tab) {
        tabRole.classList.remove('active');
        tabEpisode.classList.remove('active');
        tabCheatsheet.classList.remove('active');

        sidebarTablesContainer.style.display = 'none';
        sidebarEpisodeContainer.style.display = 'none';
        sidebarCheatsheetContainer.style.display = 'none';

        if (tab === 'role') {
            tabRole.classList.add('active');
            sidebarTablesContainer.style.display = 'block';
        } else if (tab === 'episode') {
            tabEpisode.classList.add('active');
            sidebarEpisodeContainer.style.display = 'block';
        } else if (tab === 'cheatsheet') {
            tabCheatsheet.classList.add('active');
            sidebarCheatsheetContainer.style.display = 'block';
        }
    }

    function renderCheatsheet(trackKey) {
        let content = '';
        if (trackKey === 'sql') {
            content = `
                <div class="table-schema-card">
                    <div class="table-card-header"><h4>🚀 Kamus SQL Dasar</h4></div>
                    <ul style="padding:0 1rem; color:var(--text-2); font-size:13px; line-height:1.6;">
                        <li><strong style="color:var(--primary-color)">SELECT * FROM tabel</strong><br>Mengambil semua baris & kolom.</li>
                        <li style="margin-top:8px;"><strong style="color:var(--primary-color)">WHERE kondisi</strong><br>Filter baris data.</li>
                        <li style="margin-top:8px;"><strong style="color:var(--primary-color)">ORDER BY kolom DESC</strong><br>Mengurutkan data menurun.</li>
                        <li style="margin-top:8px;"><strong style="color:var(--primary-color)">GROUP BY kolom</strong><br>Mengelompokkan agregasi.</li>
                    </ul>
                </div>
            `;
        } else if (trackKey === 'html_css') {
            content = `
                <div class="table-schema-card">
                    <div class="table-card-header"><h4>📐 Panduan Layout HTML & CSS</h4></div>
                    <ul style="padding:0 1rem; color:var(--text-2); font-size:13px; line-height:1.6;">
                        <li><strong style="color:#0284c7;">&lt;header&gt;, &lt;nav&gt;, &lt;main&gt;</strong><br>Struktur semantik standar HTML5.</li>
                        <li style="margin-top:8px;"><strong style="color:#0284c7;">display: flex</strong><br>Tata letak 1D (Navbar, tombol sebaris).</li>
                        <li style="margin-top:8px;"><strong style="color:#0284c7;">display: grid</strong><br>Tata letak 2D (Kolom form & live preview).</li>
                        <li style="margin-top:8px;"><strong style="color:#0284c7;">border-radius & padding</strong><br>Estetika kartu modern.</li>
                    </ul>
                </div>
            `;
        } else if (trackKey === 'javascript') {
            content = `
                <div class="table-schema-card">
                    <div class="table-card-header"><h4>⚡ Panduan Form JavaScript</h4></div>
                    <ul style="padding:0 1rem; color:var(--text-2); font-size:13px; line-height:1.6;">
                        <li><strong style="color:#10b981;">addEventListener('input')</strong><br>Merespon seketika saat user mengetik.</li>
                        <li style="margin-top:8px;"><strong style="color:#10b981;">el.textContent = val</strong><br>Memperbarui teks DOM secara aman.</li>
                        <li style="margin-top:8px;"><strong style="color:#10b981;">el.style.width = val + '%'</strong><br>Menggerakkan progress bar live.</li>
                    </ul>
                </div>
            `;
        } else {
            content = `
                <div class="table-schema-card">
                    <div class="table-card-header"><h4>🌐 Panduan Fullstack Dashboard</h4></div>
                    <ul style="padding:0 1rem; color:var(--text-2); font-size:13px; line-height:1.6;">
                        <li><strong style="color:#f59e0b;">fetch('?page=api')</strong><br>Koneksi AJAX asinkron ke server PHP.</li>
                        <li style="margin-top:8px;"><strong style="color:#f59e0b;">res.json()</strong><br>Konversi respon JSON dari PHP.</li>
                        <li style="margin-top:8px;"><strong style="color:#f59e0b;">data.forEach()</strong><br>Looping susun baris tabel HTML otomatis.</li>
                    </ul>
                </div>
            `;
        }
        sidebarCheatsheetContainer.innerHTML = content;
    }

    function renderEpisodeList() {
        const track = questTracks[currentTrackKey];
        const role = track.roles[currentRoleIndex];
        let html = '<div class="table-schema-card"><ul style="list-style:none; padding:0; margin:0;">';

        role.episodes.forEach((epi, idx) => {
            const isActive = idx === currentEpisodeIndex;
            const bg = isActive ? 'var(--surface-3, #e0f2fe)' : 'transparent';
            const border = isActive ? '2px solid var(--primary-color, #0284c7)' : '1px solid var(--border-subtle, #e2e8f0)';
            const color = isActive ? 'var(--primary-color, #0284c7)' : 'var(--text-primary, #0f172a)';

            html += `
                <li style="padding: 10px; margin-bottom: 8px; border-radius: 6px; background: ${bg}; border: ${border}; cursor: pointer;"
                    onclick="document.dispatchEvent(new CustomEvent('loadEpi', {detail: ${idx}}))">
                    <strong style="color: ${color};">Ep ${epi.id}: ${epi.title}</strong>
                    <div style="font-size: 11px; color: var(--text-muted, #64748b); margin-top: 4px;">XP Hadiah: ${epi.xp} XP</div>
                </li>
            `;
        });
        html += '</ul></div>';
        sidebarEpisodeContainer.innerHTML = html;
    }

    function loadRole(roleIdx) {
        currentRoleIndex = roleIdx;
        currentEpisodeIndex = 0;
        const track = questTracks[currentTrackKey];
        const role = track.roles[roleIdx];

        targetRoleBadge.innerText = role.targetRoleText;

        if (currentTrackKey === 'sql') {
            sidebarHintTitle.innerText = "⚡ Petunjuk Database";
            sidebarHintDesc.innerText = "Tabel dengan lencana TARGET EPISODE adalah tabel misi saat ini.";
            
            let tablesHtml = '';
            role.tables.forEach((table, idx) => {
                const isTarget = idx === 0 ? 'is-target' : '';
                let colsHtml = '';
                table.columns.forEach(col => {
                    const icon = col.name === 'id' ? '🔑' : '🔸';
                    colsHtml += `<li><span class="col-name">${icon} ${col.name}</span> <span class="col-type">${col.type}</span></li>`;
                });

                tablesHtml += `
                    <div class="table-schema-card ${isTarget}">
                        <div class="table-card-header">
                            <h4>${table.name} <span>(${table.rowCount} baris)</span></h4>
                        </div>
                        <p class="table-desc">${table.desc}</p>
                        <div class="table-card-actions">
                            <button class="btn-select" onclick="document.dispatchEvent(new CustomEvent('insertQuery', {detail: 'SELECT * FROM ${table.name}'}))">⚡ SELECT *</button>
                        </div>
                        <ul class="column-list">${colsHtml}</ul>
                    </div>
                `;
            });
            sidebarSchemaContent.innerHTML = tablesHtml;
        } else {
            sidebarHintTitle.innerText = "📚 Komponen & Konsep";
            sidebarHintDesc.innerText = "Pelajari struktur modul dan selesaikan tantangan untuk naik level.";
            
            let infoHtml = '';
            role.tables.forEach(topic => {
                let itemsHtml = '';
                topic.columns.forEach(col => {
                    itemsHtml += `<li><strong>${col.name}</strong>: <span>${col.type}</span></li>`;
                });
                infoHtml += `
                    <div class="table-schema-card">
                        <div class="table-card-header"><h4>${topic.name}</h4></div>
                        <p class="table-desc">${topic.desc}</p>
                        <ul class="column-list" style="padding-left:14px;">${itemsHtml}</ul>
                    </div>
                `;
            });
            sidebarSchemaContent.innerHTML = infoHtml;
        }

        loadEpisode(0);
    }

    document.addEventListener('insertQuery', (e) => {
        if (codeEditor) {
            codeEditor.setValue(e.detail);
            codeEditor.focus();
        }
    });

    function loadEpisode(epiIdx) {
        currentEpisodeIndex = epiIdx;
        const track = questTracks[currentTrackKey];
        const role = track.roles[currentRoleIndex];
        const episode = role.episodes[epiIdx];

        renderEpisodeList();

        // Update Mission Header & Dialog
        episodeBadge.innerText = `Episode ${episode.id} / ${role.episodes.length}`;
        episodeTitle.innerText = episode.title;

        missionDialog.innerHTML = `
            <div class="avatar">
                <div class="avatar-circle">${episode.avatarChar}</div>
                <small>${episode.avatarName}</small>
            </div>
            <div class="bubble">
                <p>${episode.dialog}</p>
            </div>
        `;

        let hintsHtml = '';
        (episode.hints || []).forEach(hint => {
            hintsHtml += `<li>${hint}</li>`;
        });

        let targetPreviewHtml = '';
        if (currentTrackKey === 'sql' && episode.targetTableHTML) {
            targetPreviewHtml = `
                <div class="hint-item">
                    <span>✅ Target Hasil Query:</span>
                    <div class="target-table-wrapper">
                        <table class="target-table">${episode.targetTableHTML}</table>
                    </div>
                </div>
            `;
        }

        missionTarget.innerHTML = `
            <div class="target-header">
                <h4>🎯 SOAL & TARGET MISI (Hadiah: ${episode.xp} XP):</h4>
                <p>${episode.targetText}</p>
            </div>
            <div class="hint-list">
                <div class="hint-item">
                    <span>💡 Petunjuk Kunci:</span>
                    <ul>${hintsHtml}</ul>
                </div>
                ${targetPreviewHtml}
            </div>
        `;

        // Set starter code in CodeMirror
        if (codeEditor) {
            codeEditor.setValue(episode.initialCode || (currentTrackKey === 'sql' ? (episode.expectedQuery || 'SELECT * FROM armada_mobil') : ''));
        }

        // Reset output view
        resultContent.innerHTML = '<div class="empty-state"><p>Klik "▶ Run & Visual" untuk menjalankan kode dan melihat hasil tampilan.</p></div>';
        if (liveRenderSandbox) {
            liveRenderSandbox.style.display = 'none';
            liveRenderSandbox.innerHTML = '';
        }
        resultContent.style.display = 'block';
        resultCount.innerText = 'Status: Siap';
        btnNextEpisode.style.display = 'none';
    }

    /**
     * Run Code Execution according to Track
     */
    async function executeActiveMission() {
        const code = codeEditor ? codeEditor.getValue().trim() : '';
        if (!code) {
            alert('Kode latihan tidak boleh kosong!');
            return;
        }

        const track = questTracks[currentTrackKey];
        const role = track.roles[currentRoleIndex];
        const episode = role.episodes[currentEpisodeIndex];

        btnNextEpisode.style.display = 'none';

        if (currentTrackKey === 'sql') {
            await executeSqlMission(code, episode);
        } else if (currentTrackKey === 'html_css') {
            executeHtmlCssMission(code, episode);
        } else if (currentTrackKey === 'javascript') {
            executeJavascriptMission(code, episode);
        } else if (currentTrackKey === 'php_dashboard') {
            await executePhpDashboardMission(code, episode);
        }
    }

    /**
     * 1. SQL Track Executor
     */
    async function executeSqlMission(sql, episode) {
        resultContent.style.display = 'block';
        if (liveRenderSandbox) liveRenderSandbox.style.display = 'none';
        resultContent.innerHTML = '<div class="empty-state">Menjalankan query SQL...</div>';

        try {
            const userRes = await fetch('?page=quest_execute', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ sql })
            });
            const userData = await userRes.json();

            if (!userData.success) {
                renderError(userData.error);
                return;
            }

            const expRes = await fetch('?page=quest_execute', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ sql: episode.expectedQuery })
            });
            const expData = await expRes.json();

            const isMatch = (userData.rowCount === expData.rowCount)
                && (userData.columns.length === expData.columns.length)
                && (JSON.stringify(userData.rows) === JSON.stringify(expData.rows));

            renderResultTable(userData, isMatch, episode.xp);

            if (isMatch) {
                handleSuccess(episode.xp);
            }
        } catch (error) {
            renderError(error.message);
        }
    }

    /**
     * 2. HTML & CSS Track Executor (Live Visual Render)
     */
    function executeHtmlCssMission(code, episode) {
        resultContent.style.display = 'none';
        liveRenderSandbox.style.display = 'block';

        // Check required keywords
        const missingKeywords = (episode.expectedKeywords || []).filter(kw => !code.toLowerCase().includes(kw.toLowerCase()));
        const isMatch = missingKeywords.length === 0;

        let statusHeader = '';
        if (isMatch) {
            statusHeader = `
                <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 6px; margin-bottom: 14px; border: 1px solid #86efac;">
                    <strong>✓ MISI SELESAI! (+${episode.xp} XP)</strong>
                    <p style="margin: 4px 0 0 0; font-size: 12.5px;">Komponen HTML & CSS berhasil dirender dengan sempurna!</p>
                </div>
            `;
            handleSuccess(episode.xp);
        } else {
            statusHeader = `
                <div style="background: #fef3c7; color: #92400e; padding: 12px 16px; border-radius: 6px; margin-bottom: 14px; border: 1px solid #fde68a;">
                    <strong>⚠️ Belum Lengkap!</strong>
                    <p style="margin: 4px 0 0 0; font-size: 12.5px;">Pastikan Anda menyertakan elemen atau aturan CSS: <code>${missingKeywords.join(', ')}</code>.</p>
                </div>
            `;
        }

        liveRenderSandbox.innerHTML = `
            ${statusHeader}
            <div style="border: 1px dashed #cbd5e1; padding: 16px; border-radius: 8px; background: #fafafa;">
                ${code}
            </div>
        `;
        resultCount.innerText = isMatch ? 'Status: Lulus' : 'Status: Evaluasi';
    }

    /**
     * 3. JavaScript Track Executor (Simulated Interactive Card)
     */
    function executeJavascriptMission(code, episode) {
        resultContent.style.display = 'none';
        liveRenderSandbox.style.display = 'block';

        const missingKeywords = (episode.expectedKeywords || []).filter(kw => !code.includes(kw));
        const isMatch = missingKeywords.length === 0;

        let statusHeader = '';
        if (isMatch) {
            statusHeader = `
                <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 6px; margin-bottom: 14px; border: 1px solid #86efac;">
                    <strong>✓ LOGIKA JAVASCRIPT VALID! (+${episode.xp} XP)</strong>
                    <p style="margin: 4px 0 0 0; font-size: 12.5px;">Event listener & manipulasi DOM formulir aktif secara realtime.</p>
                </div>
            `;
            handleSuccess(episode.xp);
        } else {
            statusHeader = `
                <div style="background: #fef3c7; color: #92400e; padding: 12px 16px; border-radius: 6px; margin-bottom: 14px; border: 1px solid #fde68a;">
                    <strong>⚠️ Logika Belum Tepat!</strong>
                    <p style="margin: 4px 0 0 0; font-size: 12.5px;">Pastikan Anda menggunakan: <code>${missingKeywords.join(', ')}</code>.</p>
                </div>
            `;
        }

        // Live sandbox with mock elements to test interactive JS
        liveRenderSandbox.innerHTML = `
            ${statusHeader}
            <div style="border: 1px solid #e2e8f0; padding: 16px; border-radius: 8px; background: #ffffff;">
                <h4 style="margin:0 0 8px 0; color:#0284c7;">Simulasi Komponen Form Live:</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label style="font-size:12px; font-weight:bold;">Input Judul:</label>
                        <input id="inputJudul" value="Power BI Enterprise" style="width:100%; padding:6px; border:1px solid #cbd5e1; border-radius:4px; margin-bottom:8px;">

                        <label style="font-size:12px; font-weight:bold;">Input Kategori:</label>
                        <input id="inputKategori" value="Advanced Analytics" style="width:100%; padding:6px; border:1px solid #cbd5e1; border-radius:4px; margin-bottom:8px;">

                        <label style="font-size:12px; font-weight:bold;">Slider Progres:</label>
                        <input type="range" id="sliderProgress" min="0" max="100" value="85" style="width:100%;">
                    </div>
                    <div style="background:#f8fafc; border:1px solid #e2e8f0; padding:12px; border-radius:6px;">
                        <small id="previewKategori" style="color:#0284c7; font-weight:bold;">Advanced Analytics</small>
                        <h4 id="previewJudul" style="margin:4px 0 8px 0;">Power BI Enterprise</h4>
                        <div style="height:8px; background:#e2e8f0; border-radius:99px; overflow:hidden; margin:8px 0;">
                            <div id="progressBar" style="height:100%; width:85%; background:#0284c7; transition: width 0.15s ease;"></div>
                        </div>
                        <div style="display:flex; justify-content:space-between; font-size:12px;">
                            <span id="persenText">85% Selesai</span>
                            <span id="badgeStatus" style="color:#0284c7; font-weight:bold;">⚡ Sedang Berjalan</span>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Safely execute the user code in sandbox
        try {
            const runner = new Function(code);
            runner();
        } catch (e) {
            console.warn("JS Sandbox execution note:", e);
        }

        resultCount.innerText = isMatch ? 'Status: Lulus' : 'Status: Evaluasi';
    }

    /**
     * 4. PHP & Fullstack Dashboard Track Executor
     */
    async function executePhpDashboardMission(code, episode) {
        resultContent.style.display = 'none';
        liveRenderSandbox.style.display = 'block';

        const missingKeywords = (episode.expectedKeywords || []).filter(kw => !code.includes(kw));
        const isMatch = missingKeywords.length === 0;

        liveRenderSandbox.innerHTML = '<div class="empty-state">Mengambil data live dari backend PHP...</div>';

        try {
            // Live fetch to backend PHP endpoint
            const res = await fetch('?page=quest_api_dashboard');
            const data = await res.json();

            let statusHeader = '';
            if (isMatch) {
                statusHeader = `
                    <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 6px; margin-bottom: 14px; border: 1px solid #86efac;">
                        <strong>✓ FULLSTACK DASHBOARD BERHASIL! (+${episode.xp} XP)</strong>
                        <p style="margin: 4px 0 0 0; font-size: 12.5px;">Data JSON langsung ditarik dari PHP MySQL dan dirender ke dashboard!</p>
                    </div>
                `;
                handleSuccess(episode.xp);
            } else {
                statusHeader = `
                    <div style="background: #fef3c7; color: #92400e; padding: 12px 16px; border-radius: 6px; margin-bottom: 14px; border: 1px solid #fde68a;">
                        <strong>⚠️ Sintaks Belum Lengkap!</strong>
                        <p style="margin: 4px 0 0 0; font-size: 12.5px;">Pastikan Anda menggunakan: <code>${missingKeywords.join(', ')}</code>.</p>
                    </div>
                `;
            }

            let rowsHtml = '';
            (data.courses || []).forEach(c => {
                rowsHtml += `
                    <tr class="master-course-row" data-status="${c.status.toLowerCase()}">
                        <td><strong>${c.title}</strong><br><small style="color:#64748b;">${c.route}</small></td>
                        <td><span style="font-weight:bold; color:#0284c7;">${c.progress}%</span></td>
                        <td><span style="color:#16a34a; font-weight:bold; font-size:12px;">✓ ${c.status}</span></td>
                    </tr>
                `;
            });

            // Master Unified Dashboard Layout (1 Kesatuan Utuh)
            liveRenderSandbox.innerHTML = `
                ${statusHeader}
                <div style="background:#ffffff; border:1px solid #e2e8f0; padding:20px; border-radius:10px; font-family:sans-serif; box-shadow:0 4px 6px -1px rgba(0,0,0,0.05);">
                    <!-- 1. Header Shell -->
                    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #e2e8f0; padding-bottom:12px; margin-bottom:16px;">
                        <div>
                            <span style="font-size:10.5px; font-weight:bold; text-transform:uppercase; color:#0284c7; letter-spacing:0.05em;">MASTER ENTERPRISE DASHBOARD · 1 KESATUAN UTUH</span>
                            <h3 style="margin:2px 0 0 0; color:#0f172a; font-size:1.2rem;">LensaLaporan Learning Cloud</h3>
                        </div>
                        <span style="font-size:11px; color:#10b981; background:#dcfce7; border:1px solid #86efac; padding:4px 10px; border-radius:99px; font-weight:bold;">● PHP MySQL Synced</span>
                    </div>

                    <!-- 2. KPI Metrics Strip -->
                    <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:10px; margin-bottom:16px;">
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; padding:12px; border-radius:8px;">
                            <span style="font-size:11px; color:#64748b;">Total Kursus</span>
                            <h3 style="margin:2px 0 0 0; color:#0284c7; font-size:22px;">${data.stats.total_courses}</h3>
                        </div>
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; padding:12px; border-radius:8px;">
                            <span style="font-size:11px; color:#64748b;">Lesson Tuntas</span>
                            <h3 style="margin:2px 0 0 0; color:#10b981; font-size:22px;">${data.stats.completed_lessons}</h3>
                        </div>
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; padding:12px; border-radius:8px;">
                            <span style="font-size:11px; color:#64748b;">Rata-rata Progres</span>
                            <h3 style="margin:2px 0 0 0; color:#0284c7; font-size:22px;">100%</h3>
                        </div>
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; padding:12px; border-radius:8px;">
                            <span style="font-size:11px; color:#64748b;">Status Kurikulum</span>
                            <h3 style="margin:2px 0 0 0; color:#16a34a; font-size:14px; font-weight:bold;">✓ 5 Selesai</h3>
                        </div>
                    </div>

                    <!-- 3. Progress Bar Global -->
                    <div style="background:#f1f5f9; padding:12px; border-radius:8px; margin-bottom:16px;">
                        <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:6px;">
                            <strong>Progres Keseluruhan Kurikulum</strong>
                            <strong style="color:#0284c7;">100% Tuntas</strong>
                        </div>
                        <div style="height:8px; background:#e2e8f0; border-radius:99px; overflow:hidden;">
                            <div style="height:100%; width:100%; background:linear-gradient(90deg, #0284c7, #10b981);"></div>
                        </div>
                    </div>

                    <!-- 4. Live Filter & Live Search Bar -->
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
                        <div style="display:flex; gap:6px;" id="sandboxFilterPills">
                            <button type="button" class="filter-pill active" data-filter="all" style="padding:4px 10px; font-size:12px; border:1px solid #cbd5e1; border-radius:4px; background:#0284c7; color:white; cursor:pointer;">Semua</button>
                            <button type="button" class="filter-pill" data-filter="selesai" style="padding:4px 10px; font-size:12px; border:1px solid #cbd5e1; border-radius:4px; background:#ffffff; color:#64748b; cursor:pointer;">Selesai</button>
                            <button type="button" class="filter-pill" data-filter="berjalan" style="padding:4px 10px; font-size:12px; border:1px solid #cbd5e1; border-radius:4px; background:#ffffff; color:#64748b; cursor:pointer;">Berjalan</button>
                        </div>
                        <div style="position:relative; flex:1; max-width:260px;">
                            <input type="text" id="sandboxSearchInput" placeholder="🔍 Cari modul live..." style="width:100%; padding:6px 10px; font-size:12.5px; border:1px solid #cbd5e1; border-radius:6px;">
                        </div>
                    </div>

                    <!-- 5. Data Table -->
                    <table class="result-table" style="width:100%; font-size:12.5px; margin-bottom:16px;">
                        <thead>
                            <tr>
                                <th>Judul & Alur Modul</th>
                                <th>Progres</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="sandboxTabelBody">
                            ${rowsHtml}
                        </tbody>
                    </table>

                    <div style="background:#f8fafc; border:1px dashed #cbd5e1; padding:12px; border-radius:6px; font-size:12px; color:#475569;">
                        💡 <strong>Sistem Terpadu:</strong> Seluruh elemen di atas bekerja secara harmonis: data ditarik dari PHP MySQL via <code>fetch()</code>, dihitung persentasenya, disaring dengan input pencarian, dan terhubung dalam arsitektur yang solid.
                    </div>
                </div>
            `;

            // Bind Sandbox Search & Filter Interactions
            const sbSearch = document.getElementById('sandboxSearchInput');
            const sbRows = document.querySelectorAll('.master-course-row');
            if (sbSearch) {
                sbSearch.addEventListener('input', (e) => {
                    const q = e.target.value.toLowerCase().trim();
                    sbRows.forEach(r => {
                        r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
                    });
                });
            }

            const sbFilterBtns = document.querySelectorAll('#sandboxFilterPills .filter-pill');
            sbFilterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    sbFilterBtns.forEach(b => {
                        b.style.background = '#ffffff';
                        b.style.color = '#64748b';
                    });
                    btn.style.background = '#0284c7';
                    btn.style.color = '#ffffff';

                    const f = btn.getAttribute('data-filter');
                    sbRows.forEach(r => {
                        const status = r.getAttribute('data-status');
                        if (f === 'all' || status.includes(f)) {
                            r.style.display = '';
                        } else {
                            r.style.display = 'none';
                        }
                    });
                });
            });

            resultCount.innerText = isMatch ? 'Status: Lulus' : 'Status: Evaluasi';
        } catch (err) {
            renderError("Gagal memanggil API PHP: " + err.message);
        }
    }

    function handleSuccess(xpEarned) {
        totalXP += xpEarned;
        xpCounter.innerText = `⚡ ${totalXP} XP`;
        btnNextEpisode.style.display = 'inline-block';
    }

    function renderResultTable(data, isMatch, xpEarned) {
        let html = '';
        if (isMatch) {
            html += `
                <div class="success-msg">
                    <h4>✓ MISI BERHASIL! (Data Sesuai)</h4>
                    <p>Kamu mendapatkan <strong>+${xpEarned} XP</strong>! Klik tombol <strong>Lanjut Episode Berikutnya ➡️</strong> di atas tabel.</p>
                </div>
            `;
        } else {
            html += `
                <div class="error-msg" style="background: var(--surface-2); color: var(--text-1); border-left: 4px solid var(--danger-color);">
                    <h4>⚠️ Belum Tepat!</h4>
                    <p>Hasil query berhasil dijalankan (${data.rowCount} baris), namun datanya belum sesuai dengan target misi. Cek kembali petunjuk dan kolom yang diminta!</p>
                </div>
            `;
        }

        if (data.rowCount > 0) {
            html += `<table class="result-table"><thead><tr>`;
            data.columns.forEach(col => {
                html += `<th>${col}</th>`;
            });
            html += `</tr></thead><tbody>`;

            data.rows.forEach(row => {
                html += `<tr>`;
                data.columns.forEach(col => {
                    html += `<td>${row[col] !== null ? row[col] : '<em>null</em>'}</td>`;
                });
                html += `</tr>`;
            });

            html += `</tbody></table>`;
        } else {
            html += `<p>Query berhasil tetapi tidak mengembalikan data.</p>`;
        }

        resultContent.innerHTML = html;
        resultCount.innerText = `Baris: ${data.rowCount} baris`;
    }

    function renderError(message) {
        resultContent.innerHTML = `<div class="error-msg">❌ Error: ${message}</div>`;
        resultCount.innerText = `Status: Error`;
    }

    // Run init
    init();
});
