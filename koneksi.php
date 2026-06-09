<?php
// koneksi.php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'ppdb_mi_hayatul_athfal';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Fungsi untuk mendapatkan data pengaturan
function getSetting($conn, $nama) {
    $query = mysqli_query($conn, "SELECT nilai FROM pengaturan WHERE nama_pengaturan = '$nama'");
    if ($row = mysqli_fetch_assoc($query)) {
        return $row['nilai'];
    }
    return '';
}

// Fungsi untuk mendapatkan timeline
function getTimeline($conn) {
    $query = mysqli_query($conn, "SELECT * FROM timeline WHERE status = 'aktif' ORDER BY urutan ASC");
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}

// Fungsi untuk mendapatkan pengumuman
function getPengumuman($conn) {
    $query = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY created_at DESC");
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    return $data;
}
?>