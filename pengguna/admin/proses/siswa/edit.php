<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_siswa = $_POST['id_siswa'];
$nama_lengkap = $_POST['nama_lengkap'];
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
if (
    empty($id_siswa) || empty($nama_lengkap) || empty($nis) || empty($id_kelas) ||
    empty($tempat_lahir) || empty($tanggal_lahir) || empty($agama) || empty($jenis_kelamin) || empty($alamat_siswa)
) {
    echo "data_tidak_lengkap";
    exit();
}

// Update data
$query = "UPDATE siswa SET 
    nama_lengkap = '$nama_lengkap', 
    nis = '$nis', 
    username = '$username', 
    password = '$password',
    id_kelas = '$id_kelas', 
    tempat_lahir = '$tempat_lahir', 
    tanggal_lahir = '$tanggal_lahir', 
    agama = '$agama', 
    jenis_kelamin = '$jenis_kelamin', 
    alamat_siswa = '$alamat_siswa'
    WHERE id_siswa = '$id_siswa'";

if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

mysqli_close($koneksi);