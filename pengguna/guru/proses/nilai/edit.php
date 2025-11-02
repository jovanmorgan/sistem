<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_nilai = $_POST['id_nilai']; // Ambil ID nilai yang akan diedit
$id_siswa = $_POST['id_siswa'];
$id_mapel = $_POST['id_mapel'];
$nilai_harian = $_POST['nilai_harian'];
$nilai_tugas = $_POST['nilai_tugas'];
$nilai_uts = $_POST['nilai_uts'];
$nilai_akhir = $_POST['nilai_akhir'];
$nilai_rata_rata = $_POST['nilai_rata_rata'];
$grade = $_POST['grade'];

// Lakukan validasi data
if (
    empty($id_nilai) || empty($id_siswa) || empty($id_mapel) ||
    empty($nilai_harian) || empty($nilai_tugas) ||
    empty($nilai_uts) || empty($nilai_akhir) ||
    empty($nilai_rata_rata) || empty($grade)
) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk mengupdate data nilai di dalam database
$query = "UPDATE nilai 
          SET id_siswa = '$id_siswa', 
              id_mapel = '$id_mapel', 
              nilai_harian = '$nilai_harian', 
              nilai_tugas = '$nilai_tugas', 
              nilai_uts = '$nilai_uts', 
              nilai_akhir = '$nilai_akhir', 
              nilai_rata_rata = '$nilai_rata_rata', 
              grade = '$grade'
          WHERE id_nilai = '$id_nilai'";

// Jalankan query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error: " . mysqli_error($koneksi);
}

// Tutup koneksi ke database
mysqli_close($koneksi);
