<?php
include '../../../../keamanan/koneksi.php';

// Terima ID pengumuman dari POST (ubah ke $_GET jika diperlukan)
$id_pengumuman = isset($_POST['id']) ? $_POST['id'] : '';

if (empty($id_pengumuman)) {
    echo "data_tidak_lengkap";
    exit();
}

// Ambil nama file foto lama terlebih dahulu
$query_foto = "SELECT foto FROM pengumuman WHERE id_pengumuman = ?";
$stmt_foto = $koneksi->prepare($query_foto);
$stmt_foto->bind_param("s", $id_pengumuman);
$stmt_foto->execute();
$result = $stmt_foto->get_result();

if ($result->num_rows === 0) {
    echo "data_tidak_ditemukan";
    exit();
}

$row = $result->fetch_assoc();
$foto_lama = $row['foto'];
$stmt_foto->close();

// Hapus data dari database
$query_delete = "DELETE FROM pengumuman WHERE id_pengumuman = ?";
$stmt_delete = $koneksi->prepare($query_delete);
$stmt_delete->bind_param("s", $id_pengumuman);

if ($stmt_delete->execute()) {
    // Hapus foto dari folder jika ada
    $file_path = realpath(__DIR__ . '/../../../../assets/img/sd') . '/' . $foto_lama;
    if (file_exists($file_path)) {
        unlink($file_path);
    }
    echo "success";
} else {
    echo "error";
}

$stmt_delete->close();
$koneksi->close();
