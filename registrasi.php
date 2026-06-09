<?php
include 'koneksi.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        $query = "INSERT INTO users (email, password, nama, role) VALUES ('$email', '$password', '$nama', 'peserta')";
        if (mysqli_query($conn, $query)) {
            $user_id = mysqli_insert_id($conn);
            $no_pendaftaran = "PPDB" . date('Ymd') . str_pad($user_id, 4, '0', STR_PAD_LEFT);
            $tgl_daftar = date('Y-m-d');
            
            $query2 = "INSERT INTO peserta (user_id, no_pendaftaran, nama_lengkap, email, tgl_daftar) 
                       VALUES ('$user_id', '$no_pendaftaran', '$nama', '$email', '$tgl_daftar')";
            mysqli_query($conn, $query2);
            
            $success = "Pendaftaran akun berhasil! Silakan login untuk melanjutkan pengisian formulir.";
        } else {
            $error = "Gagal mendaftar: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun | PPDB MI Hidayatul Athfal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6d9 100%);
            min-height: 100vh;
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
            padding: 5px;
            background: #f0f0f0;
        }
        .logo-text h1 { font-size: 1.3rem; color: var(--primary); }
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
        }
        .nav-menu a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }
        .btn-login-nav {
            background: var(--primary);
            color: white !important;
            padding: 0.5rem 1rem;
            border-radius: 50px;
        }
        .container {
            max-width: 500px;
            margin: 3rem auto;
            padding: 0 1rem;
        }
        .form-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .form-card h2 {
            text-align: center;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 1rem;
        }
        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
        }
        .btn {
            width: 100%;
            padding: 0.8rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #0e4a2c;
        }
        .alert {
            padding: 0.8rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            text-align: center;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }
        .footer {
            background: #1a1a2e;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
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
                <li><a href="login.php" class="btn-login-nav"><i class="fas fa-key"></i> Login</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <div class="form-card">
            <h2><i class="fas fa-user-plus"></i> Registrasi Akun</h2>
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <script>setTimeout(function(){ window.location.href = 'login.php'; }, 2000);</script>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nama Lengkap</label>
                    <input type="text" name="nama" required placeholder="Masukkan nama lengkap">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" required placeholder="Email akan digunakan untuk login">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter">
                </div>
                <button type="submit" class="btn"><i class="fas fa-paper-plane"></i> Daftar Akun</button>
            </form>
            <p style="text-align: center; margin-top: 1rem;">Sudah punya akun? <a href="login.php" style="color: var(--primary);">Login disini</a></p>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 MI Hidayatul Athfal Cinere - PPDB Online</p>
    </footer>
</body>
</html>