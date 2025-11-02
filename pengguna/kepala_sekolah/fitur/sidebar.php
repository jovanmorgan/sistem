<?php
// Pastikan Font Awesome sudah dimuat di <head>

// Ambil nama halaman saat ini
$current_pages = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ".php");

// Daftar menu sidebar
$menu_items = [
    'dashboard' => ['label' => 'Dashboard', 'icon' => 'fas fa-tachometer-alt', 'color' => 'text-success'],
    'jadwal_kbm' => ['label' => 'Jadwal KBM', 'icon' => 'fas fa-calendar-alt', 'color' => 'text-success'],
    'guru' => ['label' => 'Guru', 'icon' => 'fas fa-chalkboard-teacher', 'color' => 'text-success'],
    // 'kelas' => ['label' => 'Kelas', 'icon' => 'fas fa-school', 'color' => 'text-success'],
    'siswa' => ['label' => 'Siswa', 'icon' => 'fas fa-user-graduate', 'color' => 'text-success'],
    'nilai' => ['label' => 'Nilai', 'icon' => 'fas fa-award', 'color' => 'text-success'],
    'profile' => ['label' => 'Profile Saya', 'icon' => 'fas fa-user', 'color' => 'text-success'],
    'log_out' => ['label' => 'Log Out', 'icon' => 'fas fa-sign-out-alt', 'color' => 'text-success']
];
?>

<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4"
    id="sidenav-main" data-color="success" style="z-index: 99;">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-success opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="dashboard">
            <img src="../../assets/img/smp/lg1.png" class="navbar-brand-img h-100"
                style="position: relative; top: -4px;" alt="main_logo">
            <span class="ms-1"
                style="font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 700; font-size: 20px; position: relative; bottom: -4px;">
                SMP ANGKASA
            </span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main" style="height: auto;">
        <ul class="navbar-nav">
            <?php foreach ($menu_items as $page => $item) : ?>
                <li class="nav-item">
                    <a class="nav-link <?= $current_pages == $page ? 'active' : ''; ?>" href="<?= $page ?>">
                        <div
                            class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="<?= $item['icon'] . ' ' . $item['color']; ?> text-sm"></i>
                        </div>
                        <span class="nav-link-text ms-1"><?= $item['label']; ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</aside>