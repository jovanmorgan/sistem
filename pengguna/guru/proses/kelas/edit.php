<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_kelas = $_POST['id_kelas'];
$nama_kelas = $_POST['nama_kelas'];

// Lakukan validasi data
if (empty($id_kelas) || empty($nama_kelas)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk memperbarui data kelas di database
$query = "UPDATE kelas SET nama_kelas = '$nama_kelas' WHERE id_kelas = '$id_kelas'";

// Jalankan query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
