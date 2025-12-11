<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari form
$id_guru        = $_POST['id_guru'];
$nama_lengkap   = $_POST['nama_lengkap'];
$username       = $_POST['username'];
$password       = $_POST['password'];
$nip            = $_POST['nip'];
$id_mapel_list  = $_POST['id_mapel']; // ARRAY
$id_kelas_list  = $_POST['id_kelas']; // ARRAY BARU

// ---- VALIDASI ----
if (
    empty($id_guru) || empty($nama_lengkap) || empty($username) ||
    empty($password) || empty($nip) || empty($id_mapel_list) || empty($id_kelas_list)
) {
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

// Validasi username unik (kecuali usernya sendiri)
$check_query = $koneksi->prepare("
    SELECT id_guru FROM guru WHERE username = ? AND id_guru != ?
");
$check_query->bind_param("si", $username, $id_guru);
$check_query->execute();
$check_result = $check_query->get_result();

if ($check_result->num_rows > 0) {
    echo "username_sudah_ada";
    exit();
}

// ====================
//   Upload Foto Baru
// ====================
$upload_dir = "../../../../assets/img/fp/";
$foto_baru = null;

if (!empty($_FILES['foto_profile']['name'])) {

    $foto_nama = $_FILES['foto_profile']['name'];
    $foto_tmp  = $_FILES['foto_profile']['tmp_name'];
    $foto_size = $_FILES['foto_profile']['size'];

    $foto_ext = strtolower(pathinfo($foto_nama, PATHINFO_EXTENSION));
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

    if (!move_uploaded_file($foto_tmp, $upload_dir . $foto_baru)) {
        echo "error_upload";
        exit();
    }
}

// ====================
//   Update Tabel Guru
// ====================
if ($foto_baru) {
    $query = $koneksi->prepare("
        UPDATE guru
        SET nama_lengkap = ?, username = ?, password = ?, nip = ?, fp = ?
        WHERE id_guru = ?
    ");
    $query->bind_param("sssssi", $nama_lengkap, $username, $password, $nip, $foto_baru, $id_guru);

} else {
    $query = $koneksi->prepare("
        UPDATE guru
        SET nama_lengkap = ?, username = ?, password = ?, nip = ?
        WHERE id_guru = ?
    ");
    $query->bind_param("ssssi", $nama_lengkap, $username, $password, $nip, $id_guru);
}

if ($query->execute()) {

    // ==========================
    //  HAPUS MAPEL & KELAS LAMA
    // ==========================
    $koneksi->query("DELETE FROM guru_mapel  WHERE id_guru = $id_guru");
    $koneksi->query("DELETE FROM guru_kelas  WHERE id_guru = $id_guru");

    // ======================
    //  INSERT MAPEL BARU
    // ======================
    $stmt_mapel = $koneksi->prepare("
        INSERT INTO guru_mapel (id_guru, id_mapel)
        VALUES (?, ?)
    ");

    foreach ($id_mapel_list as $id_mapel) {
        $stmt_mapel->bind_param("ii", $id_guru, $id_mapel);
        $stmt_mapel->execute();
    }

    // ======================
    //  INSERT KELAS BARU
    // ======================
    $stmt_kelas = $koneksi->prepare("
        INSERT INTO guru_kelas (id_guru, id_kelas)
        VALUES (?, ?)
    ");

    foreach ($id_kelas_list as $id_kelas) {
        $stmt_kelas->bind_param("is", $id_guru, $id_kelas);
        $stmt_kelas->execute();
    }

    echo "success";

} else {
    echo "error";
}

$koneksi->close();
?>
