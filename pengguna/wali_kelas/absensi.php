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

        <div class="container-fluid py-4">
            <div class="row">

                <div class="col-12">
                    <div class="card mb-4">
                        <!-- Konten Utama -->
                        <div class="card-body px-3 pt-3 pb-2">
                            <!-- Header dengan kata sambutan -->
                            <div class="card-header pb-0 text-center">
                                <h4>Selamat Datang!</h4>
                                <p class="text-sm">Berikut adalah tabel <?= htmlspecialchars($page_title) ?> data yang
                                    dapat Anda kelola. Gunakan fitur
                                    pencarian untuk menemukan data dengan cepat, atau tambahkan data baru menggunakan
                                    tombol di bawah.
                                </p>
                            </div>

                            <form method="GET" action="">
                                <div class="input-group">
                                    <!-- Input pencarian -->
                                    <input type="text" class="form-control"
                                        placeholder="Cari Data <?= htmlspecialchars($page_title) ?>..." name="search"
                                        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                                        style="height: 50px;">
                                    <!-- Tombol pencarian -->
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

                $search = $_GET['search'] ?? '';
                $page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $limit  = 100;
                $offset = ($page - 1) * $limit;

                $search_param = "%$search%";

                /* =====================================================
   HITUNG TOTAL DATA (BERDASARKAN SISWA_KELAS AKTIF)
===================================================== */
                $count_query = "
SELECT COUNT(DISTINCT a.waktu) AS total
FROM absensi a
JOIN siswa s ON a.id_siswa = s.id_siswa
JOIN siswa_kelas sk ON s.id_siswa = sk.id_siswa AND sk.status='aktif'
JOIN kelas k ON sk.id_kelas = k.id_kelas
WHERE 
    a.id_guru = ?
    AND k.id_kelas = ?
    AND s.nama_lengkap LIKE ?
";

                $stmt_count = $koneksi->prepare($count_query);
                $stmt_count->bind_param("iis", $id_guru, $id_kelas, $search_param);
                $stmt_count->execute();
                $total_data = $stmt_count->get_result()->fetch_assoc();
                $total_records = $total_data['total'];
                $total_pages = ceil($total_records / $limit);

                /* =====================================================
   AMBIL DATA ABSENSI (KELAS DARI siswa_kelas)
===================================================== */
                $query = "
SELECT 
    a.id_absensi,
    a.waktu,
    a.waktu_berakhir_mengajar,
    a.tahun_ajaran,
    a.keterangan,

    s.nis,
    s.nama_lengkap,

    g.nip,
    g.nama_lengkap AS nama_guru,

    k.nama_kelas

FROM absensi a
JOIN siswa s ON a.id_siswa = s.id_siswa
JOIN siswa_kelas sk ON s.id_siswa = sk.id_siswa AND sk.status='aktif'
JOIN kelas k ON sk.id_kelas = k.id_kelas
JOIN guru g ON a.id_guru = g.id_guru

WHERE 
    a.id_guru = ?
    AND k.id_kelas = ?
    AND s.nama_lengkap LIKE ?

ORDER BY a.waktu DESC
LIMIT ?, ?
";

                $stmt = $koneksi->prepare($query);
                $stmt->bind_param(
                    "iisii",
                    $id_guru,
                    $id_kelas,
                    $search_param,
                    $offset,
                    $limit
                );
                $stmt->execute();
                $result = $stmt->get_result();

                /* ================= GROUPING ABSENSI ================= */
                $absensi_grouped = [];

                while ($row = $result->fetch_assoc()) {
                    $key = $row['waktu'] . '|' . $row['waktu_berakhir_mengajar'];

                    if (!isset($absensi_grouped[$key])) {
                        $absensi_grouped[$key] = [
                            'info' => $row,
                            'siswa' => []
                        ];
                    }

                    $absensi_grouped[$key]['siswa'][] = [
                        'nis' => $row['nis'],
                        'nama' => $row['nama_lengkap'],
                        'keterangan' => $row['keterangan']
                    ];
                }

                /* ================= KONVERSI HARI & BULAN ================= */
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

                        // Hitung jumlah siswa berdasarkan keterangan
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
                                        <small>Wali Kelas/Guru: <?= htmlspecialchars($info['nama_guru']) ?></small>
                                    </div>
                                    <span class="badge bg-light text-dark">
                                        <?= htmlspecialchars($info['nama_kelas']) ?> - Kelas
                                    </span>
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
                                            onclick="filterDetail('<?= $detail_id ?>','Semua')">
                                            Semua</span>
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
                                            onclick="openEditModal('<?= $info['waktu'] ?>', '<?= $info['waktu_berakhir_mengajar'] ?>', '<?= $id_kelas ?>', '<?= $info['id_absensi'] ?>')">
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
                            const keterangan = row.getAttribute("data-keterangan");
                            if (status === "Semua" || keterangan === status) {
                                row.style.display = "";
                            } else {
                                row.style.display = "none";
                            }
                        });

                        // pastikan tabel terlihat ketika filter digunakan
                        table.style.display = "block";
                    }
                </script>

                <style>
                    .pointer {
                        cursor: pointer;
                    }
                </style>



                <!-- Pagination -->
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


                <div class="col-12">
                    <div class="card mb-4">
                        <!-- Konten Utama -->
                        <div class="card-body px-3 pt-3 pb-2">
                            <!-- Pagination -->
                            <div>
                                <nav>
                                    <ul class="pagination justify-content-center ">
                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                            <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                                <a class="page-link text-white"
                                                    href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                                            </li>
                                        <?php endfor; ?>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- footer -->
                <?php include_once 'fitur/footer.php'; ?>
            </div>
        </div>
    </main>

    <!-- awal pop Up -->

    <div class="modal-pop-up" style="z-index: 100">

        <!-- Modal -->
        <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah Absensi Siswa</h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="tambahForm" method="POST" action="proses/guru/tambah.php"
                            enctype="multipart/form-data">

                            <?php include '../../keamanan/koneksi.php'; ?>

                            <!-- ID Guru (Hidden) -->
                            <input type="hidden" name="id_guru" id="id_guru" value="<?= $id_guru; ?>">

                            <!-- Waktu -->
                            <div class="mb-3">
                                <label for="waktu" class="form-label">Waktu Mulai Mengajar</label>
                                <input type="datetime-local" name="waktu" id="waktu" class="form-control"
                                    value="<?= date('Y-m-d\TH:i'); ?>" required>
                            </div>

                            <!-- Waktu Berakhir Mengajar -->
                            <div class="mb-3">
                                <label for="waktu_berakhir_mengajar" class="form-label">Waktu Berakhir Mengajar</label>
                                <input type="datetime-local" name="waktu_berakhir_mengajar" id="waktu_berakhir_mengajar"
                                    class="form-control" value="<?= date('Y-m-d\TH:i'); ?>" required>
                            </div>

                            <!-- Tahun Ajaran -->
                            <div class="mb-3">
                                <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" id="tahun_ajaran" class="form-control"
                                    placeholder="Contoh: 2024/2025" required>
                            </div>

                            <!-- Tabel Absensi -->
                            <div class="table-responsive mb-3">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Siswa</th>
                                            <th class="text-center">Hadir</th>
                                            <th class="text-center">Izin</th>
                                            <th class="text-center">Sakit</th>
                                            <th class="text-center">Alpha</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        // ==========================================
                                        // AMBIL SISWA YANG TERDAFTAR DI siswa_kelas
                                        // ==========================================
                                        $stmt = $koneksi->prepare("
                SELECT 
                    s.id_siswa,
                    s.nama_lengkap
                FROM siswa s
                INNER JOIN siswa_kelas sk ON s.id_siswa = sk.id_siswa
                WHERE sk.id_kelas = ?
                AND sk.status = 'aktif'
                ORDER BY s.nama_lengkap ASC
            ");
                                        $stmt->bind_param("i", $id_kelas);
                                        $stmt->execute();
                                        $siswa_result = $stmt->get_result();

                                        // CEK JIKA TIDAK ADA SISWA
                                        if ($siswa_result->num_rows == 0):
                                        ?>
                                            <tr>
                                                <td colspan="5" class="text-center text-danger">
                                                    ⚠️ Tidak ada siswa terdaftar pada kelas ini
                                                </td>
                                            </tr>
                                            <?php
                                        else:
                                            while ($siswa = $siswa_result->fetch_assoc()):
                                                $id = $siswa['id_siswa'];
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?= htmlspecialchars($siswa['nama_lengkap']); ?>
                                                        <input type="hidden" name="id_siswa[]" value="<?= $id ?>">
                                                    </td>

                                                    <td class="text-center">
                                                        <input type="radio" name="keterangan[<?= $id ?>]" value="Hadir"
                                                            required>
                                                    </td>

                                                    <td class="text-center">
                                                        <input type="radio" name="keterangan[<?= $id ?>]" value="Izin">
                                                    </td>

                                                    <td class="text-center">
                                                        <input type="radio" name="keterangan[<?= $id ?>]" value="Sakit">
                                                    </td>

                                                    <td class="text-center">
                                                        <input type="radio" name="keterangan[<?= $id ?>]" value="Alpha">
                                                    </td>
                                                </tr>
                                        <?php
                                            endwhile;
                                        endif;
                                        ?>

                                    </tbody>
                                </table>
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

        <!-- Modal Edit -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editDataModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDataModalLabel">Edit <?= $page_title ?></h5>
                        <button type="button" class="btn-close text-dark" id="closeEditModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/absensi/edit.php">
                            <input type="hidden" id="edit_id" name="id_data">
                            <input type="hidden" id="edit_id_kelas" name="id_kelas">
                            <input type="hidden" name="id_guru" id="edit_id_guru" value="<?= $id_guru; ?>">

                            <!-- Waktu -->
                            <div class="mb-3">
                                <label for="edit_waktu" class="form-label">Waktu Mulai Mengajar</label>
                                <input type="datetime-local" name="waktu" id="edit_waktu" class="form-control" required>
                            </div>

                            <!-- Waktu Berakhir Mengajar -->
                            <div class="mb-3">
                                <label for="waktu_berakhir_mengajar" class="form-label">Waktu Berakhir Mengajar</label>
                                <input type="datetime-local" name="waktu_berakhir_mengajar"
                                    id="edit_waktu_berakhir_mengajar" class="form-control"
                                    value="<?= date('Y-m-d\TH:i'); ?>" required>
                            </div>

                            <!-- Tahun Ajaran -->
                            <div class="mb-3">
                                <label for="edit_tahun_ajaran" class="form-label">Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" id="edit_tahun_ajaran" class="form-control"
                                    placeholder="Contoh: 2024/2025" required>
                            </div>

                            <!-- Tabel Absensi -->
                            <div class="table-responsive mb-3">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Siswa</th>
                                            <th class="text-center">Hadir</th>
                                            <th class="text-center">Izin</th>
                                            <th class="text-center">Sakit</th>
                                            <th class="text-center">Alpha</th>
                                        </tr>
                                    </thead>
                                    <tbody id="edit_siswa_table">
                                        <!-- Akan diisi via JavaScript -->
                                    </tbody>
                                </table>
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
            function openEditModal(waktu, waktu_berakhir_mengajar, id_kelas, id_absensi) {
                const editModal = new bootstrap.Modal(document.getElementById('editModal'));
                document.getElementById('edit_id').value = id_absensi;
                document.getElementById('edit_id_kelas').value = id_kelas;

                // Set waktu awal dan waktu berakhir (sementara sebelum ambil dari database)
                document.getElementById('edit_waktu').value = waktu;
                document.getElementById('edit_waktu_berakhir_mengajar').value = waktu_berakhir_mengajar;

                const tbody = document.getElementById('edit_siswa_table');
                const waktuInput = document.getElementById('edit_waktu');
                const waktuAkhirInput = document.getElementById('edit_waktu_berakhir_mengajar');
                const tahunInput = document.getElementById('edit_tahun_ajaran');

                tbody.innerHTML = '<tr><td colspan="5" class="text-center">Memuat data...</td></tr>';

                fetch(`proses/absensi/get_data_waktu.php?waktu=${encodeURIComponent(waktu)}&id_kelas=${id_kelas}`)
                    .then(response => response.json())
                    .then(data => {
                        tbody.innerHTML = '';

                        if (data.length === 0) {
                            tbody.innerHTML =
                                '<tr><td colspan="5" class="text-center">Tidak ada data ditemukan</td></tr>';
                            return;
                        }

                        data.forEach(siswa => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                        <td>
                            ${siswa.nama_lengkap}
                            <input type="hidden" name="id_siswa[]" value="${siswa.id_siswa}">
                        </td>
                        <td class="text-center">
                            <input type="radio" name="keterangan[${siswa.id_siswa}]" value="Hadir" ${siswa.keterangan === 'Hadir' ? 'checked' : ''} required>
                        </td>
                        <td class="text-center">
                            <input type="radio" name="keterangan[${siswa.id_siswa}]" value="Izin" ${siswa.keterangan === 'Izin' ? 'checked' : ''}>
                        </td>
                        <td class="text-center">
                            <input type="radio" name="keterangan[${siswa.id_siswa}]" value="Sakit" ${siswa.keterangan === 'Sakit' ? 'checked' : ''}>
                        </td>
                        <td class="text-center">
                            <input type="radio" name="keterangan[${siswa.id_siswa}]" value="Alpha" ${siswa.keterangan === 'Alpha' ? 'checked' : ''}>
                        </td>
                    `;
                            tbody.appendChild(row);
                        });

                        // Format waktu dan waktu akhir
                        const waktuAwal = new Date(data[0].waktu);
                        waktuInput.value = waktuAwal.toISOString().slice(0, 16);

                        if (data[0].waktu_berakhir_mengajar) {
                            const waktuAkhir = new Date(data[0].waktu_berakhir_mengajar);
                            waktuAkhirInput.value = waktuAkhir.toISOString().slice(0, 16);
                        }

                        tahunInput.value = data[0].tahun_ajaran || '';

                        editModal.show();
                    })
                    .catch(error => {
                        console.error('Gagal memuat data:', error);
                        tbody.innerHTML =
                            '<tr><td colspan="5" class="text-center text-danger">Terjadi kesalahan saat memuat data.</td></tr>';
                    });
            }
        </script>

    </div>

    <!-- akhir pop up -->


    <?php include_once 'fitur/js.php'; ?>
</body>

</html>

</html>