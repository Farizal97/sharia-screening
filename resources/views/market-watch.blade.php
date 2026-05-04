<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Market Watch - HISSA Syariah</title>
    <style>
        /* CSS INTERNAL - TERIMA BERES & ANTI POLOS */
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f8fafc; margin: 0; color: #1e293b; overflow-x: hidden; }
        
        /* NAVBAR */
        nav { background: white; padding: 0 40px; height: 80px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
        .logo { display: flex; align-items: center; gap: 12px; text-decoration: none; color: #1e293b; font-weight: 800; font-size: 22px; }
        .logo-box { background: #059669; color: white; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        
        .nav-links { display: flex; gap: 30px; align-items: center; }
        .nav-item { text-decoration: none; color: #64748b; font-weight: 600; font-size: 15px; position: relative; padding: 10px 0; cursor: pointer; transition: 0.3s; }
        .nav-item:hover { color: #059669; }
        .nav-item.active { color: #059669; }
        .nav-item.active::after { content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 3px; background: #059669; border-radius: 10px; }

        .btn-daftar { background: #059669; color: white !important; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.3s; border: none; cursor: pointer; text-align: center; }
        .btn-daftar:hover { background: #047857; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(5, 150, 105, 0.3); }

        /* HAMBURGER */
        .mobile-toggle { cursor: pointer; display: none; flex-direction: column; gap: 5px; }
        .bar { width: 25px; height: 3px; background: #1e293b; border-radius: 5px; }

        /* CONTENT */
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; min-height: 60vh; }
        h1 { font-size: 36px; font-weight: 800; margin-bottom: 10px; }
        .search-box { width: 100%; max-width: 450px; padding: 15px; border: 2px solid #e2e8f0; border-radius: 15px; font-size: 16px; outline: none; margin-bottom: 35px; background: white; }
        .search-box:focus { border-color: #059669; }

        /* TABLES */
        .card-table { background: white; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #f1f5f9; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #f8fafc; padding: 20px; color: #94a3b8; font-size: 12px; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; }
        td { padding: 20px; border-bottom: 1px solid #f1f5f9; font-weight: 600; }
        .text-up { color: #059669; background: #ecfdf5; padding: 6px 12px; border-radius: 8px; font-weight: bold; }
        .text-down { color: #dc2626; background: #fef2f2; padding: 6px 12px; border-radius: 8px; font-weight: bold; }

        /* FOOTER */
        footer { background: white; border-top: 1px solid #e2e8f0; padding: 40px 0; margin-top: 60px; }
        .footer-grid { max-width: 1000px; margin: auto; padding: 0 20px; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 30px; }

        /* RESPONSIVE LOGIC */
        @media (max-width: 768px) {
            nav { padding: 0 20px; }
            .mobile-toggle { display: flex; }
            .desktop-only { display: none !important; }
            .nav-links { display: none; position: absolute; top: 80px; left: 0; width: 100%; background: white; flex-direction: column; padding: 20px 0; gap: 10px; box-shadow: 0 10px 15px rgba(0,0,0,0.05); }
            .nav-links.show { display: flex; }
            .nav-item { padding: 15px 40px; width: 100%; box-sizing: border-box; }
            .nav-item.active::after { display: none; }
            .btn-daftar.mobile-only { display: block; margin: 10px 40px; }
            .mobile-card { background: white; margin-bottom: 15px; padding: 20px; border-radius: 18px; border: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; border-left: 6px solid #ccc; }
        }
        @media (min-width: 769px) { .mobile-view { display: none !important; } .mobile-only { display: none; } }
    </style>
</head>
<body>

    <nav>
        <a href="{{ url('/') }}" class="logo">
            <div class="logo-box">H</div>
            <span>HISSA</span>
        </a>
        <div class="mobile-toggle" onclick="toggleMenu()">
            <div class="bar"></div><div class="bar"></div><div class="bar"></div>
        </div>
        <div class="nav-links" id="navMenu">
            <span class="nav-item active" onclick="moveLine(this)">Beranda</span>
            <span class="nav-item" onclick="moveLine(this)">Market Watch</span>
            <a href="{{ url('/api/sharia-stocks') }}" target="_blank" class="nav-item" style="text-decoration:none">API Screening</a>
            <a href="#" class="btn-daftar mobile-only">Daftar Gratis</a>
        </div>
        <a href="#" class="btn-daftar desktop-only">Daftar Gratis</a>
    </nav>

    <div class="container">
        <h1>Pantau Saham <span style="color: #059669;">Syariah</span> Real-time</h1>
        <p style="color: #64748b; margin-bottom: 35px; font-weight: 500;">Daftar harga emiten syariah dengan update otomatis.</p>
        <input type="text" id="searchInput" class="search-box" placeholder="Cari Kode atau Nama Emiten...">

        <!-- Desktop View -->
        <div class="card-table desktop-only">
            <table>
                <thead>
                    <tr><th>Kode</th><th>Perusahaan</th><th style="text-align: right;">Harga (IDR)</th><th style="text-align: right;">Perubahan (%)</th></tr>
                </thead>
                <tbody id="tableBody"></tbody>
            </table>
        </div>

        <!-- Mobile View -->
        <div id="gridBody" class="mobile-view"></div>
    </div>

    <footer>
        <div class="footer-grid">
            <div style="flex: 1; min-width: 250px;">
                <div class="logo" style="margin-bottom: 15px;"><div class="logo-box" style="width:30px;height:30px;font-size:16px;">H</div><span>HISSA</span></div>
                <p style="color: #64748b; font-size: 14px; line-height: 1.6;">Solusi cerdas pemantauan saham syariah sesuai syariat Islam.</p>
            </div>
            <div style="width: 100%; text-align: center; margin-top: 40px; color: #94a3b8; font-size: 13px;">
                &copy; 2026 HISSA Syariah. Final Submission Full Stack Developer. - Farizal Hendra Putra Kusuma
            </div>
        </div>
    </footer>

    <script>
        let stocks = [];

        function toggleMenu() { document.getElementById('navMenu').classList.toggle('show'); }

        function moveLine(element) {
            document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
            element.classList.add('active');
            if(window.innerWidth <= 768) toggleMenu();
        }

        async function loadData() {
            try {
                const res = await fetch('/data/stocks.json');
                stocks = await res.json();
                render(stocks);
            } catch (e) { console.error("Gagal load JSON"); }
        }

        function render(data) {
            const table = document.getElementById('tableBody');
            const grid = document.getElementById('gridBody');
            table.innerHTML = ''; grid.innerHTML = '';

            data.forEach(s => {
                const isUp = s.change >= 0;
                const statusClass = isUp ? 'text-up' : 'text-down';
                const sign = isUp ? '+' : '';

                table.innerHTML += `
                    <tr class="desktop-only">
                        <td style="font-weight: 800; color:#059669">${s.ticker}</td>
                        <td style="color: #475569;">${s.name}</td>
                        <td style="text-align: right; font-family: monospace;">${s.price.toLocaleString('id-ID')}</td>
                        <td style="text-align: right;"><span class="${statusClass}">${sign}${s.change}%</span></td>
                    </tr>`;

                grid.innerHTML += `
                    <div class="mobile-card" style="border-left-color: ${isUp ? '#059669' : '#dc2626'}">
                        <div><div style="font-weight: 800;">${s.ticker}</div><small style="color: #94a3b8;">${s.name}</small></div>
                        <div style="text-align: right;"><div style="font-weight: bold;">${s.price.toLocaleString('id-ID')}</div><div class="${statusClass}" style="margin-top: 5px; font-size: 11px;">${sign}${s.change}%</div></div>
                    </div>`;
            });
        }

        document.getElementById('searchInput').addEventListener('input', (e) => {
            const val = e.target.value.toLowerCase();
            render(stocks.filter(s => s.ticker.toLowerCase().includes(val) || s.name.toLowerCase().includes(val)));
        });

        loadData();
    </script>
</body>
</html>
