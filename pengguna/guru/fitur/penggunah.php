<?php
session_start();
include '../../keamanan/koneksi.php'; // pastikan file ini berisi koneksi ke DB

// Periksa apakah pengguna sudah masuk atau belum
if (!isset($_SESSION['id_guru'])) {
    header("Location: ../../berlangganan/login");
    exit;
}

$id_guru = $_SESSION['id_guru'];

/* -------------------------------------------------------
   AMBIL DATA GURU (nama_lengkap)
---------------------------------------------------------*/
$queryGuru = "SELECT nama_lengkap FROM guru WHERE id_guru = ?";
$stmtGuru = $koneksi->prepare($queryGuru);
$stmtGuru->bind_param("i", $id_guru);
$stmtGuru->execute();
$resultGuru = $stmtGuru->get_result();
$dataGuru = $resultGuru->fetch_assoc();
$nama_lengkap = $dataGuru['nama_lengkap'] ?? '';

/* -------------------------------------------------------
   AMBIL SELURUH id_mapel YANG DIMILIKI GURU
---------------------------------------------------------*/
$query = "SELECT id_mapel FROM guru_mapel WHERE id_guru = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id_guru);
$stmt->execute();
$result = $stmt->get_result();

$id_mapel_list = [];
while ($row = $result->fetch_assoc()) {
    $id_mapel_list[] = $row['id_mapel'];
}

/* -------------------------------------------------------
   SET id_mapel PERTAMA SEBAGAI DEFAULT
---------------------------------------------------------*/
if (!empty($id_mapel_list)) {
    if (!isset($_GET['id_mapel']) || $_GET['id_mapel'] === '') {
        $id_mapel = $id_mapel_list[0];
    } else {
        $id_mapel = intval($_GET['id_mapel']);
    }
} else {
    $id_mapel = 0;
}

/* -------------------------------------------------------
   AMBIL nama_mapel BERDASARKAN $id_mapel
---------------------------------------------------------*/
$nama_mapel = "";
if ($id_mapel > 0) {
    $queryMapel = "SELECT nama_mapel FROM mapel WHERE id_mapel = ?";
    $stmtMapel = $koneksi->prepare($queryMapel);
    $stmtMapel->bind_param("i", $id_mapel);
    $stmtMapel->execute();
    $resultMapel = $stmtMapel->get_result();
    $dataMapel = $resultMapel->fetch_assoc();

    $nama_mapel = $dataMapel['nama_mapel'] ?? '';
}
?>
