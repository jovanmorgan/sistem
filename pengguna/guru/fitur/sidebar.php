<?php
include '../../keamanan/koneksi.php';

// Ambil nama halaman saat ini
$current_pages = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ".php");

// Tangkap id_kelas dari GET jika ada
$id_kelas_aktif = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : null;

// Ambil data kelas dari database
$query_kelas = "SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC";
$result_kelas = mysqli_query($koneksi, $query_kelas);

$kelas_list = [];
if ($result_kelas && mysqli_num_rows($result_kelas) > 0) {
    while ($row = mysqli_fetch_assoc($result_kelas)) {
        $kelas_list[] = $row;
    }
}

// Daftar menu utama
$menu_items = [
    'dashboard' => ['label' => 'Dashboard', 'icon' => 'fas fa-tv'],
    // 'jadwal_kbm' => ['label' => 'Jadwal KBM', 'icon' => 'fas fa-calendar-alt'],
    'profile' => ['label' => 'Profile Saya', 'icon' => 'fas fa-user'],
    'log_out' => ['label' => 'Log Out', 'icon' => 'fas fa-sign-out-alt']
];
?>

<!-- Sidebar -->
<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4"
    id="sidenav-main" style="z-index:99; background-color:#f4f9ff; box-shadow:0 0 15px rgba(0,0,0,0.1);">

    <div class="sidenav-header text-center py-3">
        <a class="navbar-brand m-0" href="dashboard">
            <img src="../../assets/img/smp/lg1.png" class="navbar-brand-img h-100" style="position:relative; top:-3px;"
                alt="main_logo">
            <span class="ms-1"
                style="font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight:700; font-size:20px; color:#1e4f91;">
                SMP ANGKASA
            </span>
        </a>
    </div>

    <hr class="horizontal mt-0 mb-2" style="border-color:#cce0ff;">

    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main" style="height:auto;">
        <ul class="navbar-nav">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link <?= $current_pages == 'dashboard' ? 'active' : ''; ?>" href="dashboard"
                    style="color:#1e4f91; font-weight:600;">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center"
                        style="color:#1e4f91;">
                        <i class="fas fa-tv"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>

            <!-- Jadwal KBM -->
            <li class="nav-item">
                <a class="nav-link <?= $current_pages == 'jadwal_kbm' ? 'active' : ''; ?>" href="jadwal_kbm"
                    style="color:#1e4f91; font-weight:600;">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center"
                        style="color:#1e4f91;">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <span class="nav-link-text ms-1">Jadwal KBM</span>
                </a>
            </li>

            <!-- Dropdown Data Master -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#dataMasterSubmenu" role="button"
                    aria-expanded="false" aria-controls="dataMasterSubmenu" style="color:#1e4f91; font-weight:600;">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center"
                        style="color:#1e4f91;">
                        <i class="fas fa-database"></i>
                    </div>
                    <span class="nav-link-text ms-1">Data Master</span>
                </a>
                <div class="collapse" id="dataMasterSubmenu">
                    <ul class="nav ms-4 ps-3">

                        <!-- Submenu Siswa -->
                        <li class="nav-item">
                            <a class="nav-link collapsed" data-bs-toggle="collapse" href="#siswaSubmenu" role="button"
                                aria-expanded="false" aria-controls="siswaSubmenu" style="color:#1e4f91;">
                                <i class="fas fa-user-graduate me-2"></i>Siswa
                            </a>
                            <div class="collapse" id="siswaSubmenu">
                                <ul class="nav ms-3 ps-2">
                                    <?php foreach ($kelas_list as $kelas): ?>
                                        <li class="nav-item">
                                            <a class="nav-link <?= ($id_kelas_aktif == $kelas['id_kelas'] && $current_pages == 'siswa') ? 'active' : ''; ?>"
                                                href="siswa?id_kelas=<?= $kelas['id_kelas']; ?>">
                                                <?= htmlspecialchars($kelas['nama_kelas']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </li>

                        <!-- Submenu Absensi -->
                        <li class="nav-item">
                            <a class="nav-link collapsed" data-bs-toggle="collapse" href="#absensiSubmenu" role="button"
                                aria-expanded="false" aria-controls="absensiSubmenu" style="color:#1e4f91;">
                                <i class="fas fa-calendar-check me-2"></i>Absensi
                            </a>
                            <div class="collapse" id="absensiSubmenu">
                                <ul class="nav ms-3 ps-2">
                                    <?php foreach ($kelas_list as $kelas): ?>
                                        <li class="nav-item">
                                            <a class="nav-link <?= ($id_kelas_aktif == $kelas['id_kelas'] && $current_pages == 'absensi') ? 'active' : ''; ?>"
                                                href="absensi?id_kelas=<?= $kelas['id_kelas']; ?>">
                                                <?= htmlspecialchars($kelas['nama_kelas']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </li>

                        <!-- Submenu Data Nilai -->
                        <li class="nav-item">
                            <a class="nav-link collapsed" data-bs-toggle="collapse" href="#nilaiSubmenu" role="button"
                                aria-expanded="false" aria-controls="nilaiSubmenu" style="color:#1e4f91;">
                                <i class="fas fa-award me-2"></i>Data Nilai
                            </a>
                            <div class="collapse" id="nilaiSubmenu">
                                <ul class="nav ms-3 ps-2">
                                    <?php foreach ($kelas_list as $kelas): ?>
                                        <li class="nav-item">
                                            <a class="nav-link <?= ($id_kelas_aktif == $kelas['id_kelas'] && $current_pages == 'data_nilai') ? 'active' : ''; ?>"
                                                href="nilai?id_kelas=<?= $kelas['id_kelas']; ?>">
                                                <?= htmlspecialchars($kelas['nama_kelas']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </li>

                    </ul>
                </div>
            </li>

            <!-- Profile -->
            <li class="nav-item">
                <a class="nav-link <?= $current_pages == 'profile' ? 'active' : ''; ?>" href="profile"
                    style="color:#1e4f91; font-weight:600;">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center"
                        style="color:#1e4f91;">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="nav-link-text ms-1">Profile Saya</span>
                </a>
            </li>

            <!-- Logout -->
            <li class="nav-item">
                <a class="nav-link <?= $current_pages == 'log_out' ? 'active' : ''; ?>" href="log_out"
                    style="color:#1e4f91; font-weight:600;">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center"
                        style="color:#1e4f91;">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <span class="nav-link-text ms-1">Log Out</span>
                </a>
            </li>
        </ul>
    </div>
</aside>