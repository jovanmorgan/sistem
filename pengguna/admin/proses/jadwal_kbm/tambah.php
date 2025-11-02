<?php
include '../../../../keamanan/koneksi.php';

// Ambil data dari form
$id_guru    = isset($_POST['id_guru'])    ? intval($_POST['id_guru'])    : 0;
$id_kelas   = isset($_POST['id_kelas'])   ? intval($_POST['id_kelas'])   : 0;
$id_mapel   = isset($_POST['id_mapel'])   ? intval($_POST['id_mapel'])   : 0;
$waktu      = isset($_POST['waktu'])      ? $_POST['waktu']               : '';

// Validasi data wajib
if (!$id_guru || !$id_kelas || !$id_mapel || empty($waktu)) {
    echo "data_tidak_lengkap";
    exit();
}

// Siapkan query INSERT
$query = "
    INSERT INTO jadwal_kbm (
        id_guru,
        id_kelas,
        id_mapel,
        waktu
    ) VALUES (?, ?, ?, ?)
";
$stmt = $koneksi->prepare($query);
$stmt->bind_param(
    "iiis",
    $id_guru,
    $id_kelas,
    $id_mapel,
    $waktu
);

// Eksekusi dan cek hasil
if ($stmt->execute()) {
    echo "success";
} else {
    // Kalau error, bisa di-log atau debug dengan $stmt->error
    echo "error";
}

// Tutup statement & koneksi
$stmt->close();
$koneksi->close();
