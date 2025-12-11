<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_siswa       = $_POST['id_siswa'];
$nama_lengkap   = $_POST['nama_lengkap'];
$username       = $_POST['username'];
$password       = $_POST['password'] ?? '';
$nis            = $_POST['nis'];
$id_kelas       = $_POST['id_kelas'];
$tempat_lahir   = $_POST['tempat_lahir'];
$tanggal_lahir  = $_POST['tanggal_lahir'];
$agama          = $_POST['agama'];
$jenis_kelamin  = $_POST['jenis_kelamin'];
$alamat_siswa   = $_POST['alamat_siswa'];
$semester       = $_POST['semester'];
$tahun_ajaran   = $_POST['tahun_ajaran'] ?? '';

// Validasi data
if (
    empty($id_siswa) || empty($nama_lengkap) || empty($nis) || empty($id_kelas) ||
    empty($tempat_lahir) || empty($tanggal_lahir) || empty($agama) || empty($jenis_kelamin) || empty($alamat_siswa)
) {
    echo "data_tidak_lengkap";
    exit();
}


// Update data di tabel siswa (tanpa id_kelas)
$query_siswa = "UPDATE siswa SET 
    nama_lengkap = '$nama_lengkap',
    nis = '$nis',
    username = '$username',
    password = '$password',
    tempat_lahir = '$tempat_lahir',
    tanggal_lahir = '$tanggal_lahir',
    agama = '$agama',
    jenis_kelamin = '$jenis_kelamin',
    semester = '$semester',
    alamat_siswa = '$alamat_siswa'
    WHERE id_siswa = '$id_siswa'";

if (mysqli_query($koneksi, $query_siswa)) {

    // Update tabel siswa_kelas
    $query_siswa_kelas = "UPDATE siswa_kelas SET
        id_kelas = '$id_kelas',
        tahun_ajaran = '$tahun_ajaran',
        semester = '$semester'
        WHERE id_siswa = '$id_siswa' AND status = 'aktif'";

    if (mysqli_query($koneksi, $query_siswa_kelas)) {
        echo "success";
    } else {
        echo "error_siswa_kelas";
    }
} else {
    echo "error_siswa";
}

mysqli_close($koneksi);