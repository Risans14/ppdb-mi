<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal PPDB | MI Hidayatul Athfal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f9ff 0%, #e8f5e9 100%);
        }
        :root { --primary: #1a5f3a; --secondary: #e8a735; }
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
        }
        .logo-text h1 { font-size: 1.3rem; color: var(--primary); }
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 1rem;
            align-items: center;
        }
        .nav-menu a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 50px;
        }
        .nav-menu a:hover, .nav-menu a.active { background: var(--primary); color: white; }
        .btn-login-nav { background: var(--primary); color: white !important; }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        .menu-panel {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .menu-card {
            background: white;
            border-radius: 16px;
            padding: 1rem;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .menu-card:hover { transform: translateY(-3px); box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .menu-icon {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            color: white;
        }
        .schedule-table {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: var(--primary);
            color: white;
            padding: 1rem;
            text-align: left;
        }
        td {
            padding: 1rem;
            border-bottom: 1px solid #e0e8e0;
        }
        .today { background: #fff3cd; }
        .footer {
            background: #1a1a2e;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }
        @media (max-width: 768px) {
            .navbar { flex-direction: column; }
            .menu-panel { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="logo">
                <img src="mi logo.jpg" alt="Logo" class="logo-gambar" onerror="this.src='https://via.placeholder.com/60'">
                <div class="logo-text"><h1>MI Hidayatul Athfal</h1><p>Cinere - Berakhlak & Berprestasi</p></div>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="petunjuk.php">Petunjuk</a></li>
                <li><a href="jadwal.php" class="active">Jadwal</a></li>
                <li><a href="pengumuman.php">Pengumuman</a></li>
                <li><a href="kontak.php">Kontak</a></li>
                <li><a href="login.php" class="btn-login-nav"><i class="fas fa-key"></i> Login</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <div class="menu-panel">
            <a href="petunjuk.php" class="menu-card"><div class="menu-icon"><i class="fas fa-book"></i></div><h3>Petunjuk</h3></a>
            <a href="jadwal.php" class="menu-card"><div class="menu-icon"><i class="fas fa-calendar"></i></div><h3>Jadwal</h3></a>
            <a href="pengumuman.php" class="menu-card"><div class="menu-icon"><i class="fas fa-bullhorn"></i></div><h3>Pengumuman</h3></a>
            <a href="kontak.php" class="menu-card"><div class="menu-icon"><i class="fas fa-envelope"></i></div><h3>Kontak</h3></a>
        </div>

        <div class="schedule-table">
            <table>
                <thead><tr><th>Tahapan</th><th>Tanggal</th><th>Keterangan</th></tr></thead>
                <tbody>
                    <tr id="pendaftaran"><td>Pendaftaran Online</td><td>1 April - 30 Juni 2026</td><td>Pengisian formulir dan upload berkas</td></tr>
                    <tr id="verifikasi"><td>Verifikasi Berkas</td><td>1 - 10 Juli 2026</td><td>Admin memverifikasi kelengkapan dokumen</td></tr>
                    <tr id="pengumuman"><td>Pengumuman Hasil</td><td>15 Juli 2026</td><td>Hasil seleksi diumumkan melalui website</td></tr>
                    <tr id="daftarulang"><td>Daftar Ulang</td><td>16 - 20 Juli 2026</td><td>Konfirmasi ulang bagi siswa yang diterima</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 MI Hidayatul Athfal Cinere - PPDB Online</p>
    </footer>
    <script>
        const today = new Date();
        const month = today.getMonth() + 1;
        const date = today.getDate();
        if ((month >= 4 && month <= 6)) document.getElementById('pendaftaran').classList.add('today');
        else if (month == 7 && date >= 1 && date <= 10) document.getElementById('verifikasi').classList.add('today');
        else if (month == 7 && date == 15) document.getElementById('pengumuman').classList.add('today');
        else if (month == 7 && date >= 16 && date <= 20) document.getElementById('daftarulang').classList.add('today');
    </script>
</body>
</html>