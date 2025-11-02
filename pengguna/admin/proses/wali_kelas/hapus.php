<?php
include '../../../../keamanan/koneksi.php';

$id_wali_kelas = $_POST['id']; // Gunakan $_GET jika dikirim via URL

// Validasi data
if (empty($id_wali_kelas)) {
    echo "data_tidak_lengkap";
    exit();
}

// Ambil data wali_kelas termasuk id_kelas dan foto profile
$query = "SELECT id_kelas, fp FROM wali_kelas WHERE id_wali_kelas = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("s", $id_wali_kelas);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "data_tidak_ditemukan";
    exit();
}

$data = $result->fetch_assoc();
$id_kelas = $data['id_kelas'];
$foto_lama = $data['fp'];

$upload_dir = "../../../../assets/img/fp/";

// Hapus file foto profile jika ada
if (!empty($foto_lama) && file_exists($upload_dir . $foto_lama)) {
    unlink($upload_dir . $foto_lama);
}

// Hapus wali_kelas
$query_delete_wali = "DELETE FROM wali_kelas WHERE id_wali_kelas = ?";
$stmt_delete = $koneksi->prepare($query_delete_wali);
$stmt_delete->bind_param("s", $id_wali_kelas);

if ($stmt_delete->execute()) {
    // Setelah berhasil hapus wali_kelas, hapus juga kelas terkait
    $query_delete_kelas = "DELETE FROM kelas WHERE id_kelas = ?";
    $stmt_kelas = $koneksi->prepare($query_delete_kelas);
    $stmt_kelas->bind_param("s", $id_kelas);

    if ($stmt_kelas->execute()) {
        echo "success";
    } else {
        echo "error_hapus_kelas";
    }

    $stmt_kelas->close();
} else {
    echo "error_hapus_wali_kelas";
}

$stmt_delete->close();
$stmt->close();
$koneksi->close();
