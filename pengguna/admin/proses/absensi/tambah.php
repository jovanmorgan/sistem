<?php
include '../../../../keamanan/koneksi.php';

// Ambil data dari form
$id_siswa = $_POST['id_siswa'];
$id_guru = $_POST['id_guru'];
$waktu = $_POST['waktu'];
$tahun_ajaran = $_POST['tahun_ajaran'];
$keterangan = $_POST['keterangan'];

// Validasi data
if (empty($id_siswa) || empty($id_guru) || empty($waktu) || empty($tahun_ajaran) || empty($keterangan)) {
    echo "data_tidak_lengkap";
    exit();
}

// Ambil id_kelas dari tabel siswa berdasarkan id_siswa
$query_kelas = "SELECT id_kelas FROM siswa WHERE id_siswa = ?";
$stmt_kelas = $koneksi->prepare($query_kelas);
$stmt_kelas->bind_param("i", $id_siswa);
$stmt_kelas->execute();
$result_kelas = $stmt_kelas->get_result();

if ($result_kelas->num_rows === 0) {
    echo "id_siswa_tidak_valid";
    exit();
}

$row_kelas = $result_kelas->fetch_assoc();
$id_kelas = $row_kelas['id_kelas'];

// Masukkan data ke tabel absensi
$query_insert = "INSERT INTO absensi (id_siswa, id_guru, id_kelas, waktu, tahun_ajaran, keterangan) 
                 VALUES (?, ?, ?, ?, ?, ?)";

$stmt_insert = $koneksi->prepare($query_insert);
$stmt_insert->bind_param("iiisss", $id_siswa, $id_guru, $id_kelas, $waktu, $tahun_ajaran, $keterangan);

if ($stmt_insert->execute()) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi
$stmt_kelas->close();
$stmt_insert->close();
$koneksi->close();
