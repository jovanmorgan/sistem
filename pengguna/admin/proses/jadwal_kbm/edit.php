<?php
include '../../../../keamanan/koneksi.php';

// Ambil data dari form
$id_jadwal   = isset($_POST['id_data'])    ? intval($_POST['id_data'])    : 0;
$id_guru     = isset($_POST['id_guru'])    ? intval($_POST['id_guru'])    : 0;
$id_kelas    = isset($_POST['id_kelas'])   ? intval($_POST['id_kelas'])   : 0;
$id_mapel    = isset($_POST['id_mapel'])   ? intval($_POST['id_mapel'])   : 0;
$waktu       = isset($_POST['waktu'])      ? $_POST['waktu']              : '';

// Validasi data wajib
if (!$id_jadwal || !$id_guru || !$id_kelas || !$id_mapel || empty($waktu)) {
    echo "data_tidak_lengkap";
    exit();
}

// Siapkan query UPDATE
$query = "
    UPDATE jadwal_kbm
    SET
        id_guru    = ?,
        id_kelas   = ?,
        id_mapel   = ?,
        waktu      = ?
    WHERE id_jadwal_kbm = ?
";
$stmt = $koneksi->prepare($query);
$stmt->bind_param(
    "iiisi",
    $id_guru,
    $id_kelas,
    $id_mapel,
    $waktu,
    $id_jadwal
);

// Eksekusi dan cek hasil
if ($stmt->execute()) {
    echo "success";
} else {
    // Untuk debugging, Anda bisa uncomment baris berikut:
    // echo "error: " . $stmt->error;
    echo "error";
}

// Tutup statement & koneksi
$stmt->close();
$koneksi->close();
