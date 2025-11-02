<?php
session_start();

// Periksa apakah pengguna sudah masuk atau belum
if (!isset($_SESSION['id_wali_kelas'])) {
    // Pengguna belum masuk, arahkan kembali ke halaman masuk.php
    header("Location: ../../berlangganan/login");
    exit; // Pastikan untuk menghentikan eksekusi skrip setelah mengarahkan
}

$id_wali_kelas = $_SESSION['id_wali_kelas'];

// mengambil data id_kelas dari tabel wali_kelas
include '../../keamanan/koneksi.php';
$query = "SELECT * FROM wali_kelas WHERE id_wali_kelas = '$id_wali_kelas'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);
$id_kelas = $data['id_kelas'];
$id_guru = $data['id_guru'];


