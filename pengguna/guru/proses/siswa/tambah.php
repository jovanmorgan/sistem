<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$nama_lengkap = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password'];
$nis = $_POST['nis'];
$id_kelas = $_POST['id_kelas'];
$tempat_lahir = $_POST['tempat_lahir'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$id_kelas = $_POST['id_kelas'];
$agama = $_POST['agama'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$alamat_siswa = $_POST['alamat_siswa'];

// Validasi data
if (empty($nama_lengkap) || empty($username) || empty($password) || empty($nis) || empty($id_kelas) || empty($tempat_lahir) || empty($tanggal_lahir) || empty($id_kelas) || empty($agama) || empty($jenis_kelamin) || empty($alamat_siswa)) {
    echo "data_tidak_lengkap";
    exit();
}

// Cek apakah username sudah ada di database (admin dan kepala_sekolah)
$check_query = "SELECT * FROM admin WHERE username = '$username' UNION SELECT * FROM kepala_sekolah WHERE username = '$username'";
$result = mysqli_query($koneksi, $check_query);
if (mysqli_num_rows($result) > 0) {
    echo "data_sudah_ada"; // Username sudah digunakan
    exit();
}

// Cek apakah username sudah ada di database
$check_query_kepala_sekolah = "SELECT * FROM kepala_sekolah WHERE username = '$username'";
$result_kepala_sekolah = mysqli_query($koneksi, $check_query_kepala_sekolah);
if (mysqli_num_rows($result_kepala_sekolah) > 0) {
    echo "data_sudah_ada"; // Kirim respon "data_sudah_ada" jika email sudah terdaftar
    exit();
}

// Cek apakah username sudah ada di database
$check_query_guru = "SELECT * FROM guru WHERE username = '$username'";
$result_guru = mysqli_query($koneksi, $check_query_guru);
if (mysqli_num_rows($result_guru) > 0) {
    echo "data_sudah_ada"; // Kirim respon "data_sudah_ada" jika email sudah terdaftar
    exit();
}

// Cek apakah username sudah ada di database
$check_query_wali_kelas = "SELECT * FROM wali_kelas WHERE username = '$username'";
$result_wali_kelas = mysqli_query($koneksi, $check_query_wali_kelas);
if (mysqli_num_rows($result_wali_kelas) > 0) {
    echo "data_sudah_ada"; // Kirim respon "data_sudah_ada" jika email sudah terdaftar
    exit();
}

// Cek apakah username sudah ada di database
$check_query_siswa = "SELECT * FROM siswa WHERE username = '$username'";
$result_siswa = mysqli_query($koneksi, $check_query_siswa);
if (mysqli_num_rows($result_siswa) > 0) {
    echo "data_sudah_ada"; // Kirim respon "data_sudah_ada" jika email sudah terdaftar
    exit();
}

// Validasi panjang dan kompleksitas password
if (strlen($password) < 8) {
    echo "error_password_length"; // Password kurang dari 8 karakter
    exit();
}

if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/", $password)) {
    echo "error_password_strength"; // Password tidak memenuhi syarat
    exit();
}

// Proses Upload Foto Profil
$upload_dir = "../../../../assets/img/fp/";
$foto_nama = $_FILES['foto_profile']['name'];
$foto_tmp = $_FILES['foto_profile']['tmp_name'];
$foto_size = $_FILES['foto_profile']['size'];
$foto_ext = pathinfo($foto_nama, PATHINFO_EXTENSION);
$foto_baru = uniqid() . "." . $foto_ext; // Membuat nama unik

// Validasi ukuran file (maksimal 2MB)
if ($foto_size > 2097152) {
    echo "error_file_size"; // File terlalu besar
    exit();
}

// Validasi tipe file (hanya JPG, PNG, JPEG)
$allowed_ext = ['jpg', 'jpeg', 'png'];
if (!in_array(strtolower($foto_ext), $allowed_ext)) {
    echo "error_file_type"; // Jenis file tidak diperbolehkan
    exit();
}

// Simpan file foto ke folder
if (!move_uploaded_file($foto_tmp, $upload_dir . $foto_baru)) {
    echo "error_upload"; // Gagal upload
    exit();
}

// Simpan data ke database
$query = "INSERT INTO siswa (nama_lengkap, username, password , nis, id_kelas, tempat_lahir, tanggal_lahir, agama, jenis_kelamin, alamat_siswa,  fp) 
          VALUES ('$nama_lengkap', '$username', '$password' , '$nis', '$id_kelas', '$tempat_lahir', '$tanggal_lahir', '$agama', '$jenis_kelamin', '$alamat_siswa', '$foto_baru')";

if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi
mysqli_close($koneksi);