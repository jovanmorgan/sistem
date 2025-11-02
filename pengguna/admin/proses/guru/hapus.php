<?php
include '../../../../keamanan/koneksi.php';

// Terima ID kepala sekolah yang akan dihapus dari formulir HTML
$id_guru = $_POST['id']; // Ubah menjadi $_GET jika menggunakan metode GET

// Lakukan validasi data
if (empty($id_guru)) {
    echo "data_tidak_lengkap";
    exit();
}

// Ambil nama file foto profil yang akan dihapus
$query_get_fp = "SELECT fp FROM guru WHERE id_guru = '$id_guru'";
$result_get_fp = mysqli_query($koneksi, $query_get_fp);
$row = mysqli_fetch_assoc($result_get_fp);
$foto_lama = $row['fp'];

$upload_dir = "../../../../assets/img/fp/";

// Hapus foto dari server jika ada
if (!empty($foto_lama) && file_exists($upload_dir . $foto_lama)) {
    unlink($upload_dir . $foto_lama);
}

// Buat query SQL untuk menghapus data kepala sekolah berdasarkan ID
$query_delete_guru = "DELETE FROM guru WHERE id_guru = '$id_guru'";

// Jalankan query untuk menghapus data
if (mysqli_query($koneksi, $query_delete_guru)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
