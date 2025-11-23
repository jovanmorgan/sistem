<?php include 'fitur/penggunah.php'; ?>

<!DOCTYPE html>
<html lang="en">

<?php include 'fitur/head.php'; ?>

<?php include 'fitur/nama_halaman.php'; ?>

<body class="g-sidenav-show   bg-gray-100">
    <div class="min-height-300 bg-perfect position-absolute w-100"></div>

    <!-- sidebar -->
    <?php include 'fitur/sidebar.php'; ?>

    <main class="main-content position-relative border-radius-lg ">

        <!-- Navbar -->
        <?php include 'fitur/navbar.php'; ?>
        <!-- End Navbar -->

        <div class="container-fluid py-4">
            <div class="row">

                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-body px-3 pt-3 pb-2">
                            <div class="card-header pb-0 text-center">
                                <h4>Selamat Datang, Admin!</h4>
                                <p class="text-sm">
                                    Berikut adalah tabel <?= htmlspecialchars($page_title) ?> data absensi yang dapat
                                    Anda kelola.
                                    Gunakan fitur pencarian atau filter kelas untuk melihat data lebih spesifik.
                                </p>
                            </div>

                            <!-- Form Pencarian -->
                            <form method="GET" action="">
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" placeholder="Cari Nama Siswa..."
                                        name="search"
                                        value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
                                        style="height: 50px;">
                                    <select name="id_kelas" class="form-select" style="height:50px; max-width:200px;">
                                        <option value="0">Semua Kelas</option>
                                        <?php
                                        $kelas_query = $koneksi->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
                                        while ($k = $kelas_query->fetch_assoc()):
                                            $selected = (isset($_GET['id_kelas']) && $_GET['id_kelas'] == $k['id_kelas']) ? 'selected' : '';
                                        ?>
                                        <option value="<?= $k['id_kelas'] ?>" <?= $selected ?>>
                                            <?= htmlspecialchars($k['nama_kelas']) ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                    <button class="btn btn-outline-secondary" type="submit"
                                        style="height: 50px;">Cari</button>
                                </div>
                            </form>

                            <?php include "fitur/tombol.php" ?>
                        </div>
                    </div>
                </div>

                <?php
                include '../../keamanan/koneksi.php';

                $search = isset($_GET['search']) ? $_GET['search'] : '';
                $id_kelas = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : 0;
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $limit = 100;
                $offset = ($page - 1) * $limit;

                // Hitung total data
                $count_query = "
                SELECT COUNT(DISTINCT a.waktu) AS total
                FROM absensi a
                LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
                LEFT JOIN kelas k ON a.id_kelas = k.id_kelas
                WHERE s.nama_lengkap LIKE ? " . ($id_kelas > 0 ? "AND a.id_kelas = ?" : "");
                $stmt_count = $koneksi->prepare($count_query);
                $search_param = '%' . $search . '%';
                if ($id_kelas > 0) {
                    $stmt_count->bind_param("si", $search_param, $id_kelas);
                } else {
                    $stmt_count->bind_param("s", $search_param);
                }
                $stmt_count->execute();
                $count_result = $stmt_count->get_result()->fetch_assoc();
                $total_records = $count_result['total'];
                $total_pages = ceil($total_records / $limit);

                // Ambil data absensi
                $query = "
                SELECT 
                    a.id_absensi,
                    a.waktu,
                    a.waktu_berakhir_mengajar,
                    a.tahun_ajaran,
                    a.keterangan,
                    s.nis AS nis_siswa,
                    s.nama_lengkap AS nama_siswa,
                    g.nama_lengkap AS nama_guru,
                    g.nip AS nip_guru,
                    k.nama_kelas
                FROM absensi a
                LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
                LEFT JOIN guru g ON a.id_guru = g.id_guru
                LEFT JOIN kelas k ON a.id_kelas = k.id_kelas
                WHERE s.nama_lengkap LIKE ? " . ($id_kelas > 0 ? "AND a.id_kelas = ?" : "") . "
                ORDER BY a.waktu DESC
                LIMIT ?, ?";
                $stmt = $koneksi->prepare($query);
                if ($id_kelas > 0) {
                    $stmt->bind_param("siii", $search_param, $id_kelas, $offset, $limit);
                } else {
                    $stmt->bind_param("sii", $search_param, $offset, $limit);
                }
                $stmt->execute();
                $result = $stmt->get_result();

                // Grouping
                $absensi_grouped = [];
                while ($row = $result->fetch_assoc()) {
                    $key = $row['waktu'] . '|' . $row['waktu_berakhir_mengajar'];
                    if (!isset($absensi_grouped[$key])) {
                        $absensi_grouped[$key] = ['info' => $row, 'siswa' => []];
                    }
                    $absensi_grouped[$key]['siswa'][] = [
                        'nis' => $row['nis_siswa'],
                        'nama' => $row['nama_siswa'],
                        'keterangan' => $row['keterangan']
                    ];
                }

                // Hari dan bulan Indonesia
                $hari = [
                    'Monday' => 'Senin',
                    'Tuesday' => 'Selasa',
                    'Wednesday' => 'Rabu',
                    'Thursday' => 'Kamis',
                    'Friday' => 'Jumat',
                    'Saturday' => 'Sabtu',
                    'Sunday' => 'Minggu'
                ];
                $bulan = [
                    'January' => 'Januari',
                    'February' => 'Februari',
                    'March' => 'Maret',
                    'April' => 'April',
                    'May' => 'Mei',
                    'June' => 'Juni',
                    'July' => 'Juli',
                    'August' => 'Agustus',
                    'September' => 'September',
                    'October' => 'Oktober',
                    'November' => 'November',
                    'December' => 'Desember'
                ];
                ?>

                <div class="row" id="load_data">
                    <?php
                    $nomor = $offset + 1;
                    foreach ($absensi_grouped as $key => $group):
                        $info = $group['info'];
                        $siswa_list = $group['siswa'];

                        $count = ['Hadir' => 0, 'Sakit' => 0, 'Izin' => 0, 'Alpha' => 0];
                        foreach ($siswa_list as $s) {
                            if (isset($count[$s['keterangan']])) {
                                $count[$s['keterangan']]++;
                            }
                        }

                        $date = new DateTime($info['waktu']);
                        $formatted_waktu = strtr($date->format('l, j F Y H:i'), $hari);
                        $formatted_waktu = strtr($formatted_waktu, $bulan);
                        $date_akhir = new DateTime($info['waktu_berakhir_mengajar']);
                        $formatted_waktu_akhir = strtr($date_akhir->format('l, j F Y H:i'), $hari);
                        $formatted_waktu_akhir = strtr($formatted_waktu_akhir, $bulan);

                        $detail_id = 'detail_' . md5($key);
                    ?>
                    <div class="col-md-6 col-lg-6 mb-4">
                        <div class="card border border-primary shadow h-100">
                            <div
                                class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0 text-white">#<?= $nomor++ ?></h6>
                                    <small>Guru: <?= htmlspecialchars($info['nama_guru']) ?>
                                        (<?= htmlspecialchars($info['nip_guru']) ?>)</small>
                                </div>
                                <span
                                    class="badge bg-light text-dark"><?= htmlspecialchars($info['nama_kelas']) ?></span>
                            </div>

                            <div class="card-body">
                                <p><strong>Waktu Mulai:</strong> <?= $formatted_waktu ?> WIB</p>
                                <p><strong>Waktu Selesai:</strong> <?= $formatted_waktu_akhir ?> WIB</p>
                                <hr>

                                <strong>Rekap Absensi:</strong>
                                <div class="mt-2 mb-3">
                                    <span class="badge bg-success pointer"
                                        onclick="filterDetail('<?= $detail_id ?>','Hadir')">Hadir:
                                        <?= $count['Hadir'] ?></span>
                                    <span class="badge bg-warning text-dark pointer"
                                        onclick="filterDetail('<?= $detail_id ?>','Izin')">Izin:
                                        <?= $count['Izin'] ?></span>
                                    <span class="badge bg-info text-dark pointer"
                                        onclick="filterDetail('<?= $detail_id ?>','Sakit')">Sakit:
                                        <?= $count['Sakit'] ?></span>
                                    <span class="badge bg-danger pointer"
                                        onclick="filterDetail('<?= $detail_id ?>','Alpha')">Alpha:
                                        <?= $count['Alpha'] ?></span>
                                    <span class="badge bg-secondary pointer"
                                        onclick="filterDetail('<?= $detail_id ?>','Semua')">Semua</span>
                                </div>

                                <button class="btn btn-outline-primary btn-sm mb-3" type="button"
                                    onclick="toggleDetail('<?= $detail_id ?>')">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </button>

                                <div id="<?= $detail_id ?>" class="table-responsive mt-2" style="display: none;">
                                    <table class="table table-bordered table-sm">
                                        <thead class="table-light">
                                            <tr>
                                                <th>NIS</th>
                                                <th>Nama</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($siswa_list as $siswa): ?>
                                            <tr data-keterangan="<?= htmlspecialchars($siswa['keterangan']) ?>">
                                                <td><?= htmlspecialchars($siswa['nis']) ?></td>
                                                <td><?= htmlspecialchars($siswa['nama']) ?></td>
                                                <td>
                                                    <?php
                                                            $badge = match ($siswa['keterangan']) {
                                                                'Hadir' => 'success',
                                                                'Sakit' => 'info',
                                                                'Izin' => 'warning',
                                                                'Alpha' => 'danger',
                                                                default => 'secondary',
                                                            };
                                                            ?>
                                                    <span class="badge bg-<?= $badge ?>">
                                                        <?= htmlspecialchars($siswa['keterangan']) ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-sm btn-warning"
                                        onclick="openEditModal('<?= $info['waktu'] ?>', '<?= $info['waktu_berakhir_mengajar'] ?>', '<?= $info['id_absensi'] ?>')">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="hapus('<?= $info['id_absensi'] ?>')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <script>
                function toggleDetail(id) {
                    const el = document.getElementById(id);
                    el.style.display = el.style.display === "none" ? "block" : "none";
                }

                function filterDetail(detailId, status) {
                    const table = document.getElementById(detailId);
                    if (!table) return;
                    const rows = table.querySelectorAll("tbody tr");
                    rows.forEach(row => {
                        const ket = row.getAttribute("data-keterangan");
                        row.style.display = (status === "Semua" || ket === status) ? "" : "none";
                    });
                    table.style.display = "block";
                }
                </script>

                <style>
                .pointer {
                    cursor: pointer;
                }
                </style>

                <?php if ($total_pages > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link"
                                href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&id_kelas=<?= $id_kelas ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>

                <?php include_once 'fitur/footer.php'; ?>
            </div>
        </div>
    </main>


    <!-- awal pop Up -->

    <div class="modal-pop-up" style="z-index: 100">


        <!-- Modal Tambah -->
        <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah <?= $page_title ?></h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="tambahForm" method="POST" action="proses/kelas/tambah.php">

                            <?php include '../../keamanan/koneksi.php'; ?>

                            <!-- ID Siswa -->
                            <div class="mb-3">
                                <label for="id_siswa" class="form-label">Siswa</label>
                                <select name="id_siswa" id="id_siswa" class="form-select" required>
                                    <option value="">Pilih Siswa</option>
                                    <?php
                                    $siswa_result = $koneksi->query("SELECT id_siswa, nis, nama_lengkap FROM siswa ORDER BY nama_lengkap ASC");
                                    while ($siswa = $siswa_result->fetch_assoc()) {
                                        echo '<option value="' . $siswa['id_siswa'] . '">' . htmlspecialchars($siswa['nis'] . ' - ' . $siswa['nama_lengkap']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- ID Guru -->
                            <div class="mb-3">
                                <label for="id_guru" class="form-label">Guru</label>
                                <select name="id_guru" id="id_guru" class="form-select" required>
                                    <option value="">Pilih Guru</option>
                                    <?php
                                    $guru_result = $koneksi->query("SELECT id_guru, nip, nama_lengkap FROM guru ORDER BY nama_lengkap ASC");
                                    while ($guru = $guru_result->fetch_assoc()) {
                                        echo '<option value="' . $guru['id_guru'] . '">' . htmlspecialchars($guru['nip'] . ' - ' . $guru['nama_lengkap']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Waktu -->
                            <div class="mb-3">
                                <label for="waktu" class="form-label">Waktu</label>
                                <input type="datetime-local" name="waktu" id="waktu" class="form-control"
                                    value="<?= date('Y-m-d\TH:i'); ?>" required>
                            </div>

                            <!-- Tahun Ajaran -->
                            <div class="mb-3">
                                <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" id="tahun_ajaran" class="form-control"
                                    placeholder="Contoh: 2024/2025" required>
                            </div>

                            <!-- Keterangan -->
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <select name="keterangan" id="keterangan" class="form-select" required>
                                    <option value="">Pilih Keterangan</option>
                                    <option value="Hadir">Hadir</option>
                                    <option value="Izin">Izin</option>
                                    <option value="Sakit">Sakit</option>
                                    <option value="Alpha">Alpha</option>
                                </select>
                            </div>

                            <!-- Tombol Simpan -->
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Edit -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editDataModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDataModalLabel">Edit <?= $page_title ?></h5>
                        <button type="button" class="btn-close text-dark" id="closeEditModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/kelas/edit.php">
                            <input type="hidden" id="edit_id" name="id_data">

                            <?php include '../../keamanan/koneksi.php'; ?>

                            <!-- ID Siswa -->
                            <div class="mb-3">
                                <label for="id_siswa" class="form-label">Siswa</label>
                                <select name="id_siswa" id="edit_id_siswa" class="form-select" required>
                                    <option value="">Pilih Siswa</option>
                                    <?php
                                    $siswa_result = $koneksi->query("SELECT id_siswa, nis, nama_lengkap FROM siswa ORDER BY nama_lengkap ASC");
                                    while ($siswa = $siswa_result->fetch_assoc()) {
                                        echo '<option value="' . $siswa['id_siswa'] . '">' . htmlspecialchars($siswa['nis'] . ' - ' . $siswa['nama_lengkap']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- ID Guru -->
                            <div class="mb-3">
                                <label for="id_guru" class="form-label">Guru</label>
                                <select name="id_guru" id="edit_id_guru" class="form-select" required>
                                    <option value="">Pilih Guru</option>
                                    <?php
                                    $guru_result = $koneksi->query("SELECT id_guru, nip, nama_lengkap FROM guru ORDER BY nama_lengkap ASC");
                                    while ($guru = $guru_result->fetch_assoc()) {
                                        echo '<option value="' . $guru['id_guru'] . '">' . htmlspecialchars($guru['nip'] . ' - ' . $guru['nama_lengkap']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Waktu -->
                            <div class="mb-3">
                                <label for="waktu" class="form-label">Waktu</label>
                                <input type="datetime-local" name="waktu" id="edit_waktu" class="form-control"
                                    value="<?= date('Y-m-d\TH:i'); ?>" required>
                            </div>

                            <!-- Tahun Ajaran -->
                            <div class="mb-3">
                                <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" id="edit_tahun_ajaran" class="form-control"
                                    placeholder="Contoh: 2024/2025" required>
                            </div>

                            <!-- Keterangan -->
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <select name="keterangan" id="edit_keterangan" class="form-select" required>
                                    <option value="">Pilih Keterangan</option>
                                    <option value="Hadir">Hadir</option>
                                    <option value="Izin">Izin</option>
                                    <option value="Sakit">Sakit</option>
                                    <option value="Alpha">Alpha</option>
                                </select>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
        function openEditModal(id, nis_siswa, nama_siswa, nip_guru, nama_guru, nama_kelas, waktu, tahun_ajaran,
            keterangan) {
            let editModal = new bootstrap.Modal(document.getElementById('editModal'));

            // Set nilai ke input tersembunyi
            document.getElementById('edit_id').value = id;

            // Temukan dan pilih id_siswa berdasarkan kombinasi nis + nama
            const siswaOptions = document.getElementById('edit_id_siswa').options;
            for (let i = 0; i < siswaOptions.length; i++) {
                if (siswaOptions[i].text === `${nis_siswa} - ${nama_siswa}`) {
                    siswaOptions[i].selected = true;
                    break;
                }
            }

            // Temukan dan pilih id_guru berdasarkan kombinasi nip + nama
            const guruOptions = document.getElementById('edit_id_guru').options;
            for (let i = 0; i < guruOptions.length; i++) {
                if (guruOptions[i].text === `${nip_guru} - ${nama_guru}`) {
                    guruOptions[i].selected = true;
                    break;
                }
            }

            // Set nilai waktu (konversi ke datetime-local format)
            const datetimeValue = waktu.replace(" ", "T");
            document.getElementById('edit_waktu').value = datetimeValue;

            document.getElementById('edit_tahun_ajaran').value = tahun_ajaran;
            document.getElementById('edit_keterangan').value = keterangan;

            // Tampilkan modal
            editModal.show();
        }
        </script>




    </div>

    <!-- akhir pop up -->


    <?php include_once 'fitur/js.php'; ?>
</body>

</html>

</html>