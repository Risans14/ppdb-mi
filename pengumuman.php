<?php
include 'koneksi.php';

// Ambil pengumuman dari database
$pengumuman_list = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman | PPDB MI Hidayatul Athfal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f9ff 0%, #e8f5e9 100%);
            min-height: 100vh;
        }
        :root { --primary: #1a5f3a; --secondary: #e8a735; --success: #2ecc71; --info: #3498db; --danger: #e74c3c; }
        
        .header {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .logo-gambar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #f0f0f0;
            padding: 5px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .logo-text h1 {
            font-size: 1.3rem;
            color: var(--primary);
            margin-bottom: 0.2rem;
        }
        .logo-text p {
            font-size: 0.8rem;
            color: #666;
        }
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }
        .nav-menu a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .nav-menu a:hover, .nav-menu a.active {
            background: var(--primary);
            color: white;
        }
        .btn-login-nav {
            background: var(--primary);
            color: white !important;
        }
        .btn-login-nav:hover {
            background: #0e4a2c !important;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .hero {
            background: linear-gradient(135deg, var(--primary), #2d7a4a);
            border-radius: 24px;
            padding: 2rem;
            text-align: center;
            color: white;
            margin-bottom: 2rem;
        }
        .hero h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        .hero-logo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            margin-bottom: 1rem;
        }
        
        .menu-panel {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }
        .menu-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .menu-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary), #2d7a4a);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.8rem;
            color: white;
            font-size: 1.8rem;
        }
        .menu-card h3 {
            color: var(--primary);
            margin-bottom: 0.3rem;
        }
        .menu-card p {
            font-size: 0.8rem;
            color: #666;
        }
        
        /* Announcement Cards */
        .announcement-card {
            background: white;
            border-radius: 20px;
            padding: 1.8rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border-left: 5px solid var(--secondary);
            transition: all 0.3s;
        }
        .announcement-card:hover {
            transform: translateX(5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .admin-card {
            border-left-color: var(--info);
            background: linear-gradient(135deg, #fff, #f0f8ff);
        }
        .announcement-date {
            color: #888;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }
        .announcement-date i {
            color: var(--secondary);
            margin-right: 0.3rem;
        }
        .announcement-title {
            font-size: 1.3rem;
            margin-bottom: 0.8rem;
            color: var(--primary);
            font-weight: 600;
        }
        .admin-card .announcement-title {
            color: var(--info);
        }
        .announcement-card p {
            color: #555;
            line-height: 1.6;
        }
        
        .footer {
            background: #1a1a2e;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }
        
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 1rem; }
            .menu-panel { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
            .hero h1 { font-size: 1.5rem; }
            .announcement-title { font-size: 1.1rem; }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="logo">
                <img src="mi logo.jpg" alt="Logo" class="logo-gambar" onerror="this.src='https://via.placeholder.com/60'">
                <div class="logo-text">
                    <h1>MI Hidayatul Athfal</h1>
                    <p>Cinere - Berakhlak & Berprestasi</p>
                </div>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="petunjuk.php">Petunjuk</a></li>
                <li><a href="jadwal.php">Jadwal</a></li>
                <li><a href="pengumuman.php" class="active">Pengumuman</a></li>
                <li><a href="kontak.php">Kontak</a></li>
                <li><a href="login.php" class="btn-login-nav"><i class="fas fa-key"></i> Login</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <!-- Hero Banner -->
        <div class="hero">
            <img src="mi logo.jpg" alt="Logo" class="hero-logo" onerror="this.src='https://via.placeholder.com/100'">
            <h1><i class="fas fa-bullhorn"></i> Pengumuman Resmi PPDB</h1>
            <p>Informasi terbaru mengenai Penerimaan Peserta Didik Baru MI Hidayatul Athfal</p>
        </div>

        <!-- Menu Panel Kotak -->
        <div class="menu-panel">
            <a href="petunjuk.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-book"></i></div>
                <h3>Petunjuk</h3>
                <p>Panduan pendaftaran</p>
            </a>
            <a href="jadwal.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-calendar-alt"></i></div>
                <h3>Jadwal</h3>
                <p>Timeline PPDB</p>
            </a>
            <a href="pengumuman.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-bullhorn"></i></div>
                <h3>Pengumuman</h3>
                <p>Info terbaru</p>
            </a>
            <a href="kontak.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-envelope"></i></div>
                <h3>Kontak</h3>
                <p>Hubungi kami</p>
            </a>
        </div>

        <!-- Pengumuman dari Admin (Live Update) -->
        <div class="announcement-card admin-card" id="adminPengumuman">
            <div class="announcement-date">
                <i class="fas fa-user-shield"></i> Pengumuman Admin | <i class="fas fa-sync-alt"></i> Live Update
            </div>
            <div class="announcement-title">
                <i class="fas fa-bell"></i> Informasi Terbaru dari Panitia
            </div>
            <p id="adminMessage">Memuat pengumuman terbaru...</p>
        </div>

        <!-- Pengumuman dari Database -->
        <?php while($peng = mysqli_fetch_assoc($pengumuman_list)): ?>
        <div class="announcement-card <?php echo $peng['jenis'] == 'admin' ? 'admin-card' : ''; ?>">
            <div class="announcement-date">
                <i class="fas fa-calendar"></i> <?php echo date('d F Y H:i', strtotime($peng['created_at'])); ?>
                <?php if($peng['jenis'] == 'admin'): ?>
                    | <i class="fas fa-user-shield"></i> Admin
                <?php endif; ?>
            </div>
            <div class="announcement-title">
                <?php echo htmlspecialchars($peng['judul']); ?>
            </div>
            <p><?php echo nl2br(htmlspecialchars($peng['isi'])); ?></p>
        </div>
        <?php endwhile; ?>

        <!-- Pengumuman Default (Jika database kosong) -->
        <?php if(mysqli_num_rows($pengumuman_list) == 0): ?>
        <div class="announcement-card">
            <div class="announcement-date"><i class="fas fa-calendar"></i> 1 April 2026 | 08:00 WIB</div>
            <div class="announcement-title"><i class="fas fa-door-open"></i> Pembukaan Pendaftaran PPDB 2026/2027</div>
            <p>Pendaftaran PPDB MI Hidayatul Athfal Tahun Ajaran 2026/2027 telah dibuka mulai tanggal <strong>1 April 2026</strong>. Kuota terbatas untuk 60 siswa baru. Silakan daftar segera sebelum kuota habis. Pendaftaran ditutup pada tanggal 30 Juni 2026.</p>
        </div>
        <div class="announcement-card">
            <div class="announcement-date"><i class="fas fa-calendar"></i> 15 Juli 2026 | 10:00 WIB</div>
            <div class="announcement-title"><i class="fas fa-trophy"></i> Pengumuman Hasil Seleksi PPDB 2026/2027</div>
            <p>Alhamdulillah, pengumuman hasil seleksi PPDB MI Hidayatul Athfal akan diumumkan pada tanggal <strong>20 Juli 2026 pukul 10.00 WIB</strong>. Peserta dapat login ke akun masing-masing untuk melihat hasil kelulusan.</p>
        </div>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <p>&copy; 2026 MI Hidayatul Athfal Cinere - PPDB Online Berbasis Integritas</p>
    </footer>

    <script>
        // Load pengumuman dari localStorage (untuk live update dari admin panel)
        function loadAdminPengumuman() {
            const savedPengumuman = localStorage.getItem('pengumuman_global');
            if (savedPengumuman) {
                document.getElementById('adminMessage').innerHTML = savedPengumuman;
            } else {
                document.getElementById('adminMessage').innerHTML = 'Belum ada pengumuman terbaru dari admin. Silakan cek kembali nanti.';
            }
        }
        
        // Listen for storage changes (real-time update from admin panel)
        window.addEventListener('storage', (e) => {
            if (e.key === 'pengumuman_global') {
                loadAdminPengumuman();
                // Add animation effect
                const adminCard = document.getElementById('adminPengumuman');
                adminCard.style.animation = 'fadeIn 0.5s ease';
                setTimeout(() => {
                    adminCard.style.animation = '';
                }, 500);
            }
        });

        // Add fadeIn animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        `;
        document.head.appendChild(style);
        
        loadAdminPengumuman();
    </script>
</body>
</html>