<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Update status berkas peserta
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_berkas'])) {
    $peserta_id = $_POST['peserta_id'];
    $status_berkas = $_POST['status_berkas'];
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan_admin']);
    
    mysqli_query($conn, "UPDATE peserta SET 
        status_berkas = '$status_berkas',
        catatan_admin = '$catatan',
        tgl_verifikasi = CURDATE()
        WHERE id = '$peserta_id'");
    
    $success = "Status berkas berhasil diupdate!";
}

// Update status pendaftaran
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $peserta_id = $_POST['peserta_id'];
    $status_pendaftaran = $_POST['status_pendaftaran'];
    
    mysqli_query($conn, "UPDATE peserta SET 
        status_pendaftaran = '$status_pendaftaran'
        WHERE id = '$peserta_id'");
    
    $success = "Status pendaftaran berhasil diupdate!";
}

// Update status pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_payment'])) {
    $payment_id = $_POST['payment_id'];
    $status = $_POST['payment_status'];
    $catatan = mysqli_real_escape_string($conn, $_POST['payment_catatan']);
    
    mysqli_query($conn, "UPDATE pembayaran SET 
        status = '$status',
        catatan = '$catatan',
        tgl_verifikasi = CURDATE()
        WHERE id = '$payment_id'");
    
    $success = "Status pembayaran berhasil diupdate!";
}

// Update pengumuman
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_pengumuman'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $jenis = $_POST['jenis'];
    
    mysqli_query($conn, "INSERT INTO pengumuman (judul, isi, jenis, created_by) VALUES ('$judul', '$isi', '$jenis', '{$_SESSION['nama']}')");
    $success = "Pengumuman berhasil ditambahkan!";
}

// Update timeline
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_timeline'])) {
    $timeline_id = $_POST['timeline_id'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $urutan = $_POST['urutan'];
    
    mysqli_query($conn, "UPDATE timeline SET 
        judul = '$judul', 
        deskripsi = '$deskripsi', 
        tanggal_mulai = '$tanggal_mulai', 
        tanggal_selesai = '$tanggal_selesai',
        urutan = '$urutan',
        updated_by = '{$_SESSION['nama']}'
        WHERE id = '$timeline_id'");
    
    $success = "Timeline berhasil diupdate!";
}

// Ambil data peserta
$peserta_list = mysqli_query($conn, "SELECT * FROM peserta ORDER BY id DESC");

// Ambil data pembayaran
$payment_list = mysqli_query($conn, "SELECT p.*, ps.nama_lengkap, ps.no_pendaftaran 
    FROM pembayaran p 
    JOIN peserta ps ON p.peserta_id = ps.id 
    ORDER BY p.tgl_pembayaran DESC");

// Ambil data pengumuman
$pengumuman_list = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY created_at DESC");

// Ambil data timeline
$timeline_list = mysqli_query($conn, "SELECT * FROM timeline ORDER BY urutan ASC");

// Hitung statistik
$total_peserta = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peserta"));
$menunggu_verifikasi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peserta WHERE status_berkas = 'Menunggu Verifikasi'"));
$valid = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peserta WHERE status_berkas = 'Valid'"));
$tidak_valid = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peserta WHERE status_berkas = 'Tidak Valid'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | PPDB MI Hidayatul Athfal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f9ff;
        }
        :root { --primary: #1a5f3a; --secondary: #e8a735; --success: #2ecc71; --danger: #e74c3c; --info: #3498db; }
        
        .header {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar {
            max-width: 1400px;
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
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        .logo-text h1 { font-size: 1.2rem; color: var(--primary); }
        .logout-btn {
            background: var(--danger);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            text-decoration: none;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary), #2d7a4a);
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            color: white;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1rem;
        }
        
        /* Statistik Grid */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .stat-card h3 { font-size: 2rem; color: var(--primary); }
        .stat-card p { color: #666; }
        
        .section-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .section-card h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--secondary);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            overflow-x: auto;
            display: block;
        }
        th, td {
            padding: 0.8rem;
            text-align: left;
            border-bottom: 1px solid #e0e8e0;
        }
        th {
            background: #f8f9fa;
            color: var(--primary);
            font-weight: 600;
        }
        tr:hover {
            background: #f9f9f9;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.8rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .status-menunggu { background: #fff3cd; color: #856404; }
        .status-valid { background: #d4edda; color: #155724; }
        .status-tidak-valid { background: #f8d7da; color: #721c24; }
        .status-diterima { background: #d4edda; color: #155724; }
        .status-ditolak { background: #f8d7da; color: #721c24; }
        .status-lunas { background: #d4edda; color: #155724; }
        
        .btn {
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 0.8rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-success { background: var(--success); color: white; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-warning { background: var(--secondary); color: #333; }
        .btn-info { background: var(--info); color: white; }
        .btn-sm { padding: 0.25rem 0.6rem; font-size: 0.75rem; }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            max-width: 800px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--secondary);
        }
        .modal-header h3 { color: var(--primary); }
        .close-modal {
            font-size: 1.5rem;
            cursor: pointer;
            color: #999;
        }
        .close-modal:hover { color: var(--danger); }
        
        /* Dokumen Grid */
        .dokumen-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin: 1rem 0;
        }
        .dokumen-card {
            border: 1px solid #e0e8e0;
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
        }
        .dokumen-card i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        .dokumen-card .file-name {
            font-size: 0.7rem;
            color: #666;
            word-break: break-all;
            margin: 0.5rem 0;
        }
        .preview-link {
            display: inline-block;
            margin-top: 0.5rem;
            padding: 0.3rem 0.8rem;
            background: var(--info);
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.75rem;
        }
        .preview-link:hover { background: #2980b9; }
        
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.3rem;
            font-weight: 500;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 0.6rem;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .footer {
            background: #1a1a2e;
            color: white;
            text-align: center;
            padding: 1.5rem;
            margin-top: 2rem;
        }
        
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 1rem; text-align: center; }
            .container { padding: 1rem; }
            table { font-size: 0.7rem; }
            th, td { padding: 0.3rem; }
            .btn-sm { font-size: 0.65rem; }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="logo">
                <img src="mi logo.jpg" alt="Logo" class="logo-gambar" onerror="this.src='https://via.placeholder.com/50'">
                <div class="logo-text">
                    <h1>Admin Panel PPDB</h1>
                    <p>MI Hidayatul Athfal Cinere</p>
                </div>
            </div>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <div class="container">
        <div class="dashboard-header">
            <h2><i class="fas fa-user-shield"></i> Selamat Datang, <?php echo $_SESSION['nama']; ?></h2>
            <p>Kelola data pendaftar, verifikasi berkas, pembayaran, dan pengumuman</p>
        </div>

        <?php if(isset($success)): ?>
            <div class="alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Statistik -->
        <div class="stat-grid">
            <div class="stat-card">
                <h3><?php echo $total_peserta; ?></h3>
                <p><i class="fas fa-users"></i> Total Pendaftar</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $menunggu_verifikasi; ?></h3>
                <p><i class="fas fa-clock"></i> Menunggu Verifikasi</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $valid; ?></h3>
                <p><i class="fas fa-check-circle"></i> Berkas Valid</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $tidak_valid; ?></h3>
                <p><i class="fas fa-times-circle"></i> Berkas Tidak Valid</p>
            </div>
        </div>

        <!-- Daftar Peserta -->
        <div class="section-card">
            <h3><i class="fas fa-users"></i> Daftar Peserta Didik</h3>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Pendaftaran</th>
                            <th>Nama Lengkap</th>
                            <th>Tgl Daftar</th>
                            <th>Status Berkas</th>
                            <th>Status Pendaftaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($p = mysqli_fetch_assoc($peserta_list)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $p['no_pendaftaran']; ?></td>
                            <td><?php echo $p['nama_lengkap']; ?></td>
                            <td><?php echo $p['tgl_daftar']; ?></td>
                            <td>
                                <span class="status-badge <?php echo $p['status_berkas'] == 'Valid' ? 'status-valid' : ($p['status_berkas'] == 'Tidak Valid' ? 'status-tidak-valid' : 'status-menunggu'); ?>">
                                    <?php echo $p['status_berkas'] ?: 'Belum Upload'; ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $p['status_pendaftaran'] == 'Diterima' ? 'status-valid' : ($p['status_pendaftaran'] == 'Ditolak' ? 'status-tidak-valid' : 'status-menunggu'); ?>">
                                    <?php echo $p['status_pendaftaran']; ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-info btn-sm" onclick="lihatBerkas(<?php echo $p['id']; ?>, '<?php echo $p['nama_lengkap']; ?>')">
                                    <i class="fas fa-eye"></i> Lihat Berkas
                                </button>
                                <button class="btn btn-warning btn-sm" onclick="verifikasiBerkas(<?php echo $p['id']; ?>, '<?php echo $p['nama_lengkap']; ?>', '<?php echo $p['status_berkas']; ?>', '<?php echo addslashes($p['catatan_admin']); ?>')">
                                    <i class="fas fa-check-double"></i> Verifikasi
                                </button>
                                <button class="btn btn-primary btn-sm" onclick="verifikasiPendaftaran(<?php echo $p['id']; ?>, '<?php echo $p['nama_lengkap']; ?>', '<?php echo $p['status_pendaftaran']; ?>')">
                                    <i class="fas fa-graduation-cap"></i> Status Lulus
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Verifikasi Pembayaran -->
        <div class="section-card">
            <h3><i class="fas fa-money-bill"></i> Verifikasi Pembayaran</h3>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Pendaftaran</th>
                            <th>Nama</th>
                            <th>Jumlah</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($pay = mysqli_fetch_assoc($payment_list)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $pay['no_pendaftaran']; ?></td>
                            <td><?php echo $pay['nama_lengkap']; ?></td>
                            <td>Rp <?php echo number_format($pay['jumlah'], 0, ',', '.'); ?></td>
                            <td><a href="uploads/<?php echo $pay['bukti_pembayaran']; ?>" target="_blank" class="btn btn-info btn-sm">Lihat Bukti</a></td>
                            <td>
                                <span class="status-badge <?php echo $pay['status'] == 'Lunas' ? 'status-valid' : ($pay['status'] == 'Ditolak' ? 'status-tidak-valid' : 'status-menunggu'); ?>">
                                    <?php echo $pay['status']; ?>
                                </span>
                            </td>
                            <td>
                                <button onclick="showPaymentModal(<?php echo $pay['id']; ?>, '<?php echo $pay['status']; ?>', '<?php echo addslashes($pay['catatan']); ?>')" class="btn btn-warning btn-sm">
                                    <i class="fas fa-check-circle"></i> Verifikasi
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if(mysqli_num_rows($payment_list) == 0): ?>
                            <tr><td colspan="7" style="text-align:center;">Belum ada data pembayaran</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kelola Pengumuman -->
        <div class="section-card">
            <h3><i class="fas fa-bullhorn"></i> Kelola Pengumuman</h3>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group"><label>Judul Pengumuman</label><input type="text" name="judul" required></div>
                    <div class="form-group"><label>Jenis</label><select name="jenis"><option value="umum">Umum</option><option value="admin">Admin</option></select></div>
                </div>
                <div class="form-group"><label>Isi Pengumuman</label><textarea name="isi" rows="3" required></textarea></div>
                <button type="submit" name="update_pengumuman" class="btn btn-success"><i class="fas fa-plus"></i> Tambah Pengumuman</button>
            </form>
            <hr style="margin: 1rem 0;">
            <h4>Daftar Pengumuman</h4>
            <?php while($peng = mysqli_fetch_assoc($pengumuman_list)): ?>
                <div style="border:1px solid #ddd; border-radius:10px; padding:0.8rem; margin-bottom:0.5rem;">
                    <strong><?php echo $peng['judul']; ?></strong> (<?php echo $peng['jenis']; ?>) - <?php echo $peng['created_at']; ?>
                    <p><?php echo $peng['isi']; ?></p>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Kelola Timeline / Jadwal -->
        <div class="section-card">
            <h3><i class="fas fa-calendar-alt"></i> Kelola Timeline PPDB</h3>
            <?php while($tl = mysqli_fetch_assoc($timeline_list)): ?>
            <form method="POST" style="border:1px solid #e0e8e0; border-radius:12px; padding:1rem; margin-bottom:1rem;">
                <input type="hidden" name="timeline_id" value="<?php echo $tl['id']; ?>">
                <div class="form-row">
                    <div class="form-group"><label>Judul</label><input type="text" name="judul" value="<?php echo $tl['judul']; ?>" required></div>
                    <div class="form-group"><label>Urutan</label><input type="number" name="urutan" value="<?php echo $tl['urutan']; ?>"></div>
                </div>
                <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" rows="2"><?php echo $tl['deskripsi']; ?></textarea></div>
                <div class="form-row">
                    <div class="form-group"><label>Tanggal Mulai</label><input type="date" name="tanggal_mulai" value="<?php echo $tl['tanggal_mulai']; ?>"></div>
                    <div class="form-group"><label>Tanggal Selesai</label><input type="date" name="tanggal_selesai" value="<?php echo $tl['tanggal_selesai']; ?>"></div>
                </div>
                <button type="submit" name="update_timeline" class="btn btn-warning"><i class="fas fa-save"></i> Update Timeline</button>
            </form>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Modal Lihat Berkas -->
    <div id="modalLihatBerkas" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-file-alt"></i> Dokumen Peserta: <span id="modalNamaPeserta"></span></h3>
                <span class="close-modal" onclick="closeModal('modalLihatBerkas')">&times;</span>
            </div>
            <div id="dokumenList" class="dokumen-grid">
                <!-- Data dokumen akan diisi oleh JavaScript -->
            </div>
        </div>
    </div>

    <!-- Modal Verifikasi Berkas -->
    <div id="modalVerifikasi" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-check-circle"></i> Verifikasi Berkas</h3>
                <span class="close-modal" onclick="closeModal('modalVerifikasi')">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="peserta_id" id="verif_peserta_id">
                <div class="form-group">
                    <label>Nama Peserta</label>
                    <input type="text" id="verif_nama" readonly style="background:#f5f5f5;">
                </div>
                <div class="form-group">
                    <label>Status Berkas</label>
                    <select name="status_berkas" id="verif_status_berkas">
                        <option value="Menunggu Verifikasi">⏳ Menunggu Verifikasi</option>
                        <option value="Valid">✅ Valid - Berkas Lengkap</option>
                        <option value="Tidak Valid">❌ Tidak Valid - Perbaiki Berkas</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Catatan Admin (untuk peserta)</label>
                    <textarea name="catatan_admin" id="verif_catatan" rows="3" placeholder="Berikan catatan untuk peserta (misal: file kurang jelas, dokumen kurang lengkap, dll)"></textarea>
                </div>
                <button type="submit" name="update_berkas" class="btn btn-success" style="width:100%; padding:0.8rem;">
                    <i class="fas fa-save"></i> Simpan Verifikasi
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Verifikasi Pendaftaran (Status Lulus) -->
    <div id="modalPendaftaran" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-graduation-cap"></i> Verifikasi Status Kelulusan</h3>
                <span class="close-modal" onclick="closeModal('modalPendaftaran')">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="peserta_id" id="pendaftaran_peserta_id">
                <div class="form-group">
                    <label>Nama Peserta</label>
                    <input type="text" id="pendaftaran_nama" readonly style="background:#f5f5f5;">
                </div>
                <div class="form-group">
                    <label>Status Pendaftaran / Kelulusan</label>
                    <select name="status_pendaftaran" id="pendaftaran_status">
                        <option value="Menunggu">⏳ Menunggu</option>
                        <option value="Diterima">✅ DITERIMA</option>
                        <option value="Ditolak">❌ DITOLAK</option>
                    </select>
                </div>
                <button type="submit" name="update_status" class="btn btn-success" style="width:100%; padding:0.8rem;">
                    <i class="fas fa-save"></i> Simpan Status Kelulusan
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Verifikasi Pembayaran -->
    <div id="paymentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-money-bill"></i> Verifikasi Pembayaran</h3>
                <span class="close-modal" onclick="closeModal('paymentModal')">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="payment_id" id="payment_id">
                <div class="form-group">
                    <label>Status Pembayaran</label>
                    <select name="payment_status" id="payment_status">
                        <option value="Menunggu Verifikasi">⏳ Menunggu Verifikasi</option>
                        <option value="Lunas">✅ Lunas</option>
                        <option value="Ditolak">❌ Ditolak</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Catatan</label>
                    <textarea name="payment_catatan" id="payment_catatan" rows="2" placeholder="Alasan jika ditolak"></textarea>
                </div>
                <button type="submit" name="update_payment" class="btn btn-success" style="width:100%; padding:0.8rem;">Simpan</button>
            </form>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 MI Hidayatul Athfal Cinere - Admin Panel PPDB</p>
    </footer>

    <script>
        // Data peserta untuk ditampilkan
        const pesertaData = <?php 
            $data = [];
            $query2 = mysqli_query($conn, "SELECT id, nama_lengkap, ktp_ayah, ktp_ibu, akta_kelahiran, kartu_keluarga, sk_tk, pas_foto FROM peserta");
            while($row = mysqli_fetch_assoc($query2)) {
                $data[$row['id']] = $row;
            }
            echo json_encode($data);
        ?>;

        // Fungsi lihat berkas
        function lihatBerkas(id, nama) {
            document.getElementById('modalNamaPeserta').innerText = nama;
            const peserta = pesertaData[id];
            
            const dokumenList = [
                { nama: 'KTP Ayah', field: 'ktp_ayah', icon: 'fas fa-id-card' },
                { nama: 'KTP Ibu', field: 'ktp_ibu', icon: 'fas fa-id-card' },
                { nama: 'Akta Kelahiran', field: 'akta_kelahiran', icon: 'fas fa-baby-carriage' },
                { nama: 'Kartu Keluarga', field: 'kartu_keluarga', icon: 'fas fa-users' },
                { nama: 'SK TK (Opsional)', field: 'sk_tk', icon: 'fas fa-school' },
                { nama: 'Pas Foto', field: 'pas_foto', icon: 'fas fa-camera' }
            ];
            
            let html = '';
            dokumenList.forEach(dok => {
                const file = peserta[dok.field];
                if (file && file !== '') {
                    html += `
                        <div class="dokumen-card">
                            <i class="${dok.icon}"></i>
                            <h4>${dok.nama}</h4>
                            <div class="file-name">${file}</div>
                            <a href="uploads/${file}" target="_blank" class="preview-link">
                                <i class="fas fa-external-link-alt"></i> Lihat / Download
                            </a>
                        </div>
                    `;
                } else {
                    html += `
                        <div class="dokumen-card" style="opacity:0.6; background:#f8f9fa;">
                            <i class="${dok.icon}"></i>
                            <h4>${dok.nama}</h4>
                            <div class="file-name">Belum diupload</div>
                            <span class="preview-link" style="background:#999; cursor:not-allowed;">
                                <i class="fas fa-ban"></i> Tidak Ada
                            </span>
                        </div>
                    `;
                }
            });
            
            document.getElementById('dokumenList').innerHTML = html;
            document.getElementById('modalLihatBerkas').style.display = 'flex';
        }
        
        // Fungsi verifikasi berkas
        function verifikasiBerkas(id, nama, statusBerkas, catatan) {
            document.getElementById('verif_peserta_id').value = id;
            document.getElementById('verif_nama').value = nama;
            document.getElementById('verif_status_berkas').value = statusBerkas || 'Menunggu Verifikasi';
            document.getElementById('verif_catatan').value = catatan || '';
            document.getElementById('modalVerifikasi').style.display = 'flex';
        }
        
        // Fungsi verifikasi pendaftaran (kelulusan)
        function verifikasiPendaftaran(id, nama, status) {
            document.getElementById('pendaftaran_peserta_id').value = id;
            document.getElementById('pendaftaran_nama').value = nama;
            document.getElementById('pendaftaran_status').value = status || 'Menunggu';
            document.getElementById('modalPendaftaran').style.display = 'flex';
        }
        
        // Fungsi verifikasi pembayaran
        function showPaymentModal(id, status, catatan) {
            document.getElementById('payment_id').value = id;
            document.getElementById('payment_status').value = status;
            document.getElementById('payment_catatan').value = catatan || '';
            document.getElementById('paymentModal').style.display = 'flex';
        }
        
        // Fungsi close modal
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Close modal jika klik di luar area
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>