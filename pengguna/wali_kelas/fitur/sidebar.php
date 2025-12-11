<?php
// Ambil nama halaman saat ini
$current_pages = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ".php");

// Daftar menu sidebar
$menu_items = [
    'dashboard' => ['label' => 'Dashboard', 'icon' => 'fas fa-tv'],
    'kelas' => ['label' => 'Kelas', 'icon' => 'fas fa-school'],
    'siswa' => ['label' => 'Siswa', 'icon' => 'fas fa-user-graduate'],
    // 'absensi' => ['label' => 'Absensi', 'icon' => 'fas fa-calendar-check'],
    'jadwal_kbm' => ['label' => 'Jadwal KBM', 'icon' => 'fas fa-calendar-alt'],
    'nilai' => ['label' => 'Nilai', 'icon' => 'fas fa-award'],
    'profile' => ['label' => 'Profile Saya', 'icon' => 'fas fa-user'],
    'log_out' => ['label' => 'Log Out', 'icon' => 'fas fa-sign-out-alt']
];
?>

<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4"
    id="sidenav-main" style="z-index: 99;">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-muted opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="dashboard">
            <img src="../../assets/img/smp/lg1.png" class="navbar-brand-img h-100"
                style="position: relative; bottom: 0;" alt="main_logo">
            <span class="ms-1"
                style="font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 700; font-size: 20px; position: relative; bottom: -4px;">
                SMP ANGKASA
            </span>
        </a>
    </div>

    <hr class="horizontal dark mt-0">

    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main" style="height: auto;">
        <ul class="navbar-nav">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link <?= $current_pages == 'dashboard' ? 'active' : ''; ?>" href="dashboard">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-tv text-sidebar text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>

            <!-- Dropdown Data Master -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" href="#dataMasterMenu" role="button"
                    aria-expanded="<?= in_array($current_pages, ['kelas', 'siswa', 'jadwal_kbm', 'nilai']) ? 'true' : 'false'; ?>"
                    aria-controls="dataMasterMenu">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-database text-sidebar text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Data Master</span>
                </a>

                <div class="collapse <?= in_array($current_pages, ['kelas', 'siswa', 'jadwal_kbm', 'nilai']) ? 'show' : ''; ?>"
                    id="dataMasterMenu">
                    <ul class="nav ms-4 ps-3">
                        <?php foreach ($menu_items as $page => $item): ?>
                            <?php if (!in_array($page, ['dashboard', 'profile', 'log_out'])): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $current_pages == $page ? 'active' : ''; ?>" href="<?= $page ?>">
                                        <i class="<?= $item['icon']; ?> text-sidebar me-2"></i>
                                        <?= $item['label']; ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>

            <!-- Profile -->
            <li class="nav-item">
                <a class="nav-link <?= $current_pages == 'profile' ? 'active' : ''; ?>" href="profile">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-user text-sidebar text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Profile Saya</span>
                </a>
            </li>

            <!-- Log Out -->
            <li class="nav-item">
                <a class="nav-link" href="log_out">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-sign-out-alt text-sidebar text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Log Out</span>
                </a>
            </li>
        </ul>
    </div>
</aside>