<?php
include '../../../../keamanan/koneksi.php';

$id_guru  = $_POST['id_guru'];
$password = $_POST['password'];
$username = $_POST['username'];
$id_kelas = $_POST['id_kelas'];

// ✅ Validasi data
if (empty($id_guru) || empty($username) || empty($password) || empty($id_kelas)) {
    echo "data_tidak_lengkap";
    exit();
}

// ✅ Cek username di semua tabel agar tidak duplikat
function cekUsername($koneksi, $username, $table)
{
    $query = "SELECT 1 FROM $table WHERE username = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    return $stmt->num_rows > 0;
}

$tables = ['admin', 'kepala_sekolah', 'guru', 'wali_kelas', 'siswa'];
foreach ($tables as $table) {
    if (cekUsername($koneksi, $username, $table)) {
        echo "data_sudah_ada";
        exit();
    }
}

// ✅ Validasi password
if (strlen($password) < 8) {
    echo "error_password_length";
    exit();
}
if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/", $password)) {
    echo "error_password_strength";
    exit();
}

// ✅ Ambil nama_lengkap dan nip dari guru
$query_guru = "SELECT nama_lengkap, nip FROM guru WHERE id_guru = ?";
$stmt_guru = $koneksi->prepare($query_guru);
$stmt_guru->bind_param("s", $id_guru);
$stmt_guru->execute();
$stmt_guru->store_result();

if ($stmt_guru->num_rows === 0) {
    echo "guru_tidak_ditemukan";
    exit();
}

$stmt_guru->bind_result($nama_lengkap, $nip);
$stmt_guru->fetch();
$stmt_guru->close();

// ✅ Upload Foto Profile
$upload_dir = "../../../../assets/img/fp/";
$foto_nama  = $_FILES['foto_profile']['name'];
$foto_tmp   = $_FILES['foto_profile']['tmp_name'];
$foto_size  = $_FILES['foto_profile']['size'];
$foto_ext   = strtolower(pathinfo($foto_nama, PATHINFO_EXTENSION));
$foto_baru  = uniqid() . "." . $foto_ext;

// Validasi file
if ($foto_size > 2097152) {
    echo "error_file_size"; // Max 2MB
    exit();
}
$allowed_ext = ['jpg', 'jpeg', 'png'];
if (!in_array($foto_ext, $allowed_ext)) {
    echo "error_file_type";
    exit();
}
if (!move_uploaded_file($foto_tmp, $upload_dir . $foto_baru)) {
    echo "error_upload";
    exit();
}

// ✅ Insert ke tabel wali_kelas langsung pakai id_kelas
$query = "INSERT INTO wali_kelas (id_guru, nama_lengkap, username, password, nip, id_kelas, fp)
          VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("sssssss", $id_guru, $nama_lengkap, $username, $password, $nip, $id_kelas, $foto_baru);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error_insert_walikelas";
}

$koneksi->close();
