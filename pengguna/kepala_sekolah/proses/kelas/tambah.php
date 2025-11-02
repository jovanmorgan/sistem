<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$nama_kelas = $_POST['nama_kelas'];

// Lakukan validasi data
if (empty($nama_kelas)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk menambahkan data ke dalam database
$query = "INSERT INTO kelas (nama_kelas) VALUES ('$nama_kelas')";

// Jalankan query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
