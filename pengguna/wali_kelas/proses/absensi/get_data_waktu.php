<?php
include '../../../../keamanan/koneksi.php';

$waktu = $_GET['waktu'];
$id_kelas = $_GET['id_kelas'];

$query = "
    SELECT 
        a.id_siswa, 
        s.nama_lengkap, 
        a.keterangan, 
        a.tahun_ajaran,
        a.waktu,
        a.waktu_berakhir_mengajar
    FROM absensi a
    JOIN siswa s ON a.id_siswa = s.id_siswa
    WHERE a.waktu = ? AND a.id_kelas = ?
";

$stmt = $koneksi->prepare($query);
$stmt->bind_param("si", $waktu, $id_kelas);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
