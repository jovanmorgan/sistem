<?php
include '../../../../keamanan/koneksi.php';

$id_wali_kelas = $_POST['id_wali_kelas'];
$username      = $_POST['username'];
$password      = $_POST['password'];
$id_guru       = $_POST['id_guru'];
$id_kelas      = $_POST['id_kelas'];
$nama_kelas    = $_POST['nama_kelas'] ?? null;

if (empty($id_wali_kelas) || empty($id_guru) || empty($username) || empty($password) || empty($id_kelas)) {
    echo "data_tidak_lengkap";
    exit();
}

// Cek apakah username sudah digunakan oleh selain dirinya sendiri
function cekUsernameLain($koneksi, $username, $id_wali_kelas, $table)
{
    $query = "SELECT 1 FROM $table WHERE username = ?";
    if ($table === 'wali_kelas') {
        $query .= " AND id_wali_kelas != ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("ss", $username, $id_wali_kelas);
    } else {
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("s", $username);
    }
    $stmt->execute();
    $stmt->store_result();
    return $stmt->num_rows > 0;
}

$tables = ['admin', 'kepala_sekolah', 'guru', 'wali_kelas', 'siswa'];
foreach ($tables as $table) {
    if (cekUsernameLain($koneksi, $username, $id_wali_kelas, $table)) {
        echo "data_sudah_ada";
        exit();
    }
}

// Validasi password
if (strlen($password) < 8) {
    echo "error_password_length";
    exit();
}
if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/", $password)) {
    echo "error_password_strength";
    exit();
}

// Ambil data guru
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

// Cek apakah nama_kelas sudah digunakan oleh kelas lain
if (!empty($nama_kelas)) {
    $stmt_cek_kelas = $koneksi->prepare("SELECT id_kelas FROM kelas WHERE nama_kelas = ? AND id_kelas != ?");
    $stmt_cek_kelas->bind_param("si", $nama_kelas, $id_kelas);
    $stmt_cek_kelas->execute();
    $stmt_cek_kelas->store_result();

    if ($stmt_cek_kelas->num_rows > 0) {
        echo "nama_kelas_sudah_ada";
        exit();
    }
    $stmt_cek_kelas->close();

    // Update nama kelas
    $stmt_update_kelas = $koneksi->prepare("UPDATE kelas SET nama_kelas = ? WHERE id_kelas = ?");
    $stmt_update_kelas->bind_param("si", $nama_kelas, $id_kelas);
    $stmt_update_kelas->execute();
    $stmt_update_kelas->close();
}

// Upload foto jika ada
$upload_dir = "../../../../assets/img/fp/";
$foto_baru = null;

if (!empty($_FILES['foto_profile']['name'])) {
    $foto_nama = $_FILES['foto_profile']['name'];
    $foto_tmp  = $_FILES['foto_profile']['tmp_name'];
    $foto_size = $_FILES['foto_profile']['size'];
    $foto_ext  = strtolower(pathinfo($foto_nama, PATHINFO_EXTENSION));
    $foto_baru = uniqid() . "." . $foto_ext;

    if ($foto_size > 2097152) {
        echo "error_file_size";
        exit();
    }

    $allowed_ext = ['jpg', 'jpeg', 'png'];
    if (!in_array($foto_ext, $allowed_ext)) {
        echo "error_file_type";
        exit();
    }

    // Ambil foto lama untuk dihapus
    $stmt_old_fp = $koneksi->prepare("SELECT fp FROM wali_kelas WHERE id_wali_kelas = ?");
    $stmt_old_fp->bind_param("s", $id_wali_kelas);
    $stmt_old_fp->execute();
    $result_old_fp = $stmt_old_fp->get_result();
    $foto_lama = $result_old_fp->fetch_assoc()['fp'];
    $stmt_old_fp->close();

    if (!empty($foto_lama) && file_exists($upload_dir . $foto_lama)) {
        unlink($upload_dir . $foto_lama);
    }

    if (!move_uploaded_file($foto_tmp, $upload_dir . $foto_baru)) {
        echo "error_upload";
        exit();
    }

    // Update dengan foto
    $stmt = $koneksi->prepare("UPDATE wali_kelas SET id_guru = ?, nama_lengkap = ?, username = ?, password = ?, nip = ?, id_kelas = ?, fp = ? WHERE id_wali_kelas = ?");
    $stmt->bind_param("ssssssss", $id_guru, $nama_lengkap, $username, $password, $nip, $id_kelas, $foto_baru, $id_wali_kelas);
} else {
    // Update tanpa ubah foto
    $stmt = $koneksi->prepare("UPDATE wali_kelas SET id_guru = ?, nama_lengkap = ?, username = ?, password = ?, nip = ?, id_kelas = ? WHERE id_wali_kelas = ?");
    $stmt->bind_param("sssssss", $id_guru, $nama_lengkap, $username, $password, $nip, $id_kelas, $id_wali_kelas);
}

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
$koneksi->close();
