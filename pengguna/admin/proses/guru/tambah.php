<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$nama_lengkap = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password'];
$nip = $_POST['nip'];
$id_mapel_list = $_POST['id_mapel']; // ARRAY
$id_kelas_list = $_POST['id_kelas']; // ARRAY BARU

// Validasi data
if (
    empty($nama_lengkap) || empty($username) || empty($password) ||
    empty($nip) || empty($id_mapel_list) || empty($id_kelas_list)
) {
    echo "data_tidak_lengkap";
    exit();
}

// Validasi username unik ke semua tabel user
$user_tables = ['kepala_sekolah', 'guru', 'wali_kelas', 'siswa'];
foreach ($user_tables as $table) {
    $check_query = $koneksi->prepare("SELECT 1 FROM $table WHERE username = ?");
    $check_query->bind_param("s", $username);
    $check_query->execute();
    $check_result = $check_query->get_result();

    if ($check_result->num_rows > 0) {
        echo "data_sudah_ada";
        exit();
    }
}

// Validasi password kuat
if (strlen($password) < 8) {
    echo "error_password_length";
    exit();
}
if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/", $password)) {
    echo "error_password_strength";
    exit();
}

// --------------------
// Upload Foto
// --------------------
$upload_dir = "../../../../assets/img/fp/";
$foto_nama = $_FILES['foto_profile']['name'];
$foto_tmp = $_FILES['foto_profile']['tmp_name'];
$foto_size = $_FILES['foto_profile']['size'];

$foto_ext = strtolower(pathinfo($foto_nama, PATHINFO_EXTENSION));
$foto_baru = uniqid() . "." . $foto_ext;

// Validasi file
if ($foto_size > 2097152) {
    echo "error_file_size";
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

// --------------------
// INSERT ke tabel guru
// --------------------
$query_guru = $koneksi->prepare("
    INSERT INTO guru (nama_lengkap, username, password, nip, fp)
    VALUES (?, ?, ?, ?, ?)
");
$query_guru->bind_param("sssss", $nama_lengkap, $username, $password, $nip, $foto_baru);

if ($query_guru->execute()) {

    $id_guru = $query_guru->insert_id;

    // ===============================
    // INSERT MAPEL (guru_mapel)
    // ===============================
    $query_mapel = $koneksi->prepare("
        INSERT INTO guru_mapel (id_guru, id_mapel)
        VALUES (?, ?)
    ");

    foreach ($id_mapel_list as $id_mapel) {
        $query_mapel->bind_param("ii", $id_guru, $id_mapel);
        $query_mapel->execute();
    }

    // ===============================
    // INSERT KELAS (guru_kelas)
    // ===============================
    $query_kelas = $koneksi->prepare("
        INSERT INTO guru_kelas (id_guru, id_kelas)
        VALUES (?, ?)
    ");

    foreach ($id_kelas_list as $id_kelas) {
        $query_kelas->bind_param("is", $id_guru, $id_kelas);
        $query_kelas->execute();
    }

    echo "success";

} else {
    echo "error";
}

$koneksi->close();
?>
