<?php include 'fitur/penggunah.php'; ?>

<!DOCTYPE html>
<html lang="en">

<?php include 'fitur/head.php'; ?>

<?php include 'fitur/nama_halaman.php'; ?>

<body translate="no" class="g-sidenav-show   bg-gray-100">
    <div class="min-height-300 bg-perfect position-absolute w-100"></div>

    <!-- sidebar -->
    <?php include 'fitur/sidebar.php'; ?>

    <main class="main-content position-relative border-radius-lg ">

        <!-- Navbar -->
        <?php include 'fitur/navbar.php'; ?>
        <!-- End Navbar -->
        <?php
        include '../../keamanan/koneksi.php';

        $tables = [
            // absensi
            'absensi' => [
                'label' => 'Absensi',
                'icon' => 'fas fa-calendar-check', // Ikon buku terbuka
                'color' => '#f4645f',
            ],
            // jadwal
            'jadwal_kbm' => [
                'label' => 'Jadwal',
                'icon' => 'fas fa-calendar-alt', // Ikon buku terbuka untuk mata pelajaran
                'color' => '#f4645f',
            ],
            'guru' => [
                'label' => 'Guru',
                'icon' => 'fas fa-chalkboard-teacher', // Ikon guru yang lebih spesifik
                'color' => '#f4645f',
            ],
            'wali_kelas' => [
                'label' => 'Wali Kelas',
                'icon' => 'fas fa-user-friends', // Ikon kelompok pengguna
                'color' => '#FFA500', // Oranye keren
            ],
            'kelas' => [
                'label' => 'Kelas',
                'icon' => 'fas fa-school', // Ikon sekolah yang lebih representatif
                'color' => '#00FF00', // Hijau keren
            ],
            'siswa' => [
                'label' => 'Siswa',
                'icon' => 'fas fa-user-graduate', // Ikon siswa
                'color' => '#0000FF', // Biru keren
            ],
            'mapel' => [
                'label' => 'Mata Pelajaran',
                'icon' => 'fas fa-book-open', // Ikon buku terbuka untuk mata pelajaran
                'color' => '#800080', // Ungu keren
            ],
            'nilai' => [
                'label' => 'Nilai',
                'icon' => 'fas fa-award', // Ikon penghargaan untuk nilai
                'color' => '#A52A2A', // Coklat keren
            ],
            'berita' => [
                'label' => 'Berita',
                'icon' => 'fas fa-newspaper', // Ikon berita
                'color' => '#FF0000', // Merah keren
            ],
        ];


        $counts = [];

        foreach ($tables as $table => $details) {
            $query = "SELECT COUNT(*) as count FROM $table";
            $result = mysqli_query($koneksi, $query);
            $row = mysqli_fetch_assoc($result);
            $counts[$table] = $row['count'];
            mysqli_free_result($result);
        }

        mysqli_close($koneksi);
        ?>

        <div class="container-fluid py-4">
            <div class="row">
                <?php foreach ($tables as $table => $details): ?>
                    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4 overflow-hidden mt-3">
                        <div class="card position-relative">
                            <a href="<?php echo $table; ?>.php" class="text-decoration-none">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-uppercase font-weight-bold">
                                                    <?php echo $details['label']; ?>
                                                </p>
                                                <h5 class="font-weight-bolder">
                                                    <?php echo isset($counts[$table]) ? $counts[$table] . " Data" : "0 Data"; ?>
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end z-index-2">
                                            <div class="icon icon-shape shadow-primary text-center rounded-circle"
                                                style="background-color: <?php echo $details['color']; ?>;">
                                                <i class="<?php echo $details['icon']; ?> text-lg opacity-10"
                                                    aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <!-- Icon Background -->
                            <i class="<?php echo $details['icon']; ?> position-absolute z-index-1"
                                style="font-size: 100px; opacity: 0.2; bottom: 1px; right: 10px; color: <?php echo $details['color']; ?>;"
                                aria-hidden="true"></i>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- footer -->
            <?php include_once 'fitur/footer.php'; ?>

        </div>
    </main>

    <!--   Core JS Files   -->
    <script src="../../assets/js/core/popper.min.js"></script>
    <script src="../../assets/js/core/bootstrap.min.js"></script>
    <script src="../../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../../assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script src="../../assets/js/plugins/chartjs.min.js"></script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="../../assets/js/argon-dashboard.min.js?v=2.0.4"></script>
</body>

</html>