<section class="page-heading">
    <div>
        <p class="eyebrow">LENSA VISUAL STUDIO · ALA RAWGRAPHS</p>
        <h2>Mengerti Visual dari Data Anda</h2>
        <p>Tempel atau unggah file CSV (termasuk Dataset Trial per jabatan), pilih tipe grafik, petakan kolom, dan pelajari kapan visual tersebut tepat dipakai untuk pimpinan.</p>
    </div>
    <a class="button button-quiet" href="<?= page_url('landing') ?>#roadmap-section">← Roadmap Data Analyst</a>
</section>

<section class="panel" style="margin-bottom: 20px;">
    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; margin-bottom:12px;">
        <strong style="font-size:14px;">1. Pilih Sumber Data (CSV / TSV)</strong>
        <div style="display:flex; flex-wrap:wrap; gap:8px;">
            <button type="button" class="button button-quiet" style="padding:5px 10px;font-size:12px;" data-sample="agro">Contoh Pabrik</button>
            <button type="button" class="button button-quiet" style="padding:5px 10px;font-size:12px;" data-sample="retail">Contoh Retail</button>
            <button type="button" class="button button-quiet" style="padding:5px 10px;font-size:12px;" data-sample="hrga">Contoh HRGA</button>
            <button type="button" class="button button-quiet" style="padding:5px 10px;font-size:12px;" data-sample="finance">Contoh Finance</button>
            <label class="button button-secondary" style="padding:5px 10px;font-size:12px;cursor:pointer;">
                Upload .CSV
                <input type="file" id="vs-file" accept=".csv,.tsv,.txt" style="display:none;">
            </label>
        </div>
    </div>
    <textarea id="vs-csv" rows="6" style="width:100%; font-family:var(--font-mono); font-size:12.5px; padding:12px; border:1px solid var(--border-subtle); border-radius:8px; background:var(--bg-surface-soft); color:var(--text-primary);"></textarea>
</section>

<section class="panel" style="margin-bottom: 20px;">
    <strong style="display:block; font-size:14px; margin-bottom:12px;">2. Pilih Tipe Grafik &amp; Pemetaan Kolom</strong>
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:14px;">
        <div>
            <label for="vs-chart" style="display:block;font-size:12px;color:var(--text-muted);margin-bottom:4px;">Tipe Grafik</label>
            <select id="vs-chart" style="width:100%;padding:8px 10px;border:1px solid var(--border-subtle);border-radius:8px;background:var(--bg-surface);color:var(--text-primary);">
                <option value="bar">Bar Chart (Perbandingan)</option>
                <option value="hbar">Horizontal Bar (Ranking)</option>
                <option value="line">Line Chart (Tren Waktu)</option>
                <option value="donut">Donut Chart (Komposisi)</option>
                <option value="scatter">Scatter Plot (Korelasi)</option>
            </select>
        </div>
        <div>
            <label for="vs-x" style="display:block;font-size:12px;color:var(--text-muted);margin-bottom:4px;">Kolom Label / Sumbu X</label>
            <select id="vs-x" style="width:100%;padding:8px 10px;border:1px solid var(--border-subtle);border-radius:8px;background:var(--bg-surface);color:var(--text-primary);"></select>
        </div>
        <div>
            <label for="vs-y" style="display:block;font-size:12px;color:var(--text-muted);margin-bottom:4px;">Kolom Nilai / Sumbu Y</label>
            <select id="vs-y" style="width:100%;padding:8px 10px;border:1px solid var(--border-subtle);border-radius:8px;background:var(--bg-surface);color:var(--text-primary);"></select>
        </div>
        <div>
            <label for="vs-agg" style="display:block;font-size:12px;color:var(--text-muted);margin-bottom:4px;">Agregasi</label>
            <select id="vs-agg" style="width:100%;padding:8px 10px;border:1px solid var(--border-subtle);border-radius:8px;background:var(--bg-surface);color:var(--text-primary);">
                <option value="sum">SUM (Jumlah Total)</option>
                <option value="avg">AVG (Rata-rata)</option>
                <option value="count">COUNT (Jumlah Baris)</option>
            </select>
        </div>
    </div>
</section>

<section class="panel" style="margin-bottom: 20px;">
    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; margin-bottom:12px;">
        <strong style="font-size:14px;">3. Hasil Visualisasi &amp; Catatan Kacamata User</strong>
        <div style="display:flex; gap:8px;">
            <button type="button" id="vs-dl-svg" class="button button-quiet" style="padding:5px 12px;font-size:12px;">Download SVG</button>
            <button type="button" id="vs-dl-png" class="button button-primary" style="padding:5px 12px;font-size:12px;">Download PNG</button>
        </div>
    </div>
    <div id="vs-stage" style="width:100%; overflow-x:auto; border:1px solid var(--border-subtle); border-radius:10px; background:#ffffff; padding:16px; min-height:360px; display:flex; align-items:center; justify-content:center;"></div>
    <div id="vs-insight" style="margin-top:14px; padding:12px 14px; border-radius:8px; border-left:3px solid #0284c7; background:var(--bg-surface-muted); font-size:13.5px; line-height:1.6;"></div>
</section>

<section class="panel">
    <strong style="display:block; font-size:14px; margin-bottom:8px;">Lanjut ke BI Tools (Tahap 4)</strong>
    <p style="font-size:13.5px; color:var(--text-secondary); margin:0 0 12px;">Setelah paham cara membaca data dan memilih grafik di sini, lanjutkan ke tools industri:</p>
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:12px;">
        <div style="padding:12px; border:1px solid var(--border-subtle); border-radius:8px;">
            <strong>Power BI</strong>
            <p style="margin:4px 0 0; font-size:12.5px; color:var(--text-muted);">Terbaik untuk perusahaan pengguna Excel &amp; Microsoft 365. Kuat di Power Query &amp; DAX.</p>
        </div>
        <div style="padding:12px; border:1px solid var(--border-subtle); border-radius:8px;">
            <strong>Tableau</strong>
            <p style="margin:4px 0 0; font-size:12.5px; color:var(--text-muted);">Unggul untuk eksplorasi visual interaktif mendalam &amp; storytelling data skala besar.</p>
        </div>
        <div style="padding:12px; border:1px solid var(--border-subtle); border-radius:8px;">
            <strong>Looker Studio</strong>
            <p style="margin:4px 0 0; font-size:12.5px; color:var(--text-muted);">Gratis &amp; cepat untuk laporan berbasis Google Sheets, web, dan tim marketing.</p>
        </div>
    </div>
</section>

<script>
(function () {
    var SAMPLES = {
        agro: "tanggal,shift,unit_mesin,tonase_masuk,hasil_produksi,jam_downtime\n2026-12-01,Shift 1,Gilingan-A,1250,118.5,0.5\n2026-12-01,Shift 2,Gilingan-A,1180,104.2,2.0\n2026-12-02,Shift 1,Gilingan-B,1300,126.1,0.0\n2026-12-02,Shift 2,Gilingan-B,980,85.0,3.5\n2026-12-03,Shift 1,Gilingan-A,1275,121.0,0.5",
        retail: "cabang,kategori_sku,qty_terjual,omzet,hpp\nJakarta,Elektronik,4,12000000,8800000\nBandung,Kebutuhan,25,2500000,1750000\nSurabaya,Elektronik,2,6400000,4900000\nJakarta,Kebutuhan,40,4000000,2800000\nBandung,Elektronik,5,15500000,11400000",
        hrga: "departemen,jenis_layanan,sla_jam,biaya_operasional\nProduksi,Permintaan ATK,4,450000\nKeuangan,Ruang Meeting,1,0\nLogistik,Mobil Dinas,8,650000\nIT,E-DOC Kirim,2,120000\nProduksi,Mobil Dinas,14,900000",
        finance: "cost_center,anggaran,realisasi,selisih_pct\nProduksi,500000000,472000000,-5.6\nHRGA,120000000,131000000,9.2\nMarketing,200000000,185000000,-7.5\nIT,95000000,94500000,-0.5\nLogistik,180000000,201000000,11.7"
    };
    var COLORS = ['#0284c7', '#059669', '#6366f1', '#d97706', '#e11d48', '#0891b2', '#475569'];
    var NOTES = {
        bar: '<strong>Bar Chart:</strong> Paling aman untuk membandingkan angka antar kategori (cabang, mesin, departemen). Pastikan sumbu Y selalu mulai dari 0 agar perbedaan tidak menipu pembaca.',
        hbar: '<strong>Horizontal Bar:</strong> Ideal untuk ranking (tertinggi ke terendah) atau saat nama label kategori cukup panjang sehingga tetap nyaman dibaca tanpa miring.',
        line: '<strong>Line Chart:</strong> Gunakan khusus untuk menunjukkan tren/perubahan dari waktu ke waktu (harian, bulanan, tahunan). Hindari memakai Line Chart untuk kategori acak tanpa urutan waktu.',
        donut: '<strong>Donut Chart:</strong> Tepat untuk melihat proporsi/komposisi bagian terhadap total (maksimal 5–6 kategori). Jika kategori terlalu banyak, lebih baik gunakan Horizontal Bar.',
        scatter: '<strong>Scatter Plot:</strong> Terbaik untuk melihat hubungan/korelasi antara 2 kolom angka (misalnya jam downtime vs hasil produksi, atau anggaran vs realisasi).'
    };

    var csvEl = document.getElementById('vs-csv');
    var chartEl = document.getElementById('vs-chart');
    var xEl = document.getElementById('vs-x');
    var yEl = document.getElementById('vs-y');
    var aggEl = document.getElementById('vs-agg');
    var stage = document.getElementById('vs-stage');
    var insight = document.getElementById('vs-insight');
    var parsed = { headers: [], rows: [] };

    function parseCsv(text) {
        var lines = text.trim().split(/\r?\n/).filter(function (l) { return l.trim() !== ''; });
        if (lines.length < 2) return { headers: [], rows: [] };
        var delim = lines[0].indexOf('\t') !== -1 ? '\t' : ',';
        var headers = lines[0].split(delim).map(function (h) { return h.trim().replace(/^"|"$/g, ''); });
        var rows = lines.slice(1).map(function (line) {
            return line.split(delim).map(function (v) { return v.trim().replace(/^"|"$/g, ''); });
        });
        return { headers: headers, rows: rows };
    }

    function populateCols() {
        parsed = parseCsv(csvEl.value);
        xEl.innerHTML = '';
        yEl.innerHTML = '';
        parsed.headers.forEach(function (h, i) {
            var o1 = document.createElement('option'); o1.value = i; o1.textContent = h; xEl.appendChild(o1);
            var o2 = document.createElement('option'); o2.value = i; o2.textContent = h; yEl.appendChild(o2);
        });
        if (parsed.headers.length > 1) {
            // Pilih kolom numerik pertama untuk Y secara otomatis
            for (var c = parsed.headers.length - 1; c >= 0; c--) {
                var num = parseFloat(parsed.rows[0] && parsed.rows[0][c]);
                if (!isNaN(num)) { yEl.value = String(c); break; }
            }
        }
        renderChart();
    }

    function aggregate() {
        var xi = parseInt(xEl.value || '0', 10);
        var yi = parseInt(yEl.value || '0', 10);
        var agg = aggEl.value;
        var map = {};
        var order = [];
        parsed.rows.forEach(function (r) {
            var k = r[xi] || '(kosong)';
            var v = parseFloat(r[yi]);
            if (isNaN(v)) v = 0;
            if (!map[k]) { map[k] = { sum: 0, count: 0 }; order.push(k); }
            map[k].sum += v;
            map[k].count += 1;
        });
        return order.map(function (k) {
            var val = agg === 'count' ? map[k].count : (agg === 'avg' ? map[k].sum / map[k].count : map[k].sum);
            return { label: k, value: Math.round(val * 100) / 100 };
        });
    }

    function fmtNum(n) {
        return Number(n).toLocaleString('id-ID', { maximumFractionDigits: 2 });
    }

    function escXml(s) {
        return String(s).replace(/[&<>"']/g, function (m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
        });
    }

    function renderChart() {
        var type = chartEl.value;
        insight.innerHTML = NOTES[type] || '';
        if (!parsed.headers.length || !parsed.rows.length) {
            stage.innerHTML = '<div style="color:#64748b;font-size:13px;">Tempel minimal 2 baris data CSV (header + isi data).</div>';
            return;
        }
        var W = 760, H = 340, padL = 70, padR = 30, padT = 32, padB = 56;
        var svg = '';

        if (type === 'scatter') {
            var xi = parseInt(xEl.value || '0', 10), yi = parseInt(yEl.value || '0', 10);
            var pts = parsed.rows.map(function (r) { return { x: parseFloat(r[xi]) || 0, y: parseFloat(r[yi]) || 0, l: r[0] || '' }; });
            var maxX = Math.max.apply(null, pts.map(function (p) { return p.x; }).concat([1]));
            var maxY = Math.max.apply(null, pts.map(function (p) { return p.y; }).concat([1]));
            var pw = W - padL - padR, ph = H - padT - padB;
            svg += '<line x1="' + padL + '" y1="' + (H - padB) + '" x2="' + (W - padR) + '" y2="' + (H - padB) + '" stroke="#cbd5e1"/>';
            svg += '<line x1="' + padL + '" y1="' + padT + '" x2="' + padL + '" y2="' + (H - padB) + '" stroke="#cbd5e1"/>';
            pts.forEach(function (p, i) {
                var cx = padL + (p.x / maxX) * pw;
                var cy = (H - padB) - (p.y / maxY) * ph;
                svg += '<circle cx="' + cx + '" cy="' + cy + '" r="7" fill="' + COLORS[i % COLORS.length] + '" opacity="0.85"><title>' + escXml(p.l + ': (' + fmtNum(p.x) + ', ' + fmtNum(p.y) + ')') + '</title></circle>';
            });
            svg += '<text x="' + (W / 2) + '" y="' + (H - 14) + '" text-anchor="middle" font-size="12" fill="#334155">' + escXml(parsed.headers[xi]) + '</text>';
            svg += '<text x="18" y="' + (H / 2) + '" text-anchor="middle" font-size="12" fill="#334155" transform="rotate(-90 18 ' + (H / 2) + ')">' + escXml(parsed.headers[yi]) + '</text>';
        } else {
            var data = aggregate();
            var maxV = Math.max.apply(null, data.map(function (d) { return d.value; }).concat([1]));
            if (type === 'bar') {
                var pw = W - padL - padR, ph = H - padT - padB;
                var bw = Math.min(64, (pw / data.length) * 0.65);
                var step = pw / data.length;
                svg += '<line x1="' + padL + '" y1="' + (H - padB) + '" x2="' + (W - padR) + '" y2="' + (H - padB) + '" stroke="#cbd5e1"/>';
                data.forEach(function (d, i) {
                    var bh = Math.max(2, (d.value / maxV) * ph);
                    var x = padL + i * step + (step - bw) / 2;
                    var y = (H - padB) - bh;
                    svg += '<rect x="' + x + '" y="' + y + '" width="' + bw + '" height="' + bh + '" rx="4" fill="' + COLORS[i % COLORS.length] + '"/>';
                    svg += '<text x="' + (x + bw / 2) + '" y="' + (y - 6) + '" text-anchor="middle" font-size="11" fill="#0f172a">' + fmtNum(d.value) + '</text>';
                    svg += '<text x="' + (x + bw / 2) + '" y="' + (H - padB + 18) + '" text-anchor="middle" font-size="11" fill="#475569">' + escXml(d.label.slice(0, 14)) + '</text>';
                });
            } else if (type === 'hbar') {
                data.sort(function (a, b) { return b.value - a.value; });
                var hPadL = 135, pw = W - hPadL - 80, rowH = Math.min(44, (H - 40) / data.length);
                data.forEach(function (d, i) {
                    var bw = Math.max(3, (d.value / maxV) * pw);
                    var y = 24 + i * rowH;
                    svg += '<text x="' + (hPadL - 10) + '" y="' + (y + rowH * 0.55) + '" text-anchor="end" font-size="12" fill="#334155">' + escXml(d.label.slice(0, 18)) + '</text>';
                    svg += '<rect x="' + hPadL + '" y="' + (y + 6) + '" width="' + bw + '" height="' + Math.max(12, rowH - 14) + '" rx="4" fill="' + COLORS[i % COLORS.length] + '"/>';
                    svg += '<text x="' + (hPadL + bw + 8) + '" y="' + (y + rowH * 0.55) + '" font-size="11" fill="#0f172a">' + fmtNum(d.value) + '</text>';
                });
            } else if (type === 'line') {
                var pw = W - padL - padR, ph = H - padT - padB;
                var ptsStr = data.map(function (d, i) {
                    var x = padL + (data.length === 1 ? pw / 2 : (i / (data.length - 1)) * pw);
                    var y = (H - padB) - (d.value / maxV) * ph;
                    return x + ',' + y;
                }).join(' ');
                svg += '<line x1="' + padL + '" y1="' + (H - padB) + '" x2="' + (W - padR) + '" y2="' + (H - padB) + '" stroke="#cbd5e1"/>';
                svg += '<polyline fill="none" stroke="#0284c7" stroke-width="3" points="' + ptsStr + '"/>';
                data.forEach(function (d, i) {
                    var x = padL + (data.length === 1 ? pw / 2 : (i / (data.length - 1)) * pw);
                    var y = (H - padB) - (d.value / maxV) * ph;
                    svg += '<circle cx="' + x + '" cy="' + y + '" r="5" fill="#0284c7"/>';
                    svg += '<text x="' + x + '" y="' + (y - 10) + '" text-anchor="middle" font-size="11" fill="#0f172a">' + fmtNum(d.value) + '</text>';
                    svg += '<text x="' + x + '" y="' + (H - padB + 18) + '" text-anchor="middle" font-size="11" fill="#475569">' + escXml(d.label.slice(0, 12)) + '</text>';
                });
            } else if (type === 'donut') {
                var total = data.reduce(function (s, d) { return s + Math.max(0, d.value); }, 0) || 1;
                var cx = 210, cy = 170, r = 105, circ = 2 * Math.PI * r, offset = 0;
                data.forEach(function (d, i) {
                    var val = Math.max(0, d.value);
                    var seg = (val / total) * circ;
                    svg += '<circle cx="' + cx + '" cy="' + cy + '" r="' + r + '" fill="none" stroke="' + COLORS[i % COLORS.length] + '" stroke-width="38" stroke-dasharray="' + seg + ' ' + circ + '" stroke-dashoffset="' + (-offset) + '" transform="rotate(-90 ' + cx + ' ' + cy + ')"/>';
                    offset += seg;
                    var ly = 64 + i * 24;
                    if (ly < H - 16) {
                        var pct = Math.round((val / total) * 1000) / 10;
                        svg += '<rect x="370" y="' + (ly - 10) + '" width="12" height="12" rx="2" fill="' + COLORS[i % COLORS.length] + '"/>';
                        svg += '<text x="390" y="' + ly + '" font-size="12" fill="#334155">' + escXml(d.label.slice(0, 22)) + ' (' + pct + '%)</text>';
                    }
                });
                svg += '<text x="' + cx + '" y="' + (cy + 5) + '" text-anchor="middle" font-size="14" font-weight="600" fill="#0f172a">' + fmtNum(total) + '</text>';
            }
        }

        stage.innerHTML = '<svg id="vs-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + W + ' ' + H + '" width="' + W + '" height="' + H + '" style="max-width:100%;height:auto;font-family:Segoe UI Light,Segoe UI,sans-serif;background:#ffffff">' + svg + '</svg>';
    }

    document.querySelectorAll('[data-sample]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            csvEl.value = SAMPLES[btn.getAttribute('data-sample')];
            populateCols();
        });
    });
    document.getElementById('vs-file').addEventListener('change', function (e) {
        var f = e.target.files && e.target.files[0];
        if (!f) return;
        var reader = new FileReader();
        reader.onload = function () { csvEl.value = String(reader.result || ''); populateCols(); };
        reader.readAsText(f);
    });
    csvEl.addEventListener('input', populateCols);
    [chartEl, xEl, yEl, aggEl].forEach(function (el) { el.addEventListener('change', renderChart); });

    document.getElementById('vs-dl-svg').addEventListener('click', function () {
        var el = document.getElementById('vs-svg');
        if (!el) return;
        var blob = new Blob([el.outerHTML], { type: 'image/svg+xml;charset=utf-8' });
        var a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'LensaVisual.svg'; a.click();
    });
    document.getElementById('vs-dl-png').addEventListener('click', function () {
        var el = document.getElementById('vs-svg');
        if (!el) return;
        var img = new Image();
        var blob = new Blob([el.outerHTML], { type: 'image/svg+xml;charset=utf-8' });
        var url = URL.createObjectURL(blob);
        img.onload = function () {
            var c = document.createElement('canvas'); c.width = 1520; c.height = 680;
            var ctx = c.getContext('2d'); ctx.fillStyle = '#ffffff'; ctx.fillRect(0, 0, c.width, c.height);
            ctx.drawImage(img, 0, 0, c.width, c.height); URL.revokeObjectURL(url);
            var a = document.createElement('a'); a.href = c.toDataURL('image/png'); a.download = 'LensaVisual.png'; a.click();
        };
        img.src = url;
    });

    csvEl.value = SAMPLES.agro;
    populateCols();
})();
</script>
