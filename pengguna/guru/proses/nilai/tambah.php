<?php
include '../../../../keamanan/koneksi.php';

$id_mapel = $_POST['id_mapel'];
$id_siswa = $_POST['id_siswa'];
$harian = $_POST['harian'];
$tugas = $_POST['tugas'];
$uts = $_POST['uts'];
$akhir = $_POST['akhir'];
$rata = $_POST['rata'];
$grade = $_POST['grade'];

for ($i = 0; $i < count($id_siswa); $i++) {

    // Lewati jika semua nilai kosong
    if ($harian[$i] === "" && $tugas[$i] === "" && $uts[$i] === "" && $akhir[$i] === "") {
        continue;
    }

    $query = "
        INSERT INTO nilai 
        (id_siswa, id_mapel, nilai_harian, nilai_tugas, nilai_uts, nilai_akhir, nilai_rata_rata, grade)
        VALUES (
            '{$id_siswa[$i]}',
            '$id_mapel',
            '{$harian[$i]}',
            '{$tugas[$i]}',
            '{$uts[$i]}',
            '{$akhir[$i]}',
            '{$rata[$i]}',
            '{$grade[$i]}'
        )
    ";
    mysqli_query($koneksi, $query);
}

echo "success";
exit;
