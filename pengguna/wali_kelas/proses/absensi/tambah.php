<?php
include '../../../../keamanan/koneksi.php';

// Ambil data dari form
$id_guru                = $_POST['id_guru'];
$waktu                  = $_POST['waktu'];
$waktu_berakhir         = $_POST['waktu_berakhir_mengajar']; // Tambahan
$tahun_ajaran           = $_POST['tahun_ajaran'];
$id_siswa_list          = $_POST['id_siswa'];
$keterangan_list        = $_POST['keterangan'];

// Validasi data dasar
if (empty($id_guru) || empty($waktu) || empty($waktu_berakhir) || empty($tahun_ajaran) || empty($id_siswa_list) || empty($keterangan_list)) {
    echo "data_tidak_lengkap";
    exit();
}

// Siapkan prepared statement
$query_kelas = $koneksi->prepare("SELECT id_kelas FROM siswa WHERE id_siswa = ?");
$query_insert = $koneksi->prepare("
    INSERT INTO absensi (id_siswa, id_guru, id_kelas, waktu, waktu_berakhir_mengajar, tahun_ajaran, keterangan) 
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$success = true;

foreach ($id_siswa_list as $id_siswa) {
    if (!isset($keterangan_list[$id_siswa]) || empty($keterangan_list[$id_siswa])) {
        $success = false;
        continue;
    }

    $keterangan = $keterangan_list[$id_siswa];

    $query_kelas->bind_param("i", $id_siswa);
    $query_kelas->execute();
    $result_kelas = $query_kelas->get_result();

    if ($result_kelas->num_rows === 0) {
        $success = false;
        continue;
    }

    $id_kelas = $result_kelas->fetch_assoc()['id_kelas'];

    $query_insert->bind_param("iiissss", $id_siswa, $id_guru, $id_kelas, $waktu, $waktu_berakhir, $tahun_ajaran, $keterangan);
    if (!$query_insert->execute()) {
        $success = false;
    }
}

$query_kelas->close();
$query_insert->close();
$koneksi->close();

echo $success ? "success" : "error";
