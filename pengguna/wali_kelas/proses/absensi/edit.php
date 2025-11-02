<?php
include '../../../../keamanan/koneksi.php';

// Ambil data dari form
$id_guru         = $_POST['id_guru'];
$waktu_baru      = $_POST['waktu'];
$waktu_berakhir  = $_POST['waktu_berakhir_mengajar']; // Tambahan
$tahun_ajaran    = $_POST['tahun_ajaran'];
$id_siswa_list   = $_POST['id_siswa'];
$keterangan_list = $_POST['keterangan'];
$id_kelas        = $_POST['id_kelas']; // hidden input atau session

if (empty($id_guru) || empty($waktu_baru) || empty($waktu_berakhir) || empty($tahun_ajaran) || empty($id_siswa_list) || empty($keterangan_list) || empty($id_kelas)) {
    echo "data_tidak_lengkap";
    exit();
}

$success = true;

foreach ($id_siswa_list as $id_siswa) {
    if (!isset($keterangan_list[$id_siswa]) || empty($keterangan_list[$id_siswa])) {
        $success = false;
        continue;
    }

    $keterangan = $keterangan_list[$id_siswa];

    $query = "
        UPDATE absensi 
        SET id_guru = ?, 
            waktu = ?, 
            waktu_berakhir_mengajar = ?, 
            tahun_ajaran = ?, 
            keterangan = ?
        WHERE id_siswa = ? AND id_kelas = ? AND waktu = (
            SELECT waktu FROM absensi 
            WHERE id_siswa = ? AND id_kelas = ? 
            ORDER BY waktu DESC LIMIT 1
        )
    ";

    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("sssssiiii", $id_guru, $waktu_baru, $waktu_berakhir, $tahun_ajaran, $keterangan, $id_siswa, $id_kelas, $id_siswa, $id_kelas);

    if (!$stmt->execute()) {
        $success = false;
    }

    $stmt->close();
}

$koneksi->close();

echo $success ? "success" : "error";
