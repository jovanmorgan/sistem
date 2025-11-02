<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_wali_kelas = $_POST['id_wali_kelas'];
$nama_lengkap = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password'];
$nip = $_POST['nip'];
$id_kelas = $_POST['id_kelas'];

// Validasi data tidak boleh kosong
if (empty($id_wali_kelas) || empty($nama_lengkap) || empty($username) || empty($password) || empty($nip) || empty($id_kelas)) {
    echo "data_tidak_lengkap";
    exit();
}

// Cek apakah username sudah ada (selain milik sendiri)
$check_query = "SELECT * FROM admin WHERE username = '$username'";
$result = mysqli_query($koneksi, $check_query);
if (mysqli_num_rows($result) > 0) {
    echo "data_sudah_ada"; // Username sudah digunakan oleh orang lain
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
$check_query_wali_kelas = "SELECT * FROM wali_kelas WHERE username = '$username' AND id_wali_kelas != '$id_wali_kelas'";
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

// Cek apakah ada file foto yang diunggah
if (!empty($_FILES['foto_profile']['name'])) {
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

    // Ambil foto lama
    $query_old_fp = "SELECT fp FROM wali_kelas WHERE id_wali_kelas = '$id_wali_kelas'";
    $result_old_fp = mysqli_query($koneksi, $query_old_fp);
    $row_old_fp = mysqli_fetch_assoc($result_old_fp);
    $foto_lama = $row_old_fp['fp'];

    // Hapus foto lama jika ada
    if (!empty($foto_lama) && file_exists($upload_dir . $foto_lama)) {
        unlink($upload_dir . $foto_lama);
    }

    // Simpan file foto baru ke folder
    if (!move_uploaded_file($foto_tmp, $upload_dir . $foto_baru)) {
        echo "error_upload"; // Gagal upload
        exit();
    }

    // Update data termasuk foto baru
    $query = "UPDATE wali_kelas SET 
              nama_lengkap = '$nama_lengkap', 
              username = '$username', 
              password = '$password', 
              nip = '$nip', 
              id_kelas = '$id_kelas', 
              fp = '$foto_baru' 
              WHERE id_wali_kelas = '$id_wali_kelas'";
} else {
    // Update data tanpa mengubah foto
    $query = "UPDATE wali_kelas SET 
              nama_lengkap = '$nama_lengkap', 
              username = '$username', 
              password = '$password', 
              nip = '$nip', 
              id_kelas = '$id_kelas' 
              WHERE id_wali_kelas = '$id_wali_kelas'";
}

// Eksekusi query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi
mysqli_close($koneksi);
