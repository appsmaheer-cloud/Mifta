<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SQL Quest - Lensa LMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <!-- Font khusus untuk Editor SQL -->
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    
    <!-- CodeMirror CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/theme/dracula.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/hint/show-hint.min.css">

    <link rel="stylesheet" href="assets/css/tokens.css">
    <link rel="stylesheet" href="assets/css/app.css">
    <link rel="stylesheet" href="assets/css/quest.css">
    <script>
        (function() {
            var theme = localStorage.getItem('lensa_theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
</head>
<body class="quest-body">

    <!-- Header -->
    <header class="quest-header">
        <div class="logo-area">
            <a href="?page=dashboard" class="brand" style="width: auto; margin: 0;">
                <img src="assets/img/logo-full.svg" alt="LensaLaporan" class="logo-light" style="height: 42px;">
                <img src="assets/img/logo-white.svg" alt="LensaLaporan" class="logo-dark" style="height: 42px;">
            </a>
            <div class="header-divider"></div>
            <div>
                <h1>SQL Workspace</h1>
                <small>Modul Interaktif</small>
            </div>
        </div>
        <div class="language-tabs" id="languageTabs">
            <button class="active" data-track="sql">SQL (Database)</button>
            <button data-track="html_css">HTML & CSS (Layout)</button>
            <button data-track="javascript">JavaScript (Form)</button>
            <button data-track="php_dashboard">PHP (Dashboard)</button>
        </div>
        <div class="user-stats">
            <button class="theme-toggle-btn" type="button" data-theme-toggle aria-label="Ganti tema tampilan (Terang / Gelap)" title="Ganti mode tampilan">
                <span class="theme-icon-moon" aria-hidden="true">🌙 Mode Gelap</span>
                <span class="theme-icon-sun" aria-hidden="true">☀️ Mode Terang</span>
            </button>
            <span class="xp-badge" id="xpCounter">⚡ 0 XP</span>
            <span class="role-badge" id="targetRoleBadge">★ Target Role: Junior Data Specialist</span>
        </div>
    </header>

    <!-- Main Grid Workspace -->
    <div class="quest-workspace">
        
        <!-- Left Sidebar (Database schema / Module Navigator) -->
        <aside class="quest-sidebar">
            <div class="sidebar-header">
                <h3 id="sidebarModuleTitle">Enterprise Navigator</h3>
            </div>
            
            <div class="sidebar-dropdown">
                <label id="roleSelectLabel">Pilih Role / Modul:</label>
                <select id="roleSelect">
                    <!-- Populated by JS -->
                </select>
            </div>

            <div class="sidebar-tabs">
                <button class="active" id="tabRole">Daftar Modul</button>
                <button id="tabEpisode">Episode</button>
                <button id="tabCheatsheet">Cheatsheet</button>
            </div>

            <div id="sidebarTablesContainer">
                <div class="hint-box">
                    <p id="sidebarHintTitle">⚡ Petunjuk Modul</p>
                    <small id="sidebarHintDesc">Selesaikan setiap episode untuk mengumpulkan XP dan membuka modul lanjutan.</small>
                </div>
                <!-- Tables / Reference populated by JS -->
                <div id="sidebarSchemaContent"></div>
            </div>

            <div id="sidebarEpisodeContainer" style="display: none;">
                <!-- Episode list populated by JS -->
            </div>

            <div id="sidebarCheatsheetContainer" style="display: none;">
                <!-- Cheatsheet content populated by JS -->
            </div>
        </aside>

        <!-- Right Content Area -->
        <main class="quest-main">
            
            <!-- Story & Mission Panel -->
            <section class="mission-panel">
                <div class="story-box">
                    <div class="story-header">
                        <span class="episode-badge" id="episodeBadge">Episode 1</span>
                        <h3 id="episodeTitle">Petunjuk & Dialog Misi</h3>
                    </div>
                    <div class="dialog-area" id="missionDialog">
                        <!-- Populated by JS -->
                    </div>
                </div>

                <div class="target-box" id="missionTarget">
                    <!-- Populated by JS -->
                </div>
            </section>

            <!-- Bottom Area: Editor & Result -->
            <section class="editor-result-grid">
                
                <!-- Editor Box -->
                <div class="editor-box panel">
                    <div class="editor-toolbar">
                        <span>✨ Bantuan Ketik Cepat:</span>
                        <div class="helper-buttons" id="helperButtons">
                            <!-- Populated dynamically by JS based on active track -->
                            <button class="helper-btn">SELECT</button>
                            <button class="helper-btn">*</button>
                            <button class="helper-btn">FROM</button>
                            <button class="helper-btn">WHERE</button>
                        </div>
                    </div>
                    <div class="editor-header">
                        <span class="tab-title" id="editorTabTitle">[ SQL Worksheet ]*</span>
                        <div class="editor-actions">
                            <button id="btnRun" class="button button-primary">▶ Run & Visual</button>
                            <button id="btnResetCode" class="button button-quiet">↺ Reset</button>
                            <button id="btnHint" class="button button-quiet">❓ Petunjuk</button>
                        </div>
                    </div>
                    <div class="editor-container">
                        <textarea id="sqlInput" class="sql-textarea" spellcheck="false">SELECT * FROM armada_mobil</textarea>
                    </div>
                </div>

                <!-- Result Box -->
                <div class="result-box panel">
                    <div class="result-header">
                        <div class="result-tabs">
                            <button class="active" id="btnTabResultVisual">📊 1. Hasil Visual</button>
                            <button id="btnTabResultRaw">⚡ 2. Raw / Log</button>
                        </div>
                        <div class="result-meta" style="display: flex; gap: 1rem; align-items: center;">
                            <span id="resultCount">Status: Siap</span>
                            <button id="btnNextEpisode" class="button button-primary" style="display: none; background-color: var(--primary-color);">Lanjut Episode Berikutnya ➡️</button>
                        </div>
                    </div>
                    
                    <!-- Mode 1: Table Result (SQL) -->
                    <div class="result-content" id="resultContent">
                        <div class="empty-state">
                            <p>Klik "Run & Visual" untuk menjalankan kode dan melihat hasil tampilan.</p>
                        </div>
                    </div>

                    <!-- Mode 2: Live Render Sandbox (HTML, CSS, JS, Dashboard) -->
                    <div id="liveRenderSandbox" style="display: none; width: 100%; height: 100%; min-height: 220px; background: var(--bg-surface, #ffffff); padding: 16px; border-radius: 6px; overflow: auto; box-sizing: border-box;">
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- CodeMirror Core JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/hint/show-hint.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/hint/sql-hint.min.js"></script>

    <!-- CodeMirror Modes: SQL, XML, HTML, CSS, JS, PHP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/sql/sql.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/xml/xml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/javascript/javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/css/css.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/htmlmixed/htmlmixed.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/clike/clike.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/php/php.min.js"></script>

    <!-- Scripts -->
    <script src="assets/js/app.js"></script>
    <script src="assets/js/quest_data.js"></script>
    <script src="assets/js/quest.js"></script>
</body>
</html>
