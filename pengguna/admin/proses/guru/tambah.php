<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$nama_lengkap = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password'];
$nip = $_POST['nip'];
$id_mapel_list = $_POST['id_mapel']; // Ini array

// Validasi data
if (empty($nama_lengkap) || empty($username) || empty($password) || empty($nip) || empty($id_mapel_list)) {
    echo "data_tidak_lengkap";
    exit();
}

// Validasi username unik
$user_tables = ['kepala_sekolah', 'guru', 'wali_kelas', 'siswa'];
foreach ($user_tables as $table) {
    $check_query = "SELECT * FROM $table WHERE username = '$username'";
    $result = mysqli_query($koneksi, $check_query);
    if (mysqli_num_rows($result) > 0) {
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

// Upload Foto
$upload_dir = "../../../../assets/img/fp/";
$foto_nama = $_FILES['foto_profile']['name'];
$foto_tmp = $_FILES['foto_profile']['tmp_name'];
$foto_size = $_FILES['foto_profile']['size'];
$foto_ext = pathinfo($foto_nama, PATHINFO_EXTENSION);
$foto_baru = uniqid() . "." . $foto_ext;

if ($foto_size > 2097152) {
    echo "error_file_size";
    exit();
}
$allowed_ext = ['jpg', 'jpeg', 'png'];
if (!in_array(strtolower($foto_ext), $allowed_ext)) {
    echo "error_file_type";
    exit();
}
if (!move_uploaded_file($foto_tmp, $upload_dir . $foto_baru)) {
    echo "error_upload";
    exit();
}

// Simpan ke tabel guru
$query_guru = "INSERT INTO guru (nama_lengkap, username, password , nip, fp) 
               VALUES ('$nama_lengkap', '$username', '$password' , '$nip', '$foto_baru')";

if (mysqli_query($koneksi, $query_guru)) {
    $id_guru = mysqli_insert_id($koneksi); // Ambil ID guru terbaru

    // Simpan ke tabel pivot guru_mapel
    foreach ($id_mapel_list as $id_mapel) {
        $query_mapel = "INSERT INTO guru_mapel (id_guru, id_mapel) VALUES ('$id_guru', '$id_mapel')";
        mysqli_query($koneksi, $query_mapel);
    }

    echo "success";
} else {
    echo "error";
}

mysqli_close($koneksi);
