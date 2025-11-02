<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$nama_mapel = $_POST['nama_mapel'];

// Lakukan validasi data
if (empty($nama_mapel)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk menambahkan data ke dalam database
$query = "INSERT INTO mapel (nama_mapel) VALUES ('$nama_mapel')";

// Jalankan query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
