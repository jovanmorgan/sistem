<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_kepala_sekolah = $_POST['id_kepala_sekolah'];
$nama_lengkap = $_POST['nama_lengkap'];
$nip = $_POST['nip'];
$username = $_POST['username'];
$password = $_POST['password'];

// Validasi data tidak boleh kosong
if (empty($id_kepala_sekolah) || empty($nama_lengkap) || empty($username) || empty($password)) {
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
$check_query_kepala_sekolah = "SELECT * FROM kepala_sekolah WHERE username = '$username' AND id_kepala_sekolah != '$id_kepala_sekolah'";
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
    $query_old_fp = "SELECT fp FROM kepala_sekolah WHERE id_kepala_sekolah = '$id_kepala_sekolah'";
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
    $query = "UPDATE kepala_sekolah SET 
              nama_lengkap = '$nama_lengkap', 
              nip = '$nip', 
              username = '$username', 
              password = '$password', 
              fp = '$foto_baru' 
              WHERE id_kepala_sekolah = '$id_kepala_sekolah'";
} else {
    // Update data tanpa mengubah foto
    $query = "UPDATE kepala_sekolah SET 
              nama_lengkap = '$nama_lengkap', 
              nip = '$nip', 
              username = '$username', 
              password = '$password' 
              WHERE id_kepala_sekolah = '$id_kepala_sekolah'";
}

// Eksekusi query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi
mysqli_close($koneksi);
