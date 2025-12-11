<?php
include '../../../../keamanan/koneksi.php';

// Terima ID siswa yang akan dihapus dari formulir HTML
$id_siswa = $_POST['id']; // Ubah menjadi $_GET jika menggunakan metode GET

// Validasi data
if (empty($id_siswa)) {
    echo "data_tidak_lengkap";
    exit();
}

// Ambil nama file foto profil yang akan dihapus
$query_get_fp = "SELECT fp FROM siswa WHERE id_siswa = '$id_siswa'";
$result_get_fp = mysqli_query($koneksi, $query_get_fp);
$row = mysqli_fetch_assoc($result_get_fp);
$foto_lama = $row['fp'];

$upload_dir = "../../../../assets/img/fp/";

// Hapus foto dari server jika ada
if (!empty($foto_lama) && file_exists($upload_dir . $foto_lama)) {
    unlink($upload_dir . $foto_lama);
}

// Hapus record di tabel siswa_kelas yang terkait
$query_delete_siswa_kelas = "DELETE FROM siswa_kelas WHERE id_siswa = '$id_siswa'";
mysqli_query($koneksi, $query_delete_siswa_kelas);

// Hapus record siswa
$query_delete_siswa = "DELETE FROM siswa WHERE id_siswa = '$id_siswa'";

if (mysqli_query($koneksi, $query_delete_siswa)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
