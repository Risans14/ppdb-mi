<?php
include 'koneksi.php';

// Ambil data pengaturan dari database
$alamat = getSetting($conn, 'alamat_sekolah');
$telepon = getSetting($conn, 'no_telepon');
$whatsapp = getSetting($conn, 'no_whatsapp');
$email_sekolah = getSetting($conn, 'email_sekolah');
$maps_link = getSetting($conn, 'google_maps_link');

// Proses pengiriman pesan
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['kirim_pesan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    // Simpan ke database (opsional, buat tabel kontak_messages)
    $query = "INSERT INTO kontak_messages (nama, email, no_hp, pesan, created_at) 
              VALUES ('$nama', '$email', '$no_hp', '$pesan', NOW())";
    if (mysqli_query($conn, $query)) {
        $success = "Pesan Anda telah terkirim! Tim kami akan segera merespon.";
    } else {
        $error = "Gagal mengirim pesan. Silakan coba lagi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak | PPDB MI Hidayatul Athfal</title>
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
        
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .contact-card {
            background: white;
            border-radius: 20px;
            padding: 1.8rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .contact-card:hover {
            transform: translateY(-5px);
        }
        .contact-card i {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }
        .contact-card h3 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        .contact-card p {
            color: #666;
            line-height: 1.6;
        }
        
        .map-container {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .map-container h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .map-container iframe {
            width: 100%;
            height: 350px;
            border-radius: 16px;
            border: 0;
        }
        
        .form-container {
            background: white;
            border-radius: 20px;
            padding: 1.8rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .form-container h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-family: inherit;
            font-size: 1rem;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.8rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            cursor: pointer;
            background: var(--primary);
            color: white;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #0e4a2c;
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1rem;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid var(--success);
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid var(--danger);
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
            .contact-grid { grid-template-columns: 1fr; }
            .map-container iframe { height: 250px; }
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
                <li><a href="pengumuman.php">Pengumuman</a></li>
                <li><a href="kontak.php" class="active">Kontak</a></li>
                <li><a href="login.php" class="btn-login-nav"><i class="fas fa-key"></i> Login</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <!-- Hero Banner -->
        <div class="hero">
            <img src="mi logo.jpg" alt="Logo" class="hero-logo" onerror="this.src='https://via.placeholder.com/100'">
            <h1><i class="fas fa-address-card"></i> Hubungi Kami</h1>
            <p>Silakan hubungi kami melalui kontak di bawah atau kirim pesan langsung</p>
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

        <!-- Contact Information Grid -->
        <div class="contact-grid">
            <div class="contact-card">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Alamat</h3>
                <p><?php echo nl2br(htmlspecialchars($alamat)); ?></p>
            </div>
            <div class="contact-card">
                <i class="fas fa-phone-alt"></i>
                <h3>Telepon & WhatsApp</h3>
                <p><?php echo htmlspecialchars($telepon); ?><br><?php echo htmlspecialchars($whatsapp); ?></p>
            </div>
            <div class="contact-card">
                <i class="fas fa-envelope"></i>
                <h3>Email</h3>
                <p><?php echo htmlspecialchars($email_sekolah); ?></p>
            </div>
            <div class="contact-card">
                <i class="fas fa-clock"></i>
                <h3>Jam Kerja</h3>
                <p>Senin - Jumat: 08.00 - 15.00 WIB</p>
            </div>
        </div>

        <!-- Google Maps -->
        <div class="map-container">
            <h3><i class="fas fa-map"></i> Lokasi Kami</h3>
            <?php if($maps_link): ?>
                <iframe src="<?php echo htmlspecialchars($maps_link); ?>" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <?php else: ?>
                <div style="background: #e0e8e0; height: 350px; border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                    <p>Google Maps akan ditampilkan di sini</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Form Kirim Pesan -->
        <div class="form-container">
            <h3><i class="fas fa-paper-plane"></i> Kirim Pesan</h3>
            <?php if($success): ?>
                <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-danger">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Nomor WhatsApp</label>
                    <input type="tel" name="no_hp">
                </div>
                <div class="form-group">
                    <label>Pesan *</label>
                    <textarea name="pesan" rows="4" required></textarea>
                </div>
                <button type="submit" name="kirim_pesan" class="btn">
                    <i class="fas fa-paper-plane"></i> Kirim Pesan
                </button>
            </form>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 MI Hidayatul Athfal Cinere - PPDB Online Berbasis Integritas</p>
    </footer>
</body>
</html>