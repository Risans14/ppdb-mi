-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Jun 2026 pada 05.35
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ppdb_mi_hayatul_athfal`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `peserta_id` int(11) NOT NULL,
  `jumlah` decimal(10,2) DEFAULT 150000.00,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status` enum('Belum Bayar','Menunggu Verifikasi','Lunas','Ditolak') DEFAULT 'Belum Bayar',
  `tgl_pembayaran` date DEFAULT NULL,
  `tgl_verifikasi` date DEFAULT NULL,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `nama_pengaturan` varchar(100) DEFAULT NULL,
  `nilai` text DEFAULT NULL,
  `tipe` enum('text','textarea','file') DEFAULT 'text',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_pengaturan`, `nilai`, `tipe`, `updated_at`) VALUES
(1, 'alamat_sekolah', 'Jl. Persahabatan Gg. Madrasah No. 9 RT 06/02, Kec. Cinere, Kota Depok, Jawa Barat 16514', 'text', '2026-06-09 02:56:07'),
(2, 'no_telepon', '(021) 12345678', 'text', '2026-06-09 02:56:07'),
(3, 'no_whatsapp', '081234567890', 'text', '2026-06-09 02:56:07'),
(4, 'email_sekolah', 'ppdb@mihidayatulathfal.sch.id', 'text', '2026-06-09 02:56:07'),
(5, 'google_maps_link', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.123456789!2d106.781234!3d-6.345678!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e1234567890b%3A0x1234567890abcdef!2sJl.%20Persahabatan%20Gg.%20Madrasah%20No.9%2C%20Cinere%2C%20Kota%20Depok!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid', 'text', '2026-06-09 02:56:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `jenis` enum('umum','admin') DEFAULT 'umum',
  `created_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `peserta`
--

CREATE TABLE `peserta` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `no_pendaftaran` varchar(20) DEFAULT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `agama` varchar(20) DEFAULT NULL,
  `anak_ke` int(2) DEFAULT NULL,
  `jumlah_saudara` int(2) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `rt_rw` varchar(20) DEFAULT NULL,
  `desa_kelurahan` varchar(50) DEFAULT NULL,
  `kecamatan` varchar(50) DEFAULT NULL,
  `kabupaten_kota` varchar(50) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `ayah_nama` varchar(100) DEFAULT NULL,
  `ayah_nik` varchar(20) DEFAULT NULL,
  `ayah_tempat_lahir` varchar(50) DEFAULT NULL,
  `ayah_tanggal_lahir` date DEFAULT NULL,
  `ayah_pendidikan` varchar(50) DEFAULT NULL,
  `ayah_pekerjaan` varchar(50) DEFAULT NULL,
  `ayah_penghasilan` varchar(50) DEFAULT NULL,
  `ayah_no_hp` varchar(15) DEFAULT NULL,
  `ibu_nama` varchar(100) DEFAULT NULL,
  `ibu_nik` varchar(20) DEFAULT NULL,
  `ibu_tempat_lahir` varchar(50) DEFAULT NULL,
  `ibu_tanggal_lahir` date DEFAULT NULL,
  `ibu_pendidikan` varchar(50) DEFAULT NULL,
  `ibu_pekerjaan` varchar(50) DEFAULT NULL,
  `ibu_penghasilan` varchar(50) DEFAULT NULL,
  `ibu_no_hp` varchar(15) DEFAULT NULL,
  `wali_nama` varchar(100) DEFAULT NULL,
  `wali_nik` varchar(20) DEFAULT NULL,
  `wali_pendidikan` varchar(50) DEFAULT NULL,
  `wali_pekerjaan` varchar(50) DEFAULT NULL,
  `wali_no_hp` varchar(15) DEFAULT NULL,
  `ktp_ayah` varchar(255) DEFAULT NULL,
  `ktp_ibu` varchar(255) DEFAULT NULL,
  `akta_kelahiran` varchar(255) DEFAULT NULL,
  `kartu_keluarga` varchar(255) DEFAULT NULL,
  `sk_tk` varchar(255) DEFAULT NULL,
  `pas_foto` varchar(255) DEFAULT NULL,
  `jalur_pendaftaran` varchar(50) DEFAULT 'Reguler',
  `status_berkas` enum('Belum Upload','Menunggu Verifikasi','Valid','Tidak Valid') DEFAULT 'Belum Upload',
  `status_pendaftaran` enum('Menunggu','Diterima','Ditolak') DEFAULT 'Menunggu',
  `catatan_admin` text DEFAULT NULL,
  `tgl_daftar` date DEFAULT NULL,
  `tgl_verifikasi` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peserta`
--

INSERT INTO `peserta` (`id`, `user_id`, `no_pendaftaran`, `nisn`, `nik`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `agama`, `anak_ke`, `jumlah_saudara`, `alamat`, `rt_rw`, `desa_kelurahan`, `kecamatan`, `kabupaten_kota`, `kode_pos`, `no_hp`, `email`, `ayah_nama`, `ayah_nik`, `ayah_tempat_lahir`, `ayah_tanggal_lahir`, `ayah_pendidikan`, `ayah_pekerjaan`, `ayah_penghasilan`, `ayah_no_hp`, `ibu_nama`, `ibu_nik`, `ibu_tempat_lahir`, `ibu_tanggal_lahir`, `ibu_pendidikan`, `ibu_pekerjaan`, `ibu_penghasilan`, `ibu_no_hp`, `wali_nama`, `wali_nik`, `wali_pendidikan`, `wali_pekerjaan`, `wali_no_hp`, `ktp_ayah`, `ktp_ibu`, `akta_kelahiran`, `kartu_keluarga`, `sk_tk`, `pas_foto`, `jalur_pendaftaran`, `status_berkas`, `status_pendaftaran`, `catatan_admin`, `tgl_daftar`, `tgl_verifikasi`) VALUES
(1, 2, 'PPDB202606090002', NULL, NULL, 'IDRIS ANDI KUSUMA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'idriskusuma14@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1_ktp_ibu_1780974602.jpg', NULL, NULL, NULL, NULL, 'Reguler', 'Menunggu Verifikasi', 'Menunggu', NULL, '2026-06-09', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `timeline`
--

CREATE TABLE `timeline` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `urutan` int(2) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `updated_by` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `timeline`
--

INSERT INTO `timeline` (`id`, `judul`, `deskripsi`, `tanggal_mulai`, `tanggal_selesai`, `urutan`, `status`, `updated_by`, `updated_at`) VALUES
(1, 'Pendaftaran Online', 'Pengisian formulir dan upload berkas persyaratan', '2026-04-01', '2026-06-30', 1, 'aktif', NULL, '2026-06-09 02:56:07'),
(2, 'Verifikasi Berkas', 'Admin memverifikasi kelengkapan dokumen', '2026-07-01', '2026-07-10', 2, 'aktif', NULL, '2026-06-09 02:56:07'),
(3, 'Pengumuman Hasil', 'Hasil seleksi diumumkan melalui website', '2026-07-15', '2026-07-15', 3, 'aktif', NULL, '2026-06-09 02:56:07'),
(4, 'Daftar Ulang', 'Konfirmasi ulang bagi siswa yang diterima', '2026-07-16', '2026-07-20', 4, 'aktif', NULL, '2026-06-09 02:56:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('admin','peserta') DEFAULT 'peserta',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `nama`, `role`, `created_at`) VALUES
(1, 'admin@ppdb.com', '0192023a7bbd73250516f069df18b500', 'Administrator', 'admin', '2026-06-09 02:56:06'),
(2, 'idriskusuma14@gmail.com', '25d55ad283aa400af464c76d713c07ad', 'IDRIS ANDI KUSUMA', 'peserta', '2026-06-09 02:57:17');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peserta_id` (`peserta_id`);

--
-- Indeks untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_pengaturan` (`nama_pengaturan`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `peserta`
--
ALTER TABLE `peserta`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `timeline`
--
ALTER TABLE `timeline`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `peserta`
--
ALTER TABLE `peserta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `timeline`
--
ALTER TABLE `timeline`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`peserta_id`) REFERENCES `peserta` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `peserta`
--
ALTER TABLE `peserta`
  ADD CONSTRAINT `peserta_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
