<?php
include '../../../../keamanan/koneksi.php';

$id_wali_kelas = $_POST['id_wali_kelas'];
$id_guru  = $_POST['id_guru'];
$password = $_POST['password'];
$username = $_POST['username'];
$id_kelas = $_POST['id_kelas'];

// ✅ Validasi data
if (empty($id_wali_kelas) || empty($id_guru) || empty($username) || empty($password) || empty($id_kelas)) {
    echo "data_tidak_lengkap";
    exit();
}

// ✅ Ambil data lama untuk referensi
$query_old = "SELECT username, fp FROM wali_kelas WHERE id_wali_kelas = ?";
$stmt_old = $koneksi->prepare($query_old);
$stmt_old->bind_param("s", $id_wali_kelas);
$stmt_old->execute();
$stmt_old->store_result();

if ($stmt_old->num_rows === 0) {
    echo "data_tidak_ditemukan";
    exit();
}
$stmt_old->bind_result($old_username, $old_fp);
$stmt_old->fetch();
$stmt_old->close();

// ✅ Cek username di semua tabel (kecuali username sendiri)
function cekUsername($koneksi, $username, $table, $exclude_id = null)
{
    if ($table === 'wali_kelas' && $exclude_id) {
        $query = "SELECT 1 FROM wali_kelas WHERE username = ? AND id_wali_kelas != ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("ss", $username, $exclude_id);
    } else {
        $query = "SELECT 1 FROM $table WHERE username = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("s", $username);
    }
    $stmt->execute();
    $stmt->store_result();
    return $stmt->num_rows > 0;
}

$tables = ['admin', 'kepala_sekolah', 'guru', 'wali_kelas', 'siswa'];
foreach ($tables as $table) {
    if (cekUsername($koneksi, $username, $table, $id_wali_kelas)) {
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

// ✅ Cek apakah user upload foto baru
$foto_baru = $old_fp; // Default pakai lama
if (!empty($_FILES['foto_profile']['name'])) {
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

    // Hapus foto lama (jika ada)
    if (!empty($old_fp) && file_exists($upload_dir . $old_fp)) {
        unlink($upload_dir . $old_fp);
    }
}

// ✅ Update data wali_kelas
$query_update = "UPDATE wali_kelas 
                 SET id_guru = ?, nama_lengkap = ?, username = ?, password = ?, nip = ?, id_kelas = ?, fp = ?
                 WHERE id_wali_kelas = ?";
$stmt_update = $koneksi->prepare($query_update);
$stmt_update->bind_param("ssssssss", $id_guru, $nama_lengkap, $username, $password, $nip, $id_kelas, $foto_baru, $id_wali_kelas);

if ($stmt_update->execute()) {
    echo "success";
} else {
    echo "error_update";
}

$koneksi->close();
