<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir
$id_guru = $_POST['id_guru']; // HARUS ADA di form edit
$nama_lengkap = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password'];
$nip = $_POST['nip'];
$id_mapel_list = $_POST['id_mapel']; // Array

// Validasi data
if (empty($id_guru) || empty($nama_lengkap) || empty($username) || empty($password) || empty($nip) || empty($id_mapel_list)) {
    echo "data_tidak_lengkap";
    exit();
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

// Cek apakah upload foto baru
$upload_dir = "../../../../assets/img/fp/";
$foto_baru = null;

if (!empty($_FILES['foto_profile']['name'])) {
    $foto_nama = $_FILES['foto_profile']['name'];
    $foto_tmp = $_FILES['foto_profile']['tmp_name'];
    $foto_size = $_FILES['foto_profile']['size'];
    $foto_ext = pathinfo($foto_nama, PATHINFO_EXTENSION);
    $foto_baru = uniqid() . "." . $foto_ext;

    // Validasi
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
}

// Update data guru
if ($foto_baru) {
    $query = "UPDATE guru 
              SET nama_lengkap = '$nama_lengkap',
                  username = '$username',
                  password = '$password',
                  nip = '$nip',
                  fp = '$foto_baru'
              WHERE id_guru = '$id_guru'";
} else {
    $query = "UPDATE guru 
              SET nama_lengkap = '$nama_lengkap',
                  username = '$username',
                  password = '$password',
                  nip = '$nip'
              WHERE id_guru = '$id_guru'";
}

if (mysqli_query($koneksi, $query)) {
    // Hapus semua mapel lama
    mysqli_query($koneksi, "DELETE FROM guru_mapel WHERE id_guru = '$id_guru'");

    // Tambahkan mapel yang baru dipilih
    foreach ($id_mapel_list as $id_mapel) {
        mysqli_query($koneksi, "INSERT INTO guru_mapel (id_guru, id_mapel) VALUES ('$id_guru', '$id_mapel')");
    }

    echo "success";
} else {
    echo "error";
}

mysqli_close($koneksi);
