<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_mapel = $_POST['id_mapel'];
$nama_mapel = $_POST['nama_mapel'];

// Lakukan validasi data
if (empty($id_mapel) || empty($nama_mapel)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk memperbarui data mapel di database
$query = "UPDATE mapel SET nama_mapel = '$nama_mapel' WHERE id_mapel = '$id_mapel'";

// Jalankan query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
