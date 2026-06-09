<?php
// petunjuk.php - Halaman Petunjuk Pendaftaran
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petunjuk Pendaftaran | PPDB MI Hidayatul Athfal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f9ff 0%, #e8f5e9 100%);
            min-height: 100vh;
        }

        :root {
            --primary: #1a5f3a;
            --secondary: #e8a735;
            --success: #2ecc71;
            --info: #3498db;
            --danger: #e74c3c;
        }

        /* Header & Navbar */
        .header {
            background: white;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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

        .nav-menu a:hover,
        .nav-menu a.active {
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

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Hero Section */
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

        /* Menu Panel Kotak */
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
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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

        /* Content Card */
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .content-card h2 {
            color: var(--primary);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--secondary);
            display: inline-block;
        }

        /* Step Guide */
        .step-guide {
            display: flex;
            gap: 1.5rem;
            padding: 1.2rem;
            background: #f8f9fa;
            border-radius: 16px;
            margin-bottom: 1rem;
            transition: all 0.3s;
        }

        .step-guide:hover {
            background: #f0f4f0;
            transform: translateX(5px);
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary), #2d7a4a);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            font-weight: bold;
            flex-shrink: 0;
        }

        .step-content {
            flex: 1;
        }

        .step-content h3 {
            color: var(--primary);
            margin-bottom: 0.3rem;
        }

        .step-content p {
            color: #666;
        }

        /* Requirement List */
        .requirement-list {
            list-style: none;
            padding: 0;
        }

        .requirement-list li {
            padding: 0.8rem 0;
            border-bottom: 1px dashed #e0e8e0;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .requirement-list li i {
            color: var(--success);
            width: 24px;
        }

        /* Alert Box */
        .alert-box {
            background: #e8f4fd;
            border-left: 4px solid var(--info);
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .alert-box i {
            font-size: 1.5rem;
            color: var(--info);
        }

        /* Footer */
        .footer {
            background: #1a1a2e;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }

        .footer a {
            color: white;
            text-decoration: none;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }

            .menu-panel {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .hero h1 {
                font-size: 1.5rem;
            }

            .step-guide {
                flex-direction: column;
                text-align: center;
            }

            .step-number {
                margin: 0 auto;
            }
        }
    </style>
</head>

<body>
    <header class="header">
        <nav class="navbar">
            <div class="logo">
                <img src="mi logo.jpg" alt="Logo" class="logo-gambar"
                    onerror="this.src='https://via.placeholder.com/60'">
                <div class="logo-text">
                    <h1>MI Hidayatul Athfal</h1>
                    <p>Cinere - Berakhlak & Berprestasi</p>
                </div>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="petunjuk.php" class="active">Petunjuk</a></li>
                <li><a href="jadwal.php">Jadwal</a></li>
                <li><a href="pengumuman.php">Pengumuman</a></li>
                <li><a href="kontak.php">Kontak</a></li>
                <li><a href="login.php" class="btn-login-nav"><i class="fas fa-key"></i> Login</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <!-- Hero Banner -->
        <div class="hero">
            <img src="mi logo.jpg" alt="Logo" class="hero-logo" onerror="this.src='https://via.placeholder.com/100'">
            <h1><i class="fas fa-book-open"></i> Petunjuk Pendaftaran</h1>
            <p>Panduan lengkap mengikuti Penerimaan Peserta Didik Baru MI Hidayatul Athfal</p>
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

        <!-- Langkah-langkah Pendaftaran -->
        <div class="content-card">
            <h2><i class="fas fa-play-circle"></i> Langkah-langkah Pendaftaran</h2>
            <div style="margin-top: 1.5rem;">
                <div class="step-guide">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Registrasi Akun</h3>
                        <p>Klik tombol "Daftar Sekarang" pada halaman utama, isi email dan password untuk membuat akun.
                            Setelah registrasi, Anda akan mendapatkan nomor pendaftaran.</p>
                    </div>
                </div>
                <div class="step-guide">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Login & Isi Formulir</h3>
                        <p>Login ke dashboard peserta menggunakan email dan password yang sudah didaftarkan. Lengkapi
                            formulir data diri, alamat, dan data orang tua/wali.</p>
                    </div>
                </div>
                <div class="step-guide">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Upload Berkas Persyaratan</h3>
                        <p>Upload dokumen yang diperlukan seperti KTP orang tua, akta kelahiran, kartu keluarga, dan pas
                            foto. Pastikan file dalam format JPG, PNG, atau PDF.</p>
                    </div>
                </div>
                <div class="step-guide">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h3>Pembayaran & Upload Bukti</h3>
                        <p>Lakukan pembayaran biaya pendaftaran ke rekening yang telah ditentukan, kemudian upload bukti
                            transfer melalui dashboard peserta.</p>
                    </div>
                </div>
                <div class="step-guide">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <h3>Verifikasi Admin & Pengumuman</h3>
                        <p>Admin akan memverifikasi berkas dan pembayaran. Hasil seleksi akan diumumkan sesuai jadwal
                            yang telah ditentukan.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Persyaratan Dokumen -->
        <div class="content-card">
            <h2><i class="fas fa-file-alt"></i> Persyaratan Dokumen</h2>
            <ul class="requirement-list" style="margin-top: 1rem;">
                <li><i class="fas fa-check-circle"></i> KTP Ayah (scan/foto jelas)</li>
                <li><i class="fas fa-check-circle"></i> KTP Ibu (scan/foto jelas)</li>
                <li><i class="fas fa-check-circle"></i> Akta Kelahiran Calon Siswa</li>
                <li><i class="fas fa-check-circle"></i> Kartu Keluarga (KK)</li>
                <li><i class="fas fa-check-circle"></i> Pas foto 3x4 (background merah)</li>
                <li><i class="fas fa-check-circle"></i> Surat Keterangan TK/RA (opsional)</li>
                <li><i class="fas fa-check-circle"></i> Ijazah TK/RA (jika ada)</li>
            </ul>
        </div>

        <!-- Informasi Biaya -->
        <div class="content-card">
            <h2><i class="fas fa-money-bill-wave"></i> Informasi Biaya</h2>
            <div style="margin-top: 1rem;">
                <p><strong>Biaya Pendaftaran:</strong> Rp 150.000</p>
                <p><strong>Rekening Tujuan:</strong></p>
                <ul style="margin-left: 1.5rem; margin-top: 0.5rem;">
                    <li>Bank Syariah Indonesia (BSI)</li>
                    <li>No. Rekening: 1234 5678 90</li>
                    <li>a.n. Yayasan Hidayatul Athfal</li>
                </ul>
                <div class="alert-box" style="margin-top: 1rem;">
                    <i class="fas fa-info-circle"></i>
                    <div>Biaya pendaftaran sudah termasuk administrasi dan perlengkapan awal siswa. Beasiswa tersedia
                        bagi siswa berprestasi dan kurang mampu.</div>
                </div>
            </div>
        </div>

        <!-- Alert Bantuan -->
        <div class="alert-box">
            <i class="fas fa-headset"></i>
            <div>
                <strong>Butuh Bantuan?</strong> Hubungi panitia PPDB di nomor (021) 12345678 atau WhatsApp
                0812-3456-7890.
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 MI Hidayatul Athfal Cinere - PPDB Online Berbasis Integritas</p>
    </footer>
</body>

</html>