<?php
include '../../../../keamanan/koneksi.php';

// Ambil data dari form
$id_pengumuman = isset($_POST['id_pengumuman']) ? $_POST['id_pengumuman'] : ''; // atau ganti id_pengumuman
$judul         = isset($_POST['judul'])    ? trim($_POST['judul'])    : '';
$deskripsi     = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
$waktu         = isset($_POST['waktu'])    ? $_POST['waktu']          : '';
$fotoBaru      = isset($_FILES['foto'])    ? $_FILES['foto']          : null;

// Validasi data wajib
if (empty($id_pengumuman) || empty($judul) || empty($deskripsi) || empty($waktu)) {
    echo "data_tidak_lengkap";
    exit();
}

$updateFotoSql = '';
$newFileName = '';

// Cek apakah ada foto baru yang diunggah
if (!empty($fotoBaru['name'])) {
    $uploadDir = realpath(__DIR__ . '/../../../../assets/img/sd') . '/';
    $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($fotoBaru['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt)) {
        echo "format_foto_tidak_diperbolehkan";
        exit();
    }

    $newFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $fotoBaru['name']);
    $targetPath  = $uploadDir . $newFileName;

    if (!move_uploaded_file($fotoBaru['tmp_name'], $targetPath)) {
        echo "gagal_upload_foto";
        exit();
    }

    // Tambahkan bagian update foto jika file berhasil diupload
    $updateFotoSql = ", foto = ?";
}

// Bangun query UPDATE dinamis
$query = "UPDATE pengumuman SET judul = ?, deskripsi = ?, waktu = ?" . $updateFotoSql . " WHERE id_pengumuman = ?";
$stmt = $koneksi->prepare($query);

// Ikat parameter sesuai kondisi
if ($updateFotoSql) {
    $stmt->bind_param("sssss", $judul, $deskripsi, $waktu, $newFileName, $id_pengumuman);
} else {
    $stmt->bind_param("ssss", $judul, $deskripsi, $waktu, $id_pengumuman);
}

// Eksekusi query
if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
$koneksi->close();
