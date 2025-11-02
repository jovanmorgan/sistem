<?php
session_start();

// Hapus sesi id_kepala_sekolah jika ada
if (isset($_SESSION['id_kepala_sekolah'])) {
    unset($_SESSION['id_kepala_sekolah']);
}

// Redirect pengguna kembali ke halaman login
header("Location: ../../berlangganan/login");
exit;
