<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_siswa = $_POST['id_siswa'];
$id_mapel = $_POST['id_mapel'];
$nilai_harian = $_POST['nilai_harian'];
$nilai_tugas = $_POST['nilai_tugas'];
$nilai_uts = $_POST['nilai_uts'];
$nilai_akhir = $_POST['nilai_akhir'];
$nilai_rata_rata = $_POST['nilai_rata_rata'];
$grade = $_POST['grade'];

// Lakukan validasi data
// if (
//     empty($id_siswa) || empty($id_mapel) ||
//     empty($nilai_harian) || empty($nilai_tugas) ||
//     empty($nilai_uts) || empty($nilai_akhir) ||
//     empty($nilai_rata_rata) || empty($grade)
// ) {
//     echo "data_tidak_lengkap";
//     exit();
// }

// Buat query SQL untuk menambahkan data nilai ke dalam database
$query = "INSERT INTO nilai (id_siswa, id_mapel, nilai_harian, nilai_tugas, nilai_uts, nilai_akhir, nilai_rata_rata, grade) 
          VALUES ('$id_siswa', '$id_mapel', '$nilai_harian', '$nilai_tugas', '$nilai_uts', '$nilai_akhir', '$nilai_rata_rata', '$grade')";

// Jalankan query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error: " . mysqli_error($koneksi);
}

// Tutup koneksi ke database
mysqli_close($koneksi);