<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_siswa       = $_POST['id_siswa'];
$id_mapel       = $_POST['id_mapel'];
$nilai_harian   = $_POST['nilai_harian'];
$nilai_tugas    = $_POST['nilai_tugas'];
$nilai_uts      = $_POST['nilai_uts'];
$nilai_akhir    = $_POST['nilai_akhir'];
$nilai_rata_rata = $_POST['nilai_rata_rata'];
$grade          = $_POST['grade'];

// Cek validasi
if (
    empty($id_siswa) || empty($id_mapel) ||
    empty($nilai_harian) || empty($nilai_tugas) ||
    empty($nilai_uts) || empty($nilai_akhir) ||
    empty($nilai_rata_rata) || empty($grade)
) {
    echo "data_tidak_lengkap";
    exit();
}

/* ----------------------------------------
   1. CEK DATA SEMESTER SISWA
---------------------------------------- */

// Ambil semester terakhir siswa
$cekSemester = mysqli_query($koneksi, "
    SELECT id_semester, semester, id_kelas 
    FROM semester 
    WHERE id_siswa = '$id_siswa'
    ORDER BY id_semester DESC 
    LIMIT 1
");

if (mysqli_num_rows($cekSemester) > 0) {

    // Jika sudah ada semester → gunakan semester terakhir
    $d = mysqli_fetch_assoc($cekSemester);
    $id_semester = $d['id_semester'];
    $id_kelas    = $d['id_kelas'];

} else {

    // Jika belum ada semester → buat semester 1 otomatis
    // Ambil kelas siswa dari tabel siswa
    $qKelas = mysqli_query($koneksi, "SELECT id_kelas FROM siswa WHERE id_siswa='$id_siswa'");
    $dKelas = mysqli_fetch_assoc($qKelas);
    $id_kelas = $dKelas['id_kelas'];

    // Insert semester baru
    mysqli_query($koneksi, "
        INSERT INTO semester (semester, id_siswa, id_kelas)
        VALUES ('1', '$id_siswa', '$id_kelas')
    ");

    // Ambil id_semester yang barusan dibuat
    $id_semester = mysqli_insert_id($koneksi);
}

/* ----------------------------------------
   2. MASUKKAN NILAI KE TABEL NILAI
---------------------------------------- */
$query = "
    INSERT INTO nilai 
    (id_siswa, id_mapel, id_semester, nilai_harian, nilai_tugas, nilai_uts, nilai_akhir, nilai_rata_rata, grade)
    VALUES 
    ('$id_siswa', '$id_mapel', '$id_semester', '$nilai_harian', '$nilai_tugas', '$nilai_uts', '$nilai_akhir', '$nilai_rata_rata', '$grade')
";

if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>
