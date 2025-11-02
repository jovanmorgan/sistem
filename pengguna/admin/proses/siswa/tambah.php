<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$nama_lengkap = $_POST['nama_lengkap'];
$nis = $_POST['nis'];
$username = $_POST['username'];
$password = $_POST['password'];
$nis = $_POST['nis'];
$id_kelas = $_POST['id_kelas'];
$tempat_lahir = $_POST['tempat_lahir'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$agama = $_POST['agama'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$alamat_siswa = $_POST['alamat_siswa'];

// Validasi data
if (empty($nama_lengkap) || empty($nis) || empty($id_kelas) || empty($tempat_lahir) || empty($tanggal_lahir) || empty($agama) || empty($jenis_kelamin) || empty($alamat_siswa)) {
    echo "data_tidak_lengkap";
    exit();
}

// Simpan data ke database
$query = "INSERT INTO siswa (nama_lengkap, nis, username, password, id_kelas, tempat_lahir, tanggal_lahir, agama, jenis_kelamin, alamat_siswa) 
          VALUES ('$nama_lengkap', '$nis', '$username', '$password', '$id_kelas', '$tempat_lahir', '$tanggal_lahir', '$agama', '$jenis_kelamin', '$alamat_siswa')";

if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

mysqli_close($koneksi);