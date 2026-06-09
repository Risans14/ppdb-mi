<?php
include 'koneksi.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $role = $_POST['role']; // Ambil role dari form
    
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email' AND password = '$password' AND role = '$role'");
    
    if ($user = mysqli_fetch_assoc($query)) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];
        
        if ($user['role'] == 'admin') {
            header("Location: dashboard-admin.php");
        } else {
            // Cek apakah peserta sudah melengkapi data
            $cek_peserta = mysqli_query($conn, "SELECT * FROM peserta WHERE user_id = '{$user['id']}'");
            $peserta = mysqli_fetch_assoc($cek_peserta);
            
            if (!$peserta['nama_lengkap'] || $peserta['nama_lengkap'] == '') {
                // Jika belum mengisi formulir, arahkan ke halaman isi formulir
                header("Location: dashboard-peserta.php?step=form");
            } else {
                header("Location: dashboard-peserta.php");
            }
        }
        exit();
    } else {
        $error = "Email, password, atau role salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PPDB MI Hidayatul Athfal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6d9 100%);
            min-height: 100vh;
        }

        :root {
            --primary: #1a5f3a;
            --secondary: #e8a735;
            --danger: #e74c3c;
        }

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
            gap: 1.5rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-menu a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-menu a:hover {
            color: var(--primary);
        }

        .btn-login-nav {
            background: var(--primary);
            color: white !important;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .container {
            max-width: 450px;
            margin: 3rem auto;
            padding: 0 1rem;
        }

        .login-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .login-logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
            border: 3px solid var(--secondary);
            padding: 5px;
            background: white;
        }

        .login-card h2 {
            color: var(--primary);
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        /* Role Selector */
        .role-selector {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            background: #f0f2f5;
            border-radius: 50px;
            padding: 0.25rem;
        }

        .role-btn {
            flex: 1;
            padding: 0.75rem;
            border: none;
            background: transparent;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .role-btn i {
            margin-right: 0.5rem;
        }

        .role-btn.active {
            background: var(--primary);
            color: white;
        }

        .role-btn:not(.active):hover {
            background: #e0e8e0;
        }

        .form-group {
            margin-bottom: 1rem;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26, 95, 58, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 0.8rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-login:hover {
            background: #0e4a2c;
            transform: translateY(-2px);
        }

        .alert {
            padding: 0.8rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            background: #f8d7da;
            color: #721c24;
            text-align: center;
        }

        .demo-info {
            background: linear-gradient(135deg, #e8f5e9, #c8e6d9);
            padding: 1rem;
            border-radius: 16px;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            text-align: left;
            border-left: 4px solid var(--secondary);
        }

        .demo-info code {
            background: rgba(0, 0, 0, 0.1);
            padding: 0.2rem 0.4rem;
            border-radius: 6px;
            font-family: monospace;
        }

        .demo-info h4 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .links {
            text-align: center;
            margin-top: 1.5rem;
        }

        .links a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .footer {
            background: #1a1a2e;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }

            .login-card {
                padding: 1.5rem;
            }

            .role-btn {
                font-size: 0.9rem;
            }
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
                <li><a href="registrasi.php">Daftar</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <div class="login-card">
            <img src="mi logo.jpg" alt="Logo" class="login-logo" onerror="this.src='https://via.placeholder.com/80'">
            <h2><i class="fas fa-lock"></i> Login Portal PPDB</h2>

            <?php if ($error): ?>
                <div class="alert"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" id="loginForm">
                <!-- Role Selector -->
                <div class="role-selector">
                    <button type="button" class="role-btn active" data-role="peserta">
                        <i class="fas fa-user-graduate"></i> Peserta
                    </button>
                    <button type="button" class="role-btn" data-role="admin">
                        <i class="fas fa-user-shield"></i> Admin
                    </button>
                </div>
                <input type="hidden" name="role" id="selectedRole" value="peserta">

                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" id="email" required placeholder="Masukkan email Anda">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-key"></i> Password</label>
                    <input type="password" name="password" id="password" required placeholder="Masukkan password">
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div class="demo-info">
                <h4><i class="fas fa-info-circle"></i> Informasi Akun Demo</h4>
                <p><strong>👨‍💼 Admin:</strong><br>
                Email: <code>admin@ppdb.com</code><br>
                Password: <code>admin123</code></p>
                <p><strong>👨‍🎓 Peserta:</strong><br>
                Silakan registrasi terlebih dahulu di halaman <a href="registrasi.php">Daftar</a></p>
            </div>

            <div class="links">
                <p>Belum punya akun? <a href="registrasi.php"><i class="fas fa-edit"></i> Daftar Sekarang</a></p>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 MI Hidayatul Athfal Cinere - PPDB Online Berbasis Integritas</p>
    </footer>

    <script>
        // Role selector functionality
        const roleBtns = document.querySelectorAll('.role-btn');
        const selectedRoleInput = document.getElementById('selectedRole');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');

        roleBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                roleBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');
                // Update hidden input value
                const role = btn.dataset.role;
                selectedRoleInput.value = role;

                // Auto-fill demo credentials based on role
                if (role === 'admin') {
                    emailInput.value = 'admin@ppdb.com';
                    passwordInput.value = 'admin123';
                } else {
                    emailInput.value = '';
                    passwordInput.value = '';
                }
            });
        });
    </script>
</body>
</html>