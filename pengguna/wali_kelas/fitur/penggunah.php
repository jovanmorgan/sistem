<?php
session_start();

// =============================
// VALIDASI LOGIN
// =============================
if (!isset($_SESSION['id_wali_kelas'])) {
    header("Location: ../../berlangganan/login");
    exit;
}

$id_wali_kelas = $_SESSION['id_wali_kelas'];

// Koneksi database
include '../../keamanan/koneksi.php';

// =============================
// 1. Ambil data wali_kelas
// =============================
$query_wali = "SELECT * FROM wali_kelas WHERE id_wali_kelas = '$id_wali_kelas'";
$result_wali = mysqli_query($koneksi, $query_wali);
$data_wali   = mysqli_fetch_assoc($result_wali);

$id_kelas  = $data_wali['id_kelas'];
$id_guru   = $data_wali['id_guru'];
$nama_walikelas = $data_wali['nama_lengkap'];

// =============================
// 2. Ambil id_mapel dari guru_mapel
// =============================
$query_guru = "SELECT id_mapel FROM guru_mapel WHERE id_guru = '$id_guru'";
$result_guru = mysqli_query($koneksi, $query_guru);
$data_guru = mysqli_fetch_assoc($result_guru);

$id_mapel = $data_guru['id_mapel']; // <--- FILTER UTAMA MAPEL!

// =============================
// 3. Ambil nama kelas
// =============================
$query_kelas = "SELECT nama_kelas FROM kelas WHERE id_kelas = '$id_kelas'";
$result_kelas = mysqli_query($koneksi, $query_kelas);
$data_kelas = mysqli_fetch_assoc($result_kelas);

$nama_kelas = $data_kelas['nama_kelas'];
