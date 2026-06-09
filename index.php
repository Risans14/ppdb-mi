<?php
// index.php - Halaman Utama dengan Menu Panel Kotak
include 'koneksi.php';

// Hitung statistik
$total_peserta = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peserta"))['total'];
$diterima = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peserta WHERE status_pendaftaran = 'Diterima'"))['total'];
$menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peserta WHERE status_pendaftaran = 'Menunggu'"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online | MI Hidayatul Athfal Cinere</title>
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
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        .hero {
            background: linear-gradient(135deg, var(--primary), #2d7a4a);
            border-radius: 24px;
            padding: 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 2rem;
        }
        .hero-text {
            flex: 1;
            min-width: 250px;
        }
        .hero-text .badge {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 1rem;
        }
        .hero-text h1 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        .hero-image img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .btn-primary {
            background: var(--secondary);
            color: #333;
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background: #d4941f;
            transform: translateY(-2px);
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
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .card {
            background: white;
            padding: 1.8rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .card:hover {
            transform: translateY(-3px);
        }
        .card-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }
        .card h3 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }
        .stat-box {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 1rem;
            text-align: center;
        }
        .stat-box h3 {
            font-size: 1.8rem;
            color: var(--primary);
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
            .hero { flex-direction: column; text-align: center; }
            .hero-text h1 { font-size: 1.5rem; }
            .menu-panel { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
            .stat-grid { grid-template-columns: 1fr; }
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
                <li><a href="index.php" class="active">Beranda</a></li>
                <li><a href="login.php" class="btn-login-nav"><i class="fas fa-key"></i> Login</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <div class="hero">
            <div class="hero-text">
                <span class="badge"><i class="fas fa-graduation-cap"></i> PPDB 2026/2027</span>
                <h1>Selamat Datang di<br>PPDB Online MI Hidayatul Athfal</h1>
                <p>Pendaftaran Peserta Didik Baru berbasis online, mudah, cepat & transparan.</p>
                <div style="margin-top: 1.5rem;">
                    <a href="registrasi.php" class="btn-primary"><i class="fas fa-edit"></i> Daftar Sekarang</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="mi logo.jpg" alt="Logo" onerror="this.src='https://via.placeholder.com/150'">
            </div>
        </div>

        <!-- Menu Panel Kotak Utama -->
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

        <!-- Fitur Unggulan -->
        <div class="card-grid">
            <div class="card">
                <div class="card-icon"><i class="fas fa-laptop"></i></div>
                <h3>Pendaftaran Online</h3>
                <p>Daftar dari mana saja, kapan saja tanpa antre.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-chart-line"></i></div>
                <h3>Transparan & Akuntabel</h3>
                <p>Pantau status pendaftaran secara real-time.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-hand-holding-heart"></i></div>
                <h3>Biaya Terjangkau</h3>
                <p>Pendaftaran gratis, biaya masuk ringan.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fas fa-quran"></i></div>
                <h3>Pendidikan Islami</h3>
                <p>Kurikulum unggulan dengan karakter islami.</p>
            </div>
        </div>

        <!-- Statistik Pendaftar -->
        <div class="card">
            <h3><i class="fas fa-chart-simple"></i> Statistik Pendaftar</h3>
            <div class="stat-grid">
                <div class="stat-box">
                    <h3><?php echo $total_peserta; ?></h3>
                    <p>Total Pendaftar</p>
                </div>
                <div class="stat-box">
                    <h3><?php echo $menunggu; ?></h3>
                    <p>Menunggu Verifikasi</p>
                </div>
                <div class="stat-box">
                    <h3><?php echo $diterima; ?></h3>
                    <p>Diterima</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 MI Hidayatul Athfal Cinere - PPDB Online Berbasis Integritas</p>
    </footer>
</body>
</html>