<?php
// Dapatkan nama halaman dari URL saat ini tanpa ekstensi .php
$current_page = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ".php");

// Tentukan judul halaman berdasarkan nama file
switch ($current_page) {
    case 'dashboard':
        $page_title = 'Dashboard';
        $icon = 'ni ni-tv-2';
        break;
    case 'kepala_sekolah':
        $page_title = 'Kepala Sekolah';
        $icon = 'ni ni-user-tie';
        break;
    case 'guru':
        $page_title = 'Guru';
        $icon = 'ni ni-chalkboard-teacher';
        break;
    case 'wali_kelas':
        $page_title = 'Wali Kelas';
        $icon = 'ni ni-user-friends';
        break;
    case 'kelas':
        $page_title = 'Kelas';
        $icon = 'ni ni-school';
        break;
    case 'siswa':
        $page_title = 'Siswa';
        $icon = 'ni ni-user-graduate';
        break;
    case 'mapel':
        $page_title = 'Mata Pelajaran';
        $icon = 'ni ni-book-open';
        break;
    case 'absensi':
        $page_title = 'Absensi';
        $icon = 'ni ni-calendar-grid-58';
        break;
    case 'jadwal_kbm':
        $page_title = 'Jadwal';
        $icon = 'ni ni-calendar-alternate';
        break;
    case 'pengumuman':
        $page_title = 'Pengumuman';
        $icon = 'ni ni-bell-55';
        break;
    case 'nilai':
        $page_title = 'Nilai';
        $icon = 'ni ni-chart-bar-32';
        break;
    case 'data_nilai':
        $page_title = 'Data Nilai';
        $icon = 'ni ni-chart-bar-32';
        break;
    case 'tentang':
        $page_title = 'Tentang Kami';
        $icon = 'ni ni-email-83';
        break;
    case 'profile':
        $page_title = 'Profile Saya';
        $icon = 'ni ni-single-02';
        break;
    case 'log_out':
        $page_title = 'Log Out';
        $icon = 'ni ni-single-copy-04';
        break;
    default:
        $page_title = 'Admin Dashboard';
        $icon = 'ni ni-tv-2';
        break;
}
