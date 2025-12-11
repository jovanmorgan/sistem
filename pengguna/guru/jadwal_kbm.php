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

                <div class="col-12" id="load_data">
                    <?php
                    include '../../keamanan/koneksi.php';

                    $search = isset($_GET['search']) ? $_GET['search'] : '';
                    $page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                    $limit  = 10;
                    $offset = ($page - 1) * $limit;

                    // Query ambil data jadwal_kbm + join relasi ke guru, kelas, mapel
                    $query = "
        SELECT 
            j.id_jadwal_kbm,
            g.nip AS nip_guru,
            g.nama_lengkap AS nama_guru,
            k.nama_kelas,
            m.nama_mapel,
            j.waktu,
            j.id_jadwal_kbm,
            j.id_guru,
            j.id_kelas,
            j.id_mapel
        FROM jadwal_kbm j
        LEFT JOIN guru g   ON j.id_guru   = g.id_guru
        LEFT JOIN kelas k  ON j.id_kelas  = k.id_kelas
        LEFT JOIN mapel m  ON j.id_mapel  = m.id_mapel
        WHERE g.nama_lengkap   LIKE ?
           OR k.nama_kelas      LIKE ?
           OR m.nama_mapel      LIKE ?
        ORDER BY j.waktu DESC
        LIMIT ?, ?
    ";
                    $stmt = $koneksi->prepare($query);
                    $search_param = '%' . $search . '%';
                    // tiga parameter search untuk guru, kelas, mapel
                    $stmt->bind_param("sssii", $search_param, $search_param, $search_param, $offset, $limit);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    // Hitung total halaman
                    $total_query = "
        SELECT COUNT(*) as total
        FROM jadwal_kbm j
        LEFT JOIN guru g   ON j.id_guru   = g.id_guru
        LEFT JOIN kelas k  ON j.id_kelas  = k.id_kelas
        LEFT JOIN mapel m  ON j.id_mapel  = m.id_mapel
        WHERE g.nama_lengkap LIKE ?
           OR k.nama_kelas    LIKE ?
           OR m.nama_mapel    LIKE ?
    ";
                    $stmt_total = $koneksi->prepare($total_query);
                    $stmt_total->bind_param("sss", $search_param, $search_param, $search_param);
                    $stmt_total->execute();
                    $total_result = $stmt_total->get_result();
                    $total_row = $total_result->fetch_assoc();
                    $total_pages = ceil($total_row['total'] / $limit);
                    ?>

                    <div class="card mb-4">
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <?php if ($result->num_rows > 0): ?>
                                    <table class="table align-items-center mb-0">
                                        <thead>
                                            <tr>
                                                <th class="text-center text-xl font-weight-bolder opacity-7">No</th>
                                                <th class="text-center text-xl font-weight-bolder opacity-7">ID Jadwal</th>
                                                <th class="text-center text-xl font-weight-bolder opacity-7">Guru</th>
                                                <th class="text-center text-xl font-weight-bolder opacity-7">Kelas</th>
                                                <th class="text-center text-xl font-weight-bolder opacity-7">Mapel</th>
                                                <th class="text-center text-xl font-weight-bolder opacity-7">Waktu</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $nomor = $offset + 1;
                                            while ($row = $result->fetch_assoc()) :
                                            ?>
                                                <tr>
                                                    <td class="text-center"><span class="text-xl"><?= $nomor++; ?></span></td>
                                                    <td class="text-center"><span
                                                            class="text-xl"><?= htmlspecialchars($row['id_jadwal_kbm']); ?></span>
                                                    </td>
                                                    <td class="text-center"><span
                                                            class="text-xl"><?= htmlspecialchars($row['nip_guru'] . ' - ' . $row['nama_guru']); ?></span>
                                                    </td>
                                                    <td class="text-center"><span
                                                            class="text-xl"><?= htmlspecialchars($row['nama_kelas']); ?></span>
                                                    </td>
                                                    <td class="text-center"><span
                                                            class="text-xl"><?= htmlspecialchars($row['nama_mapel']); ?></span>
                                                    </td>
                                                    <?php
                                                    $date = new DateTime($row['waktu']);
                                                    setlocale(LC_TIME, 'id_ID.utf8'); // Untuk format lokal (jika didukung)
                                                    $formatted_waktu = $date->format('l, j F Y \p\u\k\u\l H:i');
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

                                                    // Ganti hari dan bulan ke bahasa Indonesia
                                                    $formatted_waktu = strtr($formatted_waktu, $hari);
                                                    $formatted_waktu = strtr($formatted_waktu, $bulan);
                                                    ?>
                                                    <td class="text-center"><?= $formatted_waktu ?> WIB</td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                <?php else: ?>
                                    <p class="text-center mt-4">Data tidak ditemukan.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>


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
    </main>

    <!-- awal pop Up -->

    <div class="modal-pop-up" style="z-index: 100">


        <!-- Modal Tambah -->
        <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah Kelas</h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="tambahForm" method="POST" action="proses/kelas/tambah.php">
                            <?php include '../../keamanan/koneksi.php'; ?>

                            <!-- Guru -->
                            <div class="mb-3">
                                <label for="id_guru" class="form-label">Guru</label>
                                <select name="id_guru" id="id_guru" class="form-select" required>
                                    <option value="">Pilih Guru</option>
                                    <?php
                                    $guru_q = $koneksi->query("SELECT id_guru, nip, nama_lengkap FROM guru ORDER BY nama_lengkap ASC");
                                    while ($g = $guru_q->fetch_assoc()) {
                                        echo '<option value="' . $g['id_guru'] . '">' . htmlspecialchars($g['nip'] . ' - ' . $g['nama_lengkap']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Kelas -->
                            <div class="mb-3">
                                <label for="id_kelas" class="form-label">Kelas</label>
                                <select name="id_kelas" id="id_kelas" class="form-select" required>
                                    <option value="">Pilih Kelas</option>
                                    <?php
                                    $kelas_q = $koneksi->query("SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC");
                                    while ($k = $kelas_q->fetch_assoc()) {
                                        echo '<option value="' . $k['id_kelas'] . '">' . htmlspecialchars($k['nama_kelas']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Mata Pelajaran -->
                            <div class="mb-3">
                                <label for="id_mapel" class="form-label">Mata Pelajaran</label>
                                <select name="id_mapel" id="id_mapel" class="form-select" required>
                                    <option value="">Pilih Mapel</option>
                                    <?php
                                    $mapel_q = $koneksi->query("SELECT id_mapel, nama_mapel FROM mapel ORDER BY nama_mapel ASC");
                                    while ($m = $mapel_q->fetch_assoc()) {
                                        echo '<option value="' . $m['id_mapel'] . '">' . htmlspecialchars($m['nama_mapel']) . '</option>';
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

                            <!-- Keterangan -->
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea name="keterangan" id="keterangan" class="form-control"
                                    placeholder="Masukkan keterangan..." rows="2" required></textarea>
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

        <!-- Modal Edit Jadwal KBM -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Jadwal KBM</h5>
                        <button type="button" class="btn-close text-dark" id="closeEditModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/jadwal_kbm/edit.php">
                            <input type="hidden" id="edit_id" name="id_data">

                            <!-- Guru -->
                            <div class="mb-3">
                                <label for="edit_id_guru" class="form-label">Guru</label>
                                <select name="id_guru" id="edit_id_guru" class="form-select" required>
                                    <option value="">Pilih Guru</option>
                                    <?php
                                    $guru_q = $koneksi->query("SELECT id_guru, nip, nama_lengkap FROM guru");
                                    while ($g = $guru_q->fetch_assoc()) {
                                        echo "<option value=\"{$g['id_guru']}\">{$g['nip']} – {$g['nama_lengkap']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Kelas -->
                            <div class="mb-3">
                                <label for="edit_id_kelas" class="form-label">Kelas</label>
                                <select name="id_kelas" id="edit_id_kelas" class="form-select" required>
                                    <option value="">Pilih Kelas</option>
                                    <?php
                                    $kelas_q = $koneksi->query("SELECT id_kelas, nama_kelas FROM kelas");
                                    while ($k = $kelas_q->fetch_assoc()) {
                                        echo "<option value=\"{$k['id_kelas']}\">{$k['nama_kelas']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Mapel -->
                            <div class="mb-3">
                                <label for="edit_id_mapel" class="form-label">Mata Pelajaran</label>
                                <select name="id_mapel" id="edit_id_mapel" class="form-select" required>
                                    <option value="">Pilih Mapel</option>
                                    <?php
                                    $mapel_q = $koneksi->query("SELECT id_mapel, nama_mapel FROM mapel");
                                    while ($m = $mapel_q->fetch_assoc()) {
                                        echo "<option value=\"{$m['id_mapel']}\">{$m['nama_mapel']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Waktu -->
                            <div class="mb-3">
                                <label for="edit_waktu" class="form-label">Waktu</label>
                                <input type="datetime-local" name="waktu" id="edit_waktu" class="form-control" required>
                            </div>

                            <!-- Keterangan -->
                            <div class="mb-3">
                                <label for="edit_keterangan" class="form-label">Keterangan</label>
                                <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="2"
                                    required></textarea>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function openEditModal(id, id_guru, id_kelas, id_mapel, waktu, keterangan) {
                // Inisialisasi modal
                const modalEl = document.getElementById('editModal');
                const modal = new bootstrap.Modal(modalEl);

                // Isi hidden ID
                document.getElementById('edit_id').value = id;

                // Isi select/input
                document.getElementById('edit_id_guru').value = id_guru;
                document.getElementById('edit_id_kelas').value = id_kelas;
                document.getElementById('edit_id_mapel').value = id_mapel;

                // Konversi waktu ke format datetime-local (YYYY-MM-DDTHH:MM)
                document.getElementById('edit_waktu').value = waktu.replace(' ', 'T').slice(0, 16);

                document.getElementById('edit_keterangan').value = keterangan;

                // Tampilkan modal
                modal.show();
            }
        </script>


    </div>

    <!-- akhir pop up -->


    <?php include_once 'fitur/js.php'; ?>
</body>

</html>

</html>