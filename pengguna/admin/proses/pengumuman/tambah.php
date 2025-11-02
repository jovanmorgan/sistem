<?php
include '../../../../keamanan/koneksi.php';

// Ambil data dari form
$judul      = isset($_POST['judul'])      ? trim($_POST['judul'])      : '';
$deskripsi  = isset($_POST['deskripsi'])  ? trim($_POST['deskripsi'])  : '';
$waktu      = isset($_POST['waktu'])      ? $_POST['waktu']             : '';
$foto       = isset($_FILES['foto'])      ? $_FILES['foto']             : null;

// Validasi data wajib
if (empty($judul) || empty($deskripsi) || empty($waktu) || !$foto) {
    echo "data_tidak_lengkap";
    exit();
}

// Validasi dan simpan file foto
$uploadDir = realpath(__DIR__ . '/../../../../assets/img/sd') . '/';
$allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
$ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));

// Periksa ekstensi
if (!in_array($ext, $allowedExt)) {
    echo "format_foto_tidak_diperbolehkan";
    exit();
}

// Buat nama file unik
$newFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $foto['name']);
$targetPath  = $uploadDir . $newFileName;

// Pindahkan file
if (!move_uploaded_file($foto['tmp_name'], $targetPath)) {
    echo "gagal_upload_foto";
    exit();
}

// Siapkan dan eksekusi query INSERT
$query = "
    INSERT INTO pengumuman
        (judul, deskripsi, waktu, foto)
    VALUES
        (?, ?, ?, ?)
";
$stmt = $koneksi->prepare($query);
$stmt->bind_param(
    "ssss",
    $judul,
    $deskripsi,
    $waktu,
    $newFileName
);

if ($stmt->execute()) {
    echo "success";
} else {
    // Jika perlu debugging: echo "error: " . $stmt->error;
    echo "error";
}

// Tutup koneksi
$stmt->close();
$koneksi->close();
