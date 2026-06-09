<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'peserta') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data peserta
$query = mysqli_query($conn, "SELECT * FROM peserta WHERE user_id = '$user_id'");
$peserta = mysqli_fetch_assoc($query);

// Ambil data pembayaran
$query_payment = mysqli_query($conn, "SELECT * FROM pembayaran WHERE peserta_id = '{$peserta['id']}' ORDER BY id DESC LIMIT 1");
$payment = mysqli_fetch_assoc($query_payment);

// Proses update formulir
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_formulir'])) {
    $update = mysqli_query($conn, "UPDATE peserta SET 
        nisn = '".mysqli_real_escape_string($conn, $_POST['nisn'])."',
        nik = '".mysqli_real_escape_string($conn, $_POST['nik'])."',
        nama_lengkap = '".mysqli_real_escape_string($conn, $_POST['nama_lengkap'])."',
        tempat_lahir = '".mysqli_real_escape_string($conn, $_POST['tempat_lahir'])."',
        tanggal_lahir = '".mysqli_real_escape_string($conn, $_POST['tanggal_lahir'])."',
        jenis_kelamin = '".mysqli_real_escape_string($conn, $_POST['jenis_kelamin'])."',
        agama = '".mysqli_real_escape_string($conn, $_POST['agama'])."',
        anak_ke = '".mysqli_real_escape_string($conn, $_POST['anak_ke'])."',
        jumlah_saudara = '".mysqli_real_escape_string($conn, $_POST['jumlah_saudara'])."',
        alamat = '".mysqli_real_escape_string($conn, $_POST['alamat'])."',
        rt_rw = '".mysqli_real_escape_string($conn, $_POST['rt_rw'])."',
        desa_kelurahan = '".mysqli_real_escape_string($conn, $_POST['desa_kelurahan'])."',
        kecamatan = '".mysqli_real_escape_string($conn, $_POST['kecamatan'])."',
        kabupaten_kota = '".mysqli_real_escape_string($conn, $_POST['kabupaten_kota'])."',
        kode_pos = '".mysqli_real_escape_string($conn, $_POST['kode_pos'])."',
        no_hp = '".mysqli_real_escape_string($conn, $_POST['no_hp'])."',
        ayah_nama = '".mysqli_real_escape_string($conn, $_POST['ayah_nama'])."',
        ayah_nik = '".mysqli_real_escape_string($conn, $_POST['ayah_nik'])."',
        ayah_tempat_lahir = '".mysqli_real_escape_string($conn, $_POST['ayah_tempat_lahir'])."',
        ayah_tanggal_lahir = '".mysqli_real_escape_string($conn, $_POST['ayah_tanggal_lahir'])."',
        ayah_pendidikan = '".mysqli_real_escape_string($conn, $_POST['ayah_pendidikan'])."',
        ayah_pekerjaan = '".mysqli_real_escape_string($conn, $_POST['ayah_pekerjaan'])."',
        ayah_penghasilan = '".mysqli_real_escape_string($conn, $_POST['ayah_penghasilan'])."',
        ayah_no_hp = '".mysqli_real_escape_string($conn, $_POST['ayah_no_hp'])."',
        ibu_nama = '".mysqli_real_escape_string($conn, $_POST['ibu_nama'])."',
        ibu_nik = '".mysqli_real_escape_string($conn, $_POST['ibu_nik'])."',
        ibu_tempat_lahir = '".mysqli_real_escape_string($conn, $_POST['ibu_tempat_lahir'])."',
        ibu_tanggal_lahir = '".mysqli_real_escape_string($conn, $_POST['ibu_tanggal_lahir'])."',
        ibu_pendidikan = '".mysqli_real_escape_string($conn, $_POST['ibu_pendidikan'])."',
        ibu_pekerjaan = '".mysqli_real_escape_string($conn, $_POST['ibu_pekerjaan'])."',
        ibu_penghasilan = '".mysqli_real_escape_string($conn, $_POST['ibu_penghasilan'])."',
        ibu_no_hp = '".mysqli_real_escape_string($conn, $_POST['ibu_no_hp'])."',
        wali_nama = '".mysqli_real_escape_string($conn, $_POST['wali_nama'])."',
        wali_nik = '".mysqli_real_escape_string($conn, $_POST['wali_nik'])."',
        wali_pendidikan = '".mysqli_real_escape_string($conn, $_POST['wali_pendidikan'])."',
        wali_pekerjaan = '".mysqli_real_escape_string($conn, $_POST['wali_pekerjaan'])."',
        wali_no_hp = '".mysqli_real_escape_string($conn, $_POST['wali_no_hp'])."',
        status_berkas = 'Menunggu Verifikasi'
        WHERE id = '{$peserta['id']}'");
    
    if ($update) {
        $success = "Data formulir berhasil disimpan!";
        header("Refresh:0");
    } else {
        $error = "Gagal menyimpan data: " . mysqli_error($conn);
    }
}

// Proses upload berkas
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_berkas'])) {
    $upload_dir = "uploads/";
    if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
    
    $files = ['ktp_ayah', 'ktp_ibu', 'akta_kelahiran', 'kartu_keluarga', 'sk_tk', 'pas_foto'];
    foreach ($files as $file) {
        if (isset($_FILES[$file]) && $_FILES[$file]['error'] == 0) {
            $ext = pathinfo($_FILES[$file]['name'], PATHINFO_EXTENSION);
            $filename = $peserta['id'] . "_" . $file . "_" . time() . "." . $ext;
            move_uploaded_file($_FILES[$file]['tmp_name'], $upload_dir . $filename);
            mysqli_query($conn, "UPDATE peserta SET $file = '$filename' WHERE id = '{$peserta['id']}'");
        }
    }
    
    mysqli_query($conn, "UPDATE peserta SET status_berkas = 'Menunggu Verifikasi' WHERE id = '{$peserta['id']}'");
    $success = "Berkas berhasil diupload! Menunggu verifikasi admin.";
    header("Refresh:0");
}

// Proses upload pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_pembayaran'])) {
    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] == 0) {
        $upload_dir = "uploads/";
        $ext = pathinfo($_FILES['bukti_pembayaran']['name'], PATHINFO_EXTENSION);
        $filename = $peserta['id'] . "_payment_" . time() . "." . $ext;
        move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $upload_dir . $filename);
        
        if ($payment) {
            mysqli_query($conn, "UPDATE pembayaran SET bukti_pembayaran = '$filename', status = 'Menunggu Verifikasi', tgl_pembayaran = CURDATE() WHERE id = '{$payment['id']}'");
        } else {
            mysqli_query($conn, "INSERT INTO pembayaran (peserta_id, jumlah, bukti_pembayaran, status, tgl_pembayaran) VALUES ('{$peserta['id']}', '150000', '$filename', 'Menunggu Verifikasi', CURDATE())");
        }
        $success = "Bukti pembayaran berhasil diupload!";
        header("Refresh:0");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta | PPDB MI Hidayatul Athfal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f9ff;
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
        .logout-btn {
            background: var(--danger);
            color: white !important;
            padding: 0.5rem 1rem;
            border-radius: 50px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary), #2d7a4a);
            border-radius: 20px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            flex-wrap: wrap;
        }
        .status-badge {
            display: inline-block;
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-verified { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        .status-approved { background: #cce5ff; color: #004085; }
        
        /* Progress Steps */
        .progress-steps {
            display: flex;
            justify-content: space-between;
            background: white;
            padding: 1.5rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        .step {
            text-align: center;
            flex: 1;
            min-width: 100px;
        }
        .step .circle {
            width: 45px;
            height: 45px;
            background: #e0e8e0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-weight: bold;
        }
        .step.active .circle { background: var(--primary); color: white; }
        .step.completed .circle { background: var(--success); color: white; }
        .step .label { font-size: 0.8rem; font-weight: 500; }
        .step.active .label { color: var(--primary); font-weight: bold; }
        
        /* Form Sections */
        .form-section {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .form-section h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--secondary);
            display: inline-block;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        .form-group {
            margin-bottom: 0.8rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.3rem;
            font-weight: 500;
            font-size: 0.85rem;
            color: #555;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 0.7rem;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 0.9rem;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: var(--primary);
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #0e4a2c; }
        .btn-success { background: var(--success); color: white; }
        .btn-warning { background: var(--secondary); color: #333; }
        .file-info {
            font-size: 0.8rem;
            color: #666;
            margin-top: 0.2rem;
        }
        .info-card {
            background: #e8f4fd;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            border-left: 4px solid var(--info);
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
            .progress-steps { flex-direction: column; gap: 1rem; }
            .step { display: flex; align-items: center; gap: 1rem; }
            .step .circle { margin: 0; }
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
                    <p>Dashboard Peserta</p>
                </div>
            </div>
            <ul class="nav-menu">
                <li><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <div class="dashboard-header">
            <div>
                <h2><i class="fas fa-user-graduate"></i> Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?></h2>
                <p>No. Pendaftaran: <?php echo $peserta['no_pendaftaran']; ?></p>
            </div>
            <div>
                <span class="status-badge <?php echo $peserta['status_pendaftaran'] == 'Menunggu' ? 'status-pending' : ($peserta['status_pendaftaran'] == 'Diterima' ? 'status-approved' : 'status-rejected'); ?>">
                    <i class="fas fa-clock"></i> <?php echo $peserta['status_pendaftaran']; ?>
                </span>
            </div>
        </div>

        <!-- Progress Steps -->
        <div class="progress-steps">
            <div class="step <?php echo $peserta['status_berkas'] != 'Belum Upload' ? 'completed' : 'active'; ?>">
                <div class="circle">1</div>
                <div class="label">Isi Formulir</div>
            </div>
            <div class="step <?php echo $peserta['status_berkas'] == 'Menunggu Verifikasi' ? 'active' : ($peserta['status_berkas'] == 'Valid' ? 'completed' : ''); ?>">
                <div class="circle">2</div>
                <div class="label">Upload Berkas</div>
            </div>
            <div class="step <?php echo $peserta['status_berkas'] == 'Valid' ? 'active' : ($payment && $payment['status'] == 'Lunas' ? 'completed' : ''); ?>">
                <div class="circle">3</div>
                <div class="label">Verifikasi</div>
            </div>
            <div class="step <?php echo $payment && $payment['status'] == 'Lunas' ? 'active' : ''; ?>">
                <div class="circle">4</div>
                <div class="label">Pembayaran</div>
            </div>
            <div class="step <?php echo $peserta['status_pendaftaran'] != 'Menunggu' ? 'completed' : ''; ?>">
                <div class="circle">5</div>
                <div class="label">Pengumuman</div>
            </div>
        </div>

        <?php if(isset($success)): ?>
            <div class="info-card" style="background: #d4edda; border-left-color: var(--success);">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div class="info-card" style="background: #f8d7da; border-left-color: var(--danger);">❌ <?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Formulir Pendaftaran -->
        <div class="form-section">
            <h3><i class="fas fa-edit"></i> A. Isi Formulir Pendaftaran</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group"><label>NISN</label><input type="text" name="nisn" value="<?php echo $peserta['nisn']; ?>"></div>
                    <div class="form-group"><label>NIK</label><input type="text" name="nik" value="<?php echo $peserta['nik']; ?>"></div>
                    <div class="form-group"><label>Nama Lengkap *</label><input type="text" name="nama_lengkap" value="<?php echo $peserta['nama_lengkap']; ?>" required></div>
                    <div class="form-group"><label>Tempat Lahir</label><input type="text" name="tempat_lahir" value="<?php echo $peserta['tempat_lahir']; ?>"></div>
                    <div class="form-group"><label>Tanggal Lahir</label><input type="date" name="tanggal_lahir" value="<?php echo $peserta['tanggal_lahir']; ?>"></div>
                    <div class="form-group"><label>Jenis Kelamin</label><select name="jenis_kelamin"><option>Laki-laki</option><option>Perempuan</option></select></div>
                    <div class="form-group"><label>Agama</label><select name="agama"><option>Islam</option><option>Kristen</option><option>Katolik</option><option>Hindu</option><option>Buddha</option></select></div>
                    <div class="form-group"><label>Anak ke-</label><input type="number" name="anak_ke" value="<?php echo $peserta['anak_ke']; ?>"></div>
                    <div class="form-group"><label>Jumlah Saudara</label><input type="number" name="jumlah_saudara" value="<?php echo $peserta['jumlah_saudara']; ?>"></div>
                    <div class="form-group"><label>Alamat</label><textarea name="alamat" rows="2"><?php echo $peserta['alamat']; ?></textarea></div>
                    <div class="form-group"><label>RT/RW</label><input type="text" name="rt_rw" value="<?php echo $peserta['rt_rw']; ?>"></div>
                    <div class="form-group"><label>Desa/Kelurahan</label><input type="text" name="desa_kelurahan" value="<?php echo $peserta['desa_kelurahan']; ?>"></div>
                    <div class="form-group"><label>Kecamatan</label><input type="text" name="kecamatan" value="<?php echo $peserta['kecamatan']; ?>"></div>
                    <div class="form-group"><label>Kabupaten/Kota</label><input type="text" name="kabupaten_kota" value="<?php echo $peserta['kabupaten_kota']; ?>"></div>
                    <div class="form-group"><label>Kode Pos</label><input type="text" name="kode_pos" value="<?php echo $peserta['kode_pos']; ?>"></div>
                    <div class="form-group"><label>No. HP/WA</label><input type="text" name="no_hp" value="<?php echo $peserta['no_hp']; ?>"></div>
                </div>
                
                <h4 style="margin: 1rem 0 0.5rem; color: var(--primary);"><i class="fas fa-user-friends"></i> Data Ayah</h4>
                <div class="form-grid">
                    <div class="form-group"><label>Nama Ayah</label><input type="text" name="ayah_nama" value="<?php echo $peserta['ayah_nama']; ?>"></div>
                    <div class="form-group"><label>NIK Ayah</label><input type="text" name="ayah_nik" value="<?php echo $peserta['ayah_nik']; ?>"></div>
                    <div class="form-group"><label>Tempat Lahir Ayah</label><input type="text" name="ayah_tempat_lahir" value="<?php echo $peserta['ayah_tempat_lahir']; ?>"></div>
                    <div class="form-group"><label>Tanggal Lahir Ayah</label><input type="date" name="ayah_tanggal_lahir" value="<?php echo $peserta['ayah_tanggal_lahir']; ?>"></div>
                    <div class="form-group"><label>Pendidikan</label><input type="text" name="ayah_pendidikan" value="<?php echo $peserta['ayah_pendidikan']; ?>"></div>
                    <div class="form-group"><label>Pekerjaan</label><input type="text" name="ayah_pekerjaan" value="<?php echo $peserta['ayah_pekerjaan']; ?>"></div>
                    <div class="form-group"><label>Penghasilan</label><select name="ayah_penghasilan"><option>< Rp 1.000.000</option><option>Rp 1-2 Juta</option><option>Rp 2-5 Juta</option><option>> Rp 5 Juta</option></select></div>
                    <div class="form-group"><label>No. HP Ayah</label><input type="text" name="ayah_no_hp" value="<?php echo $peserta['ayah_no_hp']; ?>"></div>
                </div>

                <h4 style="margin: 1rem 0 0.5rem; color: var(--primary);"><i class="fas fa-user-friends"></i> Data Ibu</h4>
                <div class="form-grid">
                    <div class="form-group"><label>Nama Ibu</label><input type="text" name="ibu_nama" value="<?php echo $peserta['ibu_nama']; ?>"></div>
                    <div class="form-group"><label>NIK Ibu</label><input type="text" name="ibu_nik" value="<?php echo $peserta['ibu_nik']; ?>"></div>
                    <div class="form-group"><label>Tempat Lahir Ibu</label><input type="text" name="ibu_tempat_lahir" value="<?php echo $peserta['ibu_tempat_lahir']; ?>"></div>
                    <div class="form-group"><label>Tanggal Lahir Ibu</label><input type="date" name="ibu_tanggal_lahir" value="<?php echo $peserta['ibu_tanggal_lahir']; ?>"></div>
                    <div class="form-group"><label>Pendidikan</label><input type="text" name="ibu_pendidikan" value="<?php echo $peserta['ibu_pendidikan']; ?>"></div>
                    <div class="form-group"><label>Pekerjaan</label><input type="text" name="ibu_pekerjaan" value="<?php echo $peserta['ibu_pekerjaan']; ?>"></div>
                    <div class="form-group"><label>Penghasilan</label><select name="ibu_penghasilan"><option>< Rp 1.000.000</option><option>Rp 1-2 Juta</option><option>Rp 2-5 Juta</option><option>> Rp 5 Juta</option></select></div>
                    <div class="form-group"><label>No. HP Ibu</label><input type="text" name="ibu_no_hp" value="<?php echo $peserta['ibu_no_hp']; ?>"></div>
                </div>

                <h4 style="margin: 1rem 0 0.5rem; color: var(--primary);"><i class="fas fa-user-tie"></i> Data Wali (Opsional)</h4>
                <div class="form-grid">
                    <div class="form-group"><label>Nama Wali</label><input type="text" name="wali_nama" value="<?php echo $peserta['wali_nama']; ?>"></div>
                    <div class="form-group"><label>NIK Wali</label><input type="text" name="wali_nik" value="<?php echo $peserta['wali_nik']; ?>"></div>
                    <div class="form-group"><label>Pendidikan</label><input type="text" name="wali_pendidikan" value="<?php echo $peserta['wali_pendidikan']; ?>"></div>
                    <div class="form-group"><label>Pekerjaan</label><input type="text" name="wali_pekerjaan" value="<?php echo $peserta['wali_pekerjaan']; ?>"></div>
                    <div class="form-group"><label>No. HP Wali</label><input type="text" name="wali_no_hp" value="<?php echo $peserta['wali_no_hp']; ?>"></div>
                </div>
                
                <button type="submit" name="update_formulir" class="btn btn-primary" style="margin-top: 1rem;"><i class="fas fa-save"></i> Simpan Formulir</button>
            </form>
        </div>

        <!-- Upload Berkas -->
        <div class="form-section">
            <h3><i class="fas fa-upload"></i> B. Upload Berkas Persyaratan</h3>
            <div class="info-card"><i class="fas fa-info-circle"></i> Format file: JPG, PNG, PDF (Max 2MB)</div>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group"><label>KTP Ayah *</label><input type="file" name="ktp_ayah" accept=".jpg,.png,.pdf"></div>
                    <div class="form-group"><label>KTP Ibu *</label><input type="file" name="ktp_ibu" accept=".jpg,.png,.pdf"></div>
                    <div class="form-group"><label>Akta Kelahiran *</label><input type="file" name="akta_kelahiran" accept=".jpg,.png,.pdf"></div>
                    <div class="form-group"><label>Kartu Keluarga *</label><input type="file" name="kartu_keluarga" accept=".jpg,.png,.pdf"></div>
                    <div class="form-group"><label>Surat Keterangan TK (Opsional)</label><input type="file" name="sk_tk" accept=".jpg,.png,.pdf"></div>
                    <div class="form-group"><label>Pas Foto 3x4 *</label><input type="file" name="pas_foto" accept=".jpg,.png"></div>
                </div>
                <button type="submit" name="upload_berkas" class="btn btn-primary"><i class="fas fa-cloud-upload-alt"></i> Upload Berkas</button>
            </form>
            <div class="file-info" style="margin-top: 0.5rem;">Status Berkas: <strong><?php echo $peserta['status_berkas']; ?></strong></div>
            <?php if($peserta['catatan_admin']): ?>
                <div class="info-card" style="margin-top: 1rem; background: #fff3cd;"><i class="fas fa-comment"></i> Catatan Admin: <?php echo $peserta['catatan_admin']; ?></div>
            <?php endif; ?>
        </div>

        <!-- Pembayaran -->
        <div class="form-section">
            <h3><i class="fas fa-money-bill-wave"></i> C. Pembayaran</h3>
            <div class="info-card">
                <strong>Biaya Pendaftaran: Rp 150.000</strong><br>
                Transfer ke Bank Syariah Indonesia (BSI) No. Rekening: 1234567890 a.n. Yayasan Hidayatul Athfal
            </div>
            <?php if($payment && $payment['status'] == 'Lunas'): ?>
                <div class="info-card" style="background: #d4edda;"><i class="fas fa-check-circle"></i> Pembayaran LUNAS pada <?php echo $payment['tgl_verifikasi']; ?></div>
            <?php else: ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group"><label>Upload Bukti Transfer</label><input type="file" name="bukti_pembayaran" accept=".jpg,.png,.pdf" required></div>
                    <button type="submit" name="upload_pembayaran" class="btn btn-primary"><i class="fas fa-upload"></i> Upload Bukti Pembayaran</button>
                </form>
                <?php if($payment): ?>
                    <div class="file-info" style="margin-top: 0.5rem;">Status: <strong><?php echo $payment['status']; ?></strong></div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 MI Hidayatul Athfal Cinere - PPDB Online</p>
    </footer>
</body>
</html>