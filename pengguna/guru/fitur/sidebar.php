<?php
include '../../keamanan/koneksi.php';

// Ambil nama halaman saat ini
$current_pages = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ".php");

// Tangkap id_kelas dari GET jika ada
$id_kelas_aktif = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : null;

/* ---------------------------------------------------------
   AMBIL KELAS YANG DIMILIKI GURU (guru_kelas)
----------------------------------------------------------*/
$query_kelas = "
    SELECT k.id_kelas, k.nama_kelas 
    FROM kelas k
    INNER JOIN guru_kelas gk ON k.id_kelas = gk.id_kelas
    WHERE gk.id_guru = $id_guru
    ORDER BY k.nama_kelas ASC
";

$result_kelas = mysqli_query($koneksi, $query_kelas);

$kelas_list = [];
if ($result_kelas && mysqli_num_rows($result_kelas) > 0) {
    while ($row = mysqli_fetch_assoc($result_kelas)) {
        $kelas_list[] = $row;
    }
}

/* ---------------------------------------------------------
   CEK SUBMENU MANA YANG AKTIF
----------------------------------------------------------*/
$isSiswaPage   = ($current_pages == 'siswa');
$isAbsensiPage = ($current_pages == 'absensi');
$isNilaiPage   = ($current_pages == 'nilai' || $current_pages == 'data_nilai');

$isDataMasterOpen = ($isSiswaPage || $isAbsensiPage || $isNilaiPage);
?>

<!-- SIDEBAR -->
<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4"
    id="sidenav-main" style="z-index:99; background-color:#f4f9ff; box-shadow:0 0 15px rgba(0,0,0,0.1);">

    <!-- HEADER LOGO -->
    <div class="sidenav-header text-center py-3">
        <a class="navbar-brand m-0" href="dashboard">
            <img src="../../assets/img/smp/lg1.png" class="navbar-brand-img h-100" style="position:relative; top:-3px;">
            <span class="ms-1" style="font-weight:700; font-size:20px; color:#1e4f91;">
                SMP ANGKASA
            </span>
        </a>
    </div>

    <hr class="horizontal mt-0 mb-2" style="border-color:#cce0ff;">

    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main" style="height:auto;">
        <ul class="navbar-nav">

            <!-- DASHBOARD -->
            <li class="nav-item">
                <a class="nav-link <?= $current_pages == 'dashboard' ? 'active' : ''; ?>" href="dashboard"
                    style="color:#1e4f91; font-weight:600;">
                    <div class="icon icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-tv"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>

            <!-- JADWAL KBM -->
            <li class="nav-item">
                <a class="nav-link <?= $current_pages == 'jadwal_kbm' ? 'active' : ''; ?>" href="jadwal_kbm"
                    style="color:#1e4f91; font-weight:600;">
                    <div class="icon icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <span class="nav-link-text ms-1">Jadwal KBM</span>
                </a>
            </li>

            <!-- DATA MASTER -->
            <li class="nav-item">
                <a class="nav-link <?= $isDataMasterOpen ? '' : 'collapsed'; ?>"
                   data-bs-toggle="collapse"
                   href="#dataMasterSubmenu"
                   aria-expanded="<?= $isDataMasterOpen ? 'true' : 'false'; ?>"
                   style="color:#1e4f91; font-weight:600;">
                    <div class="icon icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-database"></i>
                    </div>
                    <span class="nav-link-text ms-1">Data Master</span>
                </a>

                <!-- DATA MASTER SUBMENU -->
                <div class="collapse <?= $isDataMasterOpen ? 'show' : ''; ?>" id="dataMasterSubmenu">
                    <ul class="nav ms-4 ps-3">

                        <!-- SISWA -->
                        <li class="nav-item">
                            <a class="nav-link <?= $isSiswaPage ? '' : 'collapsed'; ?>"
                               data-bs-toggle="collapse"
                               href="#siswaSubmenu"
                               aria-expanded="<?= $isSiswaPage ? 'true' : 'false'; ?>"
                               style="color:#1e4f91;">
                                <i class="fas fa-user-graduate me-2"></i> Siswa
                            </a>
                            <div class="collapse <?= $isSiswaPage ? 'show' : ''; ?>" id="siswaSubmenu">
                                <ul class="nav ms-3 ps-2">
                                    <?php foreach ($kelas_list as $kelas): ?>
                                        <li class="nav-item">
                                            <a class="nav-link <?= ($id_kelas_aktif == $kelas['id_kelas'] && $isSiswaPage) ? 'active' : ''; ?>"
                                                href="siswa?id_kelas=<?= $kelas['id_kelas']; ?>">
                                                <?= htmlspecialchars($kelas['nama_kelas']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </li>

                        <!-- ABSENSI -->
                        <li class="nav-item">
                            <a class="nav-link <?= $isAbsensiPage ? '' : 'collapsed'; ?>"
                               data-bs-toggle="collapse"
                               href="#absensiSubmenu"
                               aria-expanded="<?= $isAbsensiPage ? 'true' : 'false'; ?>"
                               style="color:#1e4f91;">
                                <i class="fas fa-calendar-check me-2"></i> Absensi
                            </a>
                            <div class="collapse <?= $isAbsensiPage ? 'show' : ''; ?>" id="absensiSubmenu">
                                <ul class="nav ms-3 ps-2">
                                    <?php foreach ($kelas_list as $kelas): ?>
                                        <li class="nav-item">
                                            <a class="nav-link <?= ($id_kelas_aktif == $kelas['id_kelas'] && $isAbsensiPage) ? 'active' : ''; ?>"
                                                href="absensi?id_kelas=<?= $kelas['id_kelas']; ?>">
                                                <?= htmlspecialchars($kelas['nama_kelas']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </li>

                        <!-- DATA NILAI -->
                        <li class="nav-item">
                            <a class="nav-link <?= $isNilaiPage ? '' : 'collapsed'; ?>"
                               data-bs-toggle="collapse"
                               href="#nilaiSubmenu"
                               aria-expanded="<?= $isNilaiPage ? 'true' : 'false'; ?>"
                               style="color:#1e4f91;">
                                <i class="fas fa-award me-2"></i> Data Nilai
                            </a>
                            <div class="collapse <?= $isNilaiPage ? 'show' : ''; ?>" id="nilaiSubmenu">
                                <ul class="nav ms-3 ps-2">
                                    <?php foreach ($kelas_list as $kelas): ?>
                                        <li class="nav-item">
                                            <a class="nav-link <?= ($id_kelas_aktif == $kelas['id_kelas'] && $isNilaiPage) ? 'active' : ''; ?>"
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

            <!-- PROFILE -->
            <li class="nav-item">
                <a class="nav-link <?= $current_pages == 'profile' ? 'active' : ''; ?>" href="profile"
                    style="color:#1e4f91; font-weight:600;">
                    <div class="icon icon-sm border-radius-md text-center me-2">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="nav-link-text ms-1">Profile Saya</span>
                </a>
            </li>

            <!-- LOGOUT -->
            <li class="nav-item">
                <a class="nav-link <?= $current_pages == 'log_out' ? 'active' : ''; ?>" href="log_out"
                    style="color:#1e4f91; font-weight:600;">
                    <div class="icon icon-sm border-radius-md text-center me-2">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <span class="nav-link-text ms-1">Log Out</span>
                </a>
            </li>

        </ul>
    </div>
</aside>
