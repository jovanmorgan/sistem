<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$nama_lengkap   = $_POST['nama_lengkap'];
$nis            = $_POST['nis'];
$username       = $_POST['username'];
$password       = $_POST['password'];
$id_kelas       = $_POST['id_kelas'];
$tempat_lahir   = $_POST['tempat_lahir'];
$tanggal_lahir  = $_POST['tanggal_lahir'];
$agama          = $_POST['agama'];
$jenis_kelamin  = $_POST['jenis_kelamin'];
$alamat_siswa   = $_POST['alamat_siswa'];
$semester       = $_POST['semester'];
$tahun_ajaran   = $_POST['tahun_ajaran'] ?? '';

// Validasi data
if (empty($nama_lengkap) || empty($nis) || empty($id_kelas) || empty($tempat_lahir) || empty($tanggal_lahir) || empty($agama) || empty($jenis_kelamin) || empty($alamat_siswa)) {
    echo "data_tidak_lengkap";
    exit();
}

// Simpan data ke tabel siswa (tanpa id_kelas)
$query_siswa = "INSERT INTO siswa (nama_lengkap, nis, username, password, tempat_lahir, tanggal_lahir, agama, jenis_kelamin, alamat_siswa, semester) 
                VALUES ('$nama_lengkap', '$nis', '$username', '$password', '$tempat_lahir', '$tanggal_lahir', '$agama', '$jenis_kelamin', '$alamat_siswa', '$semester')";

if (mysqli_query($koneksi, $query_siswa)) {
    // Ambil id_siswa yang baru saja dimasukkan
    $id_siswa = mysqli_insert_id($koneksi);

    // Simpan data ke tabel siswa_kelas
    $query_siswa_kelas = "INSERT INTO siswa_kelas (id_siswa, id_kelas, tahun_ajaran, semester, status) 
                          VALUES ('$id_siswa', '$id_kelas', '$tahun_ajaran', '$semester', 'aktif')";

    if (mysqli_query($koneksi, $query_siswa_kelas)) {
        echo "success";
    } else {
        echo "error_siswa_kelas";
    }
} else {
    echo "error_siswa";
}

mysqli_close($koneksi);
