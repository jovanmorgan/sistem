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
                        </div>
                    </div>
                </div>

                <div class="col-12" id="load_data">
                    <?php
                    include '../../keamanan/koneksi.php';

                    // TAMBAHKAN INI → Memastikan data kelas wali digunakan
                    // $id_kelas sudah diambil dari session di awal file

                    $search = isset($_GET['search']) ? $_GET['search'] : '';
                    $page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                    $limit  = 10;
                    $offset = ($page - 1) * $limit;

                    // ======================================================================
                    //  QUERY JADWAL HANYA UNTUK KELAS WALIKELAS:  WHERE j.id_kelas = ?
                    // ======================================================================
                    $query = "
        SELECT 
            j.id_jadwal_kbm,
            g.nip AS nip_guru,
            g.nama_lengkap AS nama_guru,
            k.id_kelas,
            k.nama_kelas,
            m.nama_mapel,
            j.waktu,
            j.id_guru,
            j.id_kelas,
            j.id_mapel
        FROM jadwal_kbm j
        LEFT JOIN guru g   ON j.id_guru = g.id_guru
        LEFT JOIN kelas k  ON j.id_kelas = k.id_kelas
        LEFT JOIN mapel m  ON j.id_mapel = m.id_mapel
        WHERE j.id_kelas = ? 
        AND (
            g.nama_lengkap LIKE ?
            OR k.nama_kelas LIKE ?
            OR m.nama_mapel LIKE ?
        )
        ORDER BY j.waktu DESC
        LIMIT ?, ?
    ";

                    $stmt = $koneksi->prepare($query);
                    $search_param = '%' . $search . '%';
                    $stmt->bind_param("isssii", $id_kelas, $search_param, $search_param, $search_param, $offset, $limit);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    // ============================
                    // HITUNG TOTAL DATA
                    // ============================
                    $total_query = "
        SELECT COUNT(*) AS total
        FROM jadwal_kbm j
        LEFT JOIN guru g   ON j.id_guru = g.id_guru
        LEFT JOIN kelas k  ON j.id_kelas = k.id_kelas
        LEFT JOIN mapel m  ON j.id_mapel = m.id_mapel
        WHERE j.id_kelas = ?
        AND (
            g.nama_lengkap LIKE ?
            OR k.nama_kelas LIKE ?
            OR m.nama_mapel LIKE ?
        )
    ";

                    $stmt_total = $koneksi->prepare($total_query);
                    $stmt_total->bind_param("isss", $id_kelas, $search_param, $search_param, $search_param);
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
                                            <th class="text-center">No</th>
                                            <th class="text-center">ID Jadwal</th>
                                            <th class="text-center">Guru</th>
                                            <th class="text-center">Kelas</th>
                                            <th class="text-center">Mapel</th>
                                            <th class="text-center">Waktu</th>
                                            <th class="text-center">Rekap</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $nomor = $offset + 1;
                                            while ($row = $result->fetch_assoc()):
                                                $id_jadwal = $row['id_jadwal_kbm'];
                                                $nama_kelas = $row['nama_kelas'];

                                                // Hitung siswa kelas ini
                                                $q_siswa_count = $koneksi->prepare("
                                SELECT COUNT(*) AS jumlah
                                FROM siswa_kelas sk
                                INNER JOIN siswa s ON s.id_siswa = sk.id_siswa
                                WHERE sk.id_kelas = ? AND sk.status = 'aktif'
                            ");
                                                $q_siswa_count->bind_param("i", $id_kelas);
                                                $q_siswa_count->execute();
                                                $jumlah_siswa = $q_siswa_count->get_result()->fetch_assoc()['jumlah'];

                                                // List siswa
                                                $q_siswa_list = $koneksi->prepare("
                                SELECT sk.tahun_ajaran, s.nama_lengkap
                                FROM siswa_kelas sk
                                INNER JOIN siswa s ON s.id_siswa = sk.id_siswa
                                WHERE sk.id_kelas = ? AND sk.status = 'aktif'
                                ORDER BY s.nama_lengkap ASC
                            ");
                                                $q_siswa_list->bind_param("i", $id_kelas);
                                                $q_siswa_list->execute();
                                                $res_siswa_list = $q_siswa_list->get_result();
                                                $list_siswa = [];
                                                while ($s = $res_siswa_list->fetch_assoc()) {
                                                    $list_siswa[] = $s['nama_lengkap'] . " | Tahun Ajaran: (" . $s['tahun_ajaran'] . ")";
                                                }

                                                // List mapel terjadwal
                                                $q_mapel = $koneksi->prepare("
                                SELECT DISTINCT m.nama_mapel
                                FROM jadwal_kbm j
                                INNER JOIN mapel m ON j.id_mapel = m.id_mapel
                                WHERE j.id_kelas = ?
                                ORDER BY m.nama_mapel ASC
                            ");
                                                $q_mapel->bind_param("i", $id_kelas);
                                                $q_mapel->execute();
                                                $res_mapel = $q_mapel->get_result();
                                                $list_mapel = [];
                                                while ($mp = $res_mapel->fetch_assoc()) {
                                                    $list_mapel[] = $mp['nama_mapel'];
                                                }

                                                // Format waktu
                                                $date = new DateTime($row['waktu']);
                                                $formatted = $date->format('d-m-Y H:i');

                                                $rekap_id = "rekap_" . $id_jadwal;
                                            ?>
                                        <tr>
                                            <td class="text-center"><?= $nomor++; ?></td>
                                            <td class="text-center"><?= $id_jadwal ?></td>
                                            <td class="text-center"><?= $row['nip_guru'] . " - " . $row['nama_guru'] ?>
                                            </td>
                                            <td class="text-center"><?= $nama_kelas ?></td>
                                            <td class="text-center"><?= $row['nama_mapel'] ?></td>
                                            <td class="text-center"><?= $formatted ?> WIB</td>

                                            <td class="text-center">
                                                <div>
                                                    <span class="badge bg-info text-dark">Siswa:
                                                        <?= $jumlah_siswa ?></span>
                                                    <span class="badge bg-primary">Mapel:
                                                        <?= count($list_mapel) ?></span>
                                                </div>
                                                <div>
                                                    <button class="btn btn-sm btn-outline-secondary mt-1"
                                                        onclick="toggleRekap('<?= $rekap_id ?>')">
                                                        Lihat Rekap
                                                    </button>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <button class="btn btn-sm btn-warning" onclick="openEditModal(
                                        '<?= $id_jadwal ?>',
                                        '<?= $row['id_guru'] ?>',
                                        '<?= $row['id_kelas'] ?>',
                                        '<?= $row['id_mapel'] ?>',
                                        '<?= $row['waktu'] ?>'
                                    )">
                                                    Edit
                                                </button>

                                                <button onclick="hapus('<?= $id_jadwal ?>')"
                                                    class="btn btn-sm btn-danger">Hapus</button>
                                            </td>
                                        </tr>

                                        <!-- REKAP COLLAPSE -->
                                        <tr id="<?= $rekap_id ?>" class="rekap-row"
                                            style="display:none; background:#f8f9fb;">
                                            <td colspan="8" class="p-3">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6>Daftar Siswa</h6>
                                                        <?php if ($jumlah_siswa > 0): ?>
                                                        <ol>
                                                            <?php foreach ($list_siswa as $ls): ?>
                                                            <li><?= htmlspecialchars($ls) ?></li>
                                                            <?php endforeach; ?>
                                                        </ol>
                                                        <?php else: ?>
                                                        <p class="text-muted">Belum ada siswa.</p>
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <h6>Daftar Mata Pelajaran</h6>
                                                        <?php if (count($list_mapel) > 0): ?>
                                                        <ul>
                                                            <?php foreach ($list_mapel as $mp): ?>
                                                            <li><?= htmlspecialchars($mp) ?></li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                        <?php else: ?>
                                                        <p class="text-muted">Belum ada mapel.</p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                                <?php else: ?>
                                <p class="text-center mt-4">Tidak ada jadwal untuk kelas Anda.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- PAGINATION -->
                    <?php if ($total_pages > 1): ?>
                    <nav>
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link"
                                    href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                            </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>

                    <!-- SCRIPT REKAP -->
                    <script>
                    function toggleRekap(id) {
                        const row = document.getElementById(id);
                        row.style.display = (row.style.display === 'none' || row.style.display === '') ?
                            'table-row' :
                            'none';
                    }
                    </script>

                    <style>
                    .rekap-row td {
                        border-top: 1px dashed #dee2e6;
                    }
                    </style>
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