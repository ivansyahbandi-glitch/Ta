<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SI-GIZI — Sistem Informasi Monitoring Gizi Siswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter',sans-serif; }
        html { scroll-behavior:smooth; }

        /* === NAVBAR === */
        .navbar { position:fixed; top:0; width:100%; padding:18px 40px; display:flex; justify-content:space-between; align-items:center; z-index:100; transition:all .3s; }
        .navbar.scrolled { background:rgba(26,35,126,.95); backdrop-filter:blur(10px); box-shadow:0 2px 20px rgba(0,0,0,.2); padding:12px 40px; }
        .nav-logo { color:#fff; font-size:1.4rem; font-weight:800; text-decoration:none; display:flex; align-items:center; gap:8px; }
        .nav-logo i { font-size:1.6rem; }
        .nav-links { display:flex; gap:28px; align-items:center; }
        .nav-links a { color:rgba(255,255,255,.85); text-decoration:none; font-size:.9rem; font-weight:500; transition:color .3s; }
        .nav-links a:hover { color:#fff; }
        .btn-login-nav { background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.3); padding:8px 24px; border-radius:8px; color:#fff !important; font-weight:600; transition:all .3s; }
        .btn-login-nav:hover { background:rgba(255,255,255,.25); }

        /* === HERO === */
        .hero { min-height:100vh; background:linear-gradient(135deg,#0d1547 0%,#1a237e 30%,#283593 60%,#3f51b5 100%); display:flex; align-items:center; padding:120px 60px 80px; position:relative; overflow:hidden; }
        .hero::before { content:''; position:absolute; width:500px; height:500px; background:radial-gradient(circle,rgba(92,107,192,.3),transparent 70%); top:-100px; right:-100px; border-radius:50%; }
        .hero::after { content:''; position:absolute; width:400px; height:400px; background:radial-gradient(circle,rgba(63,81,181,.2),transparent 70%); bottom:-50px; left:-50px; border-radius:50%; }
        .hero-content { max-width:600px; color:#fff; z-index:2; }
        .hero-badge { display:inline-block; background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2); padding:6px 16px; border-radius:20px; font-size:.8rem; font-weight:500; margin-bottom:20px; }
        .hero h1 { font-size:3rem; font-weight:800; line-height:1.2; margin-bottom:16px; }
        .hero h1 span { background:linear-gradient(90deg,#7986cb,#9fa8da); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
        .hero p { font-size:1.1rem; opacity:.85; line-height:1.7; margin-bottom:32px; }
        .hero-buttons { display:flex; gap:12px; }
        .btn-hero { padding:14px 32px; border-radius:10px; font-weight:600; font-size:1rem; text-decoration:none; transition:all .3s; display:inline-flex; align-items:center; gap:8px; }
        .btn-hero-primary { background:#fff; color:#1a237e; }
        .btn-hero-primary:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(255,255,255,.3); }
        .btn-hero-outline { border:2px solid rgba(255,255,255,.4); color:#fff; background:transparent; }
        .btn-hero-outline:hover { border-color:#fff; background:rgba(255,255,255,.1); }
        .hero-stats { z-index:2; display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-left:80px; }
        .stat-card { background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.12); border-radius:16px; padding:28px; backdrop-filter:blur(10px); text-align:center; }
        .stat-card .stat-icon { font-size:2rem; margin-bottom:10px; }
        .stat-card h3 { color:#fff; font-size:1.6rem; font-weight:700; }
        .stat-card p { color:rgba(255,255,255,.7); font-size:.85rem; margin-top:4px; }

        /* === SECTIONS === */
        section { padding:80px 60px; }
        .section-title { text-align:center; margin-bottom:50px; }
        .section-title h2 { font-size:2.2rem; font-weight:800; color:#1a237e; margin-bottom:12px; }
        .section-title p { color:#666; font-size:1.05rem; max-width:600px; margin:0 auto; }
        .section-title .line { width:60px; height:4px; background:linear-gradient(90deg,#1a237e,#5c6bc0); border-radius:2px; margin:16px auto 0; }

        /* === FITUR === */
        .features-bg { background:#f8f9ff; }
        .features-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:24px; }
        .feature-card { background:#fff; border-radius:16px; padding:30px 24px; box-shadow:0 4px 20px rgba(0,0,0,.06); transition:all .3s; border:1px solid #eef; text-align:center; }
        .feature-card:hover { transform:translateY(-6px); box-shadow:0 12px 35px rgba(26,35,126,.12); }
        .feature-icon { width:60px; height:60px; border-radius:14px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:1.5rem; }
        .feature-card h4 { font-size:1rem; font-weight:700; color:#1a237e; margin-bottom:8px; }
        .feature-card p { font-size:.85rem; color:#666; line-height:1.6; }

        /* === PANDUAN ROLE === */
        .role-tabs { display:flex; justify-content:center; gap:12px; margin-bottom:36px; flex-wrap:wrap; }
        .role-tab { padding:12px 28px; border-radius:10px; border:2px solid #e0e0e0; background:#fff; font-weight:600; font-size:.95rem; cursor:pointer; transition:all .3s; color:#555; }
        .role-tab.active { background:linear-gradient(135deg,#1a237e,#3949ab); color:#fff; border-color:transparent; box-shadow:0 4px 15px rgba(26,35,126,.3); }
        .role-tab:hover:not(.active) { border-color:#1a237e; color:#1a237e; }
        .role-content { display:none; }
        .role-content.active { display:block; }
        .steps-scroll { display:flex; gap:20px; overflow-x:auto; padding:10px 0 20px; scroll-snap-type:x mandatory; }
        .steps-scroll::-webkit-scrollbar { height:6px; }
        .steps-scroll::-webkit-scrollbar-track { background:#f0f0f0; border-radius:3px; }
        .steps-scroll::-webkit-scrollbar-thumb { background:linear-gradient(90deg,#1a237e,#5c6bc0); border-radius:3px; }
        .step-card { min-width:280px; max-width:300px; background:#fff; border-radius:14px; padding:28px; box-shadow:0 4px 16px rgba(0,0,0,.07); border:1px solid #eef; scroll-snap-align:start; flex-shrink:0; }
        .step-num { width:36px; height:36px; background:linear-gradient(135deg,#1a237e,#3949ab); color:#fff; border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.9rem; margin-bottom:14px; }
        .step-card h5 { font-size:.95rem; font-weight:700; color:#1a237e; margin-bottom:8px; }
        .step-card p { font-size:.83rem; color:#666; line-height:1.6; }

        /* === CTA === */
        .cta { background:linear-gradient(135deg,#1a237e,#3949ab); text-align:center; padding:70px 40px; }
        .cta h2 { color:#fff; font-size:2rem; font-weight:700; margin-bottom:12px; }
        .cta p { color:rgba(255,255,255,.8); margin-bottom:28px; font-size:1.05rem; }
        .btn-cta { background:#fff; color:#1a237e; padding:14px 40px; border-radius:10px; font-weight:700; font-size:1rem; text-decoration:none; transition:all .3s; display:inline-flex; align-items:center; gap:8px; }
        .btn-cta:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(0,0,0,.3); }

        /* === FOOTER === */
        footer { background:#0d1547; color:rgba(255,255,255,.6); text-align:center; padding:24px; font-size:.85rem; }

        @media(max-width:900px) {
            .hero { flex-direction:column; padding:120px 24px 60px; }
            .hero-stats { margin-left:0; margin-top:40px; }
            .features-grid { grid-template-columns:repeat(2,1fr); }
            section { padding:60px 24px; }
        }
        @media(max-width:600px) {
            .hero h1 { font-size:2rem; }
            .features-grid { grid-template-columns:1fr; }
            .hero-stats { grid-template-columns:1fr 1fr; gap:12px; }
            .nav-links a:not(.btn-login-nav) { display:none; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <a class="nav-logo" href="#"><i class="bi bi-heart-pulse"></i> SI-GIZI</a>
    <div class="nav-links">
        <a href="#fitur">Fitur</a>
        <a href="#panduan">Panduan</a>
        <a href="{{ route('login') }}" class="btn-login-nav"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero" id="hero">
    <div class="hero-content">
        <div class="hero-badge"><i class="bi bi-stars me-1"></i> Monitoring Gizi Berbasis Web</div>
        <h1>Pantau <span>Status Gizi</span> Siswa Secara Real-Time</h1>
        <p>Sistem informasi terintegrasi untuk memantau gizi siswa, mengelola program makan bergizi gratis, dan mendeteksi dini masalah gizi — semua dalam satu platform.</p>
        <div class="hero-buttons">
            <a href="{{ route('login') }}" class="btn-hero btn-hero-primary"><i class="bi bi-box-arrow-in-right"></i> Masuk Aplikasi</a>
            <a href="#fitur" class="btn-hero btn-hero-outline"><i class="bi bi-arrow-down-circle"></i> Pelajari Fitur</a>
        </div>
    </div>
    <div class="hero-stats">
        <div class="stat-card"><div class="stat-icon"></div><h3>WHO 2007</h3><p>Standar gizi internasional</p></div>
        <div class="stat-card"><div class="stat-icon"></div><h3>Real-Time</h3><p>Monitoring status gizi</p></div>
        <div class="stat-card"><div class="stat-icon"></div><h3>Early Warning</h3><p>Deteksi dini masalah gizi</p></div>
        <div class="stat-card"><div class="stat-icon"></div><h3>Multi-Role</h3><p>Admin, Guru, Orang Tua</p></div>
    </div>
</section>

<!-- FITUR -->
<section class="features-bg" id="fitur">
    <div class="section-title">
        <h2>Fitur Unggulan</h2>
        <p>SI-GIZI dilengkapi fitur lengkap untuk monitoring gizi siswa dan evaluasi program makan bergizi gratis</p>
        <div class="line"></div>
    </div>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon" style="background:#e8f5e9;color:#2e7d32;"><i class="bi bi-clipboard2-pulse"></i></div>
            <h4>Pengukuran Fisik</h4>
            <p>Input tinggi & berat badan, hitung IMT dan status gizi otomatis berdasarkan standar WHO 2007</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#fff3e0;color:#e65100;"><i class="bi bi-exclamation-triangle"></i></div>
            <h4>Early Warning</h4>
            <p>Deteksi otomatis siswa dengan penurunan berat badan berturut-turut atau status gizi buruk</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#e3f2fd;color:#1565c0;"><i class="bi bi-egg-fried"></i></div>
            <h4>Presensi Makan</h4>
            <p>Catat kehadiran makan harian dengan peringatan alergi otomatis dari data riwayat kesehatan</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#f3e5f5;color:#7b1fa2;"><i class="bi bi-file-earmark-bar-graph"></i></div>
            <h4>Laporan Cetak</h4>
            <p>Laporan status gizi, rekapitulasi sekolah, dan presensi makan siap cetak dengan kop surat</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#fce4ec;color:#c62828;"><i class="bi bi-heart-pulse"></i></div>
            <h4>Riwayat Kesehatan</h4>
            <p>Catat alergi makanan, riwayat penyakit, dan catatan khusus untuk setiap siswa</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#e0f2f1;color:#00695c;"><i class="bi bi-people"></i></div>
            <h4>Data Siswa & Kelas</h4>
            <p>Kelola data siswa per kelas lengkap dengan NISN, jenis kelamin, dan nama orang tua</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#e8eaf6;color:#283593;"><i class="bi bi-graph-up-arrow"></i></div>
            <h4>Grafik & Statistik</h4>
            <p>Dashboard interaktif dengan grafik tren gizi 6 bulan dan distribusi status gizi</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#fff8e1;color:#f57f17;"><i class="bi bi-shield-lock"></i></div>
            <h4>Hak Akses Role</h4>
            <p>Tiga level akses: Admin (penuh), Guru (input data), Orang Tua (pantau anak)</p>
        </div>
    </div>
</section>

<!-- PANDUAN PER ROLE -->
<section id="panduan">
    <div class="section-title">
        <h2>Panduan Pemakaian</h2>
        <p>Geser ke samping untuk melihat langkah-langkah penggunaan sesuai peran Anda</p>
        <div class="line"></div>
    </div>

    <div class="role-tabs">
        <div class="role-tab active" onclick="switchRole('admin')"><i class="bi bi-person-gear"></i> Admin</div>
        <div class="role-tab" onclick="switchRole('guru')"><i class="bi bi-person-workspace"></i> Guru</div>
        <div class="role-tab" onclick="switchRole('ortu')"><i class="bi bi-people"></i> Orang Tua</div>
    </div>

    <!-- ADMIN -->
    <div class="role-content active" id="role-admin">
        <div class="steps-scroll">
            <div class="step-card"><div class="step-num">1</div><h5>Login sebagai Admin</h5><p>Masuk menggunakan akun admin. Anda akan diarahkan ke Dashboard Admin dengan statistik gizi seluruh sekolah.</p></div>
            <div class="step-card"><div class="step-num">2</div><h5>Kelola Data Kelas</h5><p>Buka menu <b>Data Kelas</b> untuk menambah, mengedit, atau menghapus kelas beserta wali kelas dan tahun ajaran.</p></div>
            <div class="step-card"><div class="step-num">3</div><h5>Input Data Siswa</h5><p>Buka <b>Data Siswa</b> untuk mendaftarkan siswa baru dengan NISN, nama, tanggal lahir, jenis kelamin, dan kelas.</p></div>
            <div class="step-card"><div class="step-num">4</div><h5>Isi Riwayat Kesehatan</h5><p>Di halaman detail siswa, klik <b>Riwayat Kesehatan</b> untuk mencatat alergi makanan dan riwayat penyakit siswa.</p></div>
            <div class="step-card"><div class="step-num">5</div><h5>Input Pengukuran</h5><p>Buka <b>Pengukuran Fisik</b>, pilih kelas dan siswa, input TB dan BB. IMT dan status gizi otomatis dihitung oleh sistem berdasarkan standar WHO.</p></div>
            <div class="step-card"><div class="step-num">6</div><h5>Catat Presensi Makan</h5><p>Buka <b>Presensi Makan</b>, pilih kelas, input nama menu dan alergen. Sistem memberi peringatan jika ada siswa dengan alergi.</p></div>
            <div class="step-card"><div class="step-num">7</div><h5>Cetak Laporan</h5><p>Buka <b>Laporan</b> untuk mencetak laporan status gizi per kelas, rekapitulasi sekolah, atau presensi makan.</p></div>
            <div class="step-card"><div class="step-num">8</div><h5>Kelola User</h5><p>Buka <b>Manajemen User</b> untuk membuat akun guru dan orang tua. Akun ortu dihubungkan ke data siswa.</p></div>
        </div>
    </div>

    <!-- GURU -->
    <div class="role-content" id="role-guru">
        <div class="steps-scroll">
            <div class="step-card"><div class="step-num">1</div><h5>Login sebagai Guru</h5><p>Masuk menggunakan akun guru. Dashboard menampilkan daftar kelas dan ringkasan presensi hari ini.</p></div>
            <div class="step-card"><div class="step-num">2</div><h5>Input Pengukuran Fisik</h5><p>Buka <b>Pengukuran Fisik</b> → klik <b>Input Pengukuran</b>, pilih kelas dan siswa, lalu masukkan tinggi dan berat badan.</p></div>
            <div class="step-card"><div class="step-num">3</div><h5>Lihat Hasil Otomatis</h5><p>Setelah simpan, sistem otomatis menghitung IMT dan menentukan status gizi berdasarkan standar WHO 2007.</p></div>
            <div class="step-card"><div class="step-num">4</div><h5>Input Presensi Makan</h5><p>Buka <b>Presensi Makan</b> → pilih kelas → klik <b>Muat Siswa</b>. Isi status makan setiap siswa (Habis, Sisa Sedikit, dll).</p></div>
            <div class="step-card"><div class="step-num">5</div><h5>Perhatikan Peringatan Alergi</h5><p>Saat memuat siswa, siswa yang alergi terhadap menu hari itu akan ditandai otomatis dengan badge merah.</p></div>
            <div class="step-card"><div class="step-num">6</div><h5>Cetak Laporan</h5><p>Buka <b>Laporan</b> untuk mencetak laporan status gizi per kelas atau rekapitulasi presensi makan.</p></div>
        </div>
    </div>

    <!-- ORANG TUA -->
    <div class="role-content" id="role-ortu">
        <div class="steps-scroll">
            <div class="step-card"><div class="step-num">1</div><h5>Login sebagai Orang Tua</h5><p>Masuk menggunakan akun orang tua yang telah dibuat oleh admin sekolah dan terhubung dengan data anak Anda.</p></div>
            <div class="step-card"><div class="step-num">2</div><h5>Lihat Data Anak</h5><p>Dashboard langsung menampilkan data anak: nama, kelas, tanggal lahir, dan data pengukuran fisik terakhir (TB, BB, IMT, status gizi).</p></div>
            <div class="step-card"><div class="step-num">3</div><h5>Pantau Grafik Pertumbuhan</h5><p>Lihat grafik pertumbuhan 6 bulan terakhir yang menampilkan tren berat badan, tinggi badan, dan IMT anak secara visual.</p></div>
            <div class="step-card"><div class="step-num">4</div><h5>Cek Riwayat Makan</h5><p>Lihat riwayat presensi makan anak selama 7 hari terakhir beserta status makan hariannya di sekolah.</p></div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <h2>Mulai Pantau Gizi Siswa Sekarang</h2>
    <p>Masuk ke aplikasi SI-GIZI untuk memantau status gizi dan program makan bergizi gratis</p>
    <a href="{{ route('login') }}" class="btn-cta"><i class="bi bi-box-arrow-in-right"></i> Masuk ke SI-GIZI</a>
</section>

<!-- FOOTER -->
<footer>
    <p>&copy; {{ date('Y') }} SI-GIZI — Sistem Informasi Monitoring Gizi Siswa | SD Negeri Sejahtera</p>
</footer>

<script>
// Navbar scroll effect
window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
});

// Role tab switching
function switchRole(role) {
    document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.role-content').forEach(c => c.classList.remove('active'));
    event.currentTarget.classList.add('active');
    document.getElementById('role-' + role).classList.add('active');
}
</script>
</body>
</html>
