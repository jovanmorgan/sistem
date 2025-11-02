<?php
session_start();
include '../../keamanan/koneksi.php'; // pastikan file ini berisi koneksi ke DB

// Periksa apakah pengguna sudah masuk atau belum
if (!isset($_SESSION['id_guru'])) {
    // Pengguna belum masuk, arahkan kembali ke halaman login
    header("Location: ../../berlangganan/login");
    exit;
}

$id_guru = $_SESSION['id_guru'];

// Query untuk mengambil seluruh id_mapel yang terkait dengan id_guru ini
$query = "SELECT id_mapel FROM guru_mapel WHERE id_guru = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id_guru);
$stmt->execute();
$result = $stmt->get_result();

$id_mapel_list = [];
while ($row = $result->fetch_assoc()) {
    $id_mapel_list[] = $row['id_mapel'];
}