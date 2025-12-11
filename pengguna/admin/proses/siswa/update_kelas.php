<?php
include '../../../../keamanan/koneksi.php';

/* ================= AMBIL DATA ================= */
$id_siswa        = $_POST['id_siswa']        ?? '';
$id_siswa_kelas  = $_POST['id_siswa_kelas']  ?? ''; // boleh kosong
$id_kelas_baru   = $_POST['id_kelas_baru']   ?? '';
$semester        = $_POST['semester']        ?? '';
$tahun_ajaran    = $_POST['tahun_ajaran']    ?? '';

/* ================= VALIDASI ================= */
if (
    $id_siswa == '' ||
    $id_kelas_baru == '' ||
    $semester == '' ||
    $tahun_ajaran == ''
) {
    echo "data_tidak_lengkap";
    exit;
}

/* ========== CEK DUPLIKASI KELAS AKTIF ========== */
$cek = mysqli_query($koneksi, "
    SELECT 1 FROM siswa_kelas
    WHERE id_siswa='$id_siswa'
    AND id_kelas='$id_kelas_baru'
    AND semester='$semester'
    AND tahun_ajaran='$tahun_ajaran'
    AND status='aktif'
");

if (mysqli_num_rows($cek) > 0) {
    echo "data_sudah_ada";
    exit;
}

/* ================= TRANSAKSI ================= */
mysqli_begin_transaction($koneksi);

try {

    /* ✅ 1. NONAKTIFKAN KELAS LAMA (JIKA ADA) */
    if (!empty($id_siswa_kelas)) {

        $cek_lama = mysqli_query($koneksi, "
            SELECT 1 FROM siswa_kelas 
            WHERE id_siswa_kelas='$id_siswa_kelas'
        ");

        if (mysqli_num_rows($cek_lama) > 0) {
            $update_lama = mysqli_query($koneksi, "
                UPDATE siswa_kelas
                SET status='selesai'
                WHERE id_siswa_kelas='$id_siswa_kelas'
            ");

            if (!$update_lama) {
                throw new Exception('Gagal update kelas lama');
            }
        }
    }

    /* ✅ 2. INSERT KELAS BARU */
    $insert_baru = mysqli_query($koneksi, "
        INSERT INTO siswa_kelas
        (id_siswa, id_kelas, semester, tahun_ajaran, status)
        VALUES
        ('$id_siswa', '$id_kelas_baru', '$semester', '$tahun_ajaran', 'aktif')
    ");

    if (!$insert_baru) {
        throw new Exception('Gagal insert kelas baru');
    }

    /* ✅ 3. SINKRON KE TABEL SISWA */
    $update_siswa = mysqli_query($koneksi, "
        UPDATE siswa
        SET id_kelas='$id_kelas_baru',
            semester='$semester',
            tahun_ajaran='$tahun_ajaran'
        WHERE id_siswa='$id_siswa'
    ");

    if (!$update_siswa) {
        throw new Exception('Gagal update tabel siswa');
    }

    mysqli_commit($koneksi);
    echo "success";
} catch (Exception $e) {

    mysqli_rollback($koneksi);
    echo "error";
}

mysqli_close($koneksi);
