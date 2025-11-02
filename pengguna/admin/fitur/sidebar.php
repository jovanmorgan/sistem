<?php
include '../../keamanan/koneksi.php';

$current_pages = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ".php");
$id_kelas_aktif = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : null;

$menu_items = [
    'dashboard' => ['label' => 'Dashboard', 'icon' => 'fas fa-tv'],
    'guru' => ['label' => 'Guru', 'icon' => 'fas fa-chalkboard-teacher'],
    'kelas' => ['label' => 'Kelas', 'icon' => 'fas fa-school'],
    'wali_kelas' => ['label' => 'Wali Kelas', 'icon' => 'fas fa-user-friends'],
    'siswa' => ['label' => 'Siswa', 'icon' => 'fas fa-user-graduate'],
    'mapel' => ['label' => 'Mata Pelajaran', 'icon' => 'fas fa-book-open'],
    'absensi' => ['label' => 'Absensi', 'icon' => 'fas fa-calendar-check'],
    'jadwal_kbm' => ['label' => 'Jadwal', 'icon' => 'fas fa-calendar-alt'],
    'pengumuman' => ['label' => 'Berita', 'icon' => 'fas fa-bullhorn'],
    'data_nilai' => ['label' => 'Nilai', 'icon' => 'fas fa-award'],
    'profile' => ['label' => 'Profile Saya', 'icon' => 'fas fa-user'],
    'log_out' => ['label' => 'Log Out', 'icon' => 'fas fa-sign-out-alt']
];

// ambil daftar kelas dari DB
$query_kelas = "SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC";
$result_kelas = mysqli_query($koneksi, $query_kelas);

$kelas_list = [];
if ($result_kelas && mysqli_num_rows($result_kelas) > 0) {
    while ($row = mysqli_fetch_assoc($result_kelas)) {
        $kelas_list[] = $row;
    }
}

$is_siswa_open   = ($current_pages == 'siswa');
$is_data_nilai_open   = ($current_pages == 'data_nilai');
$is_absensi_open = ($current_pages == 'absensi');
?>

<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4"
    id="sidenav-main" style="z-index: 99;">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-muted opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="dashboard">
            <img src="../../assets/img/smp/lg1.png" class="navbar-brand-img h-100"
                style="position: relative; top: -4px;" alt="main_logo">
            <span class="ms-1" style="font-weight: 700; font-size: 20px;">SMP ANGKASA</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">

    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main" style="height: auto;">
        <ul class="navbar-nav">

            <!-- Dashboard tetap di luar -->
            <li class="nav-item">
                <a class="nav-link <?= $current_pages == 'dashboard' ? 'active' : ''; ?>" href="dashboard">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-tv text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>

            <!-- DATA MASTER -->
            <?php
            $data_master_items = array_filter($menu_items, function ($key) {
                return !in_array($key, ['dashboard', 'profile', 'log_out']);
            }, ARRAY_FILTER_USE_KEY);

            $is_data_master_open = in_array($current_pages, array_keys($data_master_items));
            ?>
            <li class="nav-item">
                <a class="nav-link <?= $is_data_master_open ? '' : 'collapsed'; ?>" data-bs-toggle="collapse"
                    href="#dataMasterSubmenu" role="button"
                    aria-expanded="<?= $is_data_master_open ? 'true' : 'false'; ?>" aria-controls="dataMasterSubmenu">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-database text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Data Master</span>
                </a>

                <div class="collapse <?= $is_data_master_open ? 'show' : ''; ?>" id="dataMasterSubmenu">
                    <ul class="nav ms-4 ps-3">

                        <?php foreach ($data_master_items as $page => $item): ?>
                            <?php
                            // Menu yang punya submenu kelas
                            $has_kelas_dropdown = in_array($page, ['siswa', 'absensi', 'data_nilai']);
                            $is_open = ($current_pages == $page);
                            ?>

                            <?php if ($has_kelas_dropdown): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $is_open ? '' : 'collapsed'; ?>" data-bs-toggle="collapse"
                                        href="#<?= $page ?>Submenu" role="button"
                                        aria-expanded="<?= $is_open ? 'true' : 'false'; ?>" aria-controls="<?= $page ?>Submenu">
                                        <i class="<?= $item['icon']; ?> text-sm me-2"></i>
                                        <?= $item['label']; ?>
                                    </a>
                                    <div class="collapse <?= $is_open ? 'show' : ''; ?>" id="<?= $page ?>Submenu">
                                        <ul class="nav ms-4 ps-3">
                                            <?php foreach ($kelas_list as $kelas): ?>
                                                <li class="nav-item">
                                                    <a class="nav-link <?= $id_kelas_aktif == $kelas['id_kelas'] && $current_pages == $page ? 'active' : ''; ?>"
                                                        href="<?= $page ?>?id_kelas=<?= $kelas['id_kelas']; ?>">
                                                        <?= htmlspecialchars($kelas['nama_kelas']); ?>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </li>
                            <?php else: ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $current_pages == $page ? 'active' : ''; ?>" href="<?= $page ?>">
                                        <i class="<?= $item['icon']; ?> text-sm me-2"></i>
                                        <?= $item['label']; ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>

                    </ul>
                </div>
            </li>

            <!-- PROFILE -->
            <li class="nav-item">
                <a class="nav-link <?= $current_pages == 'profile' ? 'active' : ''; ?>" href="profile">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-user text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Profile Saya</span>
                </a>
            </li>

            <!-- LOG OUT -->
            <li class="nav-item">
                <a class="nav-link text-danger" href="log_out">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-sign-out-alt text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Log Out</span>
                </a>
            </li>
        </ul>
    </div>
</aside>