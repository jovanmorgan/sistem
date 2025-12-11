<div class="col-12" id="load_data">
    <?php
    include '../../../../keamanan/koneksi.php';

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
                                                                                                k.id_kelas,
                                                                                                k.nama_kelas,
                                                                                                m.nama_mapel,
                                                                                                j.waktu,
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
                                <th class="text-center text-xl font-weight-bolder opacity-7">Rekap</th>
                                <th class="text-center text-xl font-weight-bolder opacity-7">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = $offset + 1;
                            while ($row = $result->fetch_assoc()) :
                                // ambil data dasar
                                $id_jadwal = $row['id_jadwal_kbm'];
                                $id_kelas = $row['id_kelas'];
                                $nama_kelas = $row['nama_kelas'];

                                // 1) Hitung dan ambil daftar siswa dari tabel siswa_kelas (status aktif)
                                $q_siswa_count = $koneksi->prepare("
                                                        SELECT COUNT(*) AS jumlah
                                                        FROM siswa_kelas sk
                                                        INNER JOIN siswa s ON s.id_siswa = sk.id_siswa
                                                        WHERE sk.id_kelas = ? AND sk.status = 'aktif'
                                                    ");
                                $q_siswa_count->bind_param("i", $id_kelas);
                                $q_siswa_count->execute();
                                $res_siswa_count = $q_siswa_count->get_result()->fetch_assoc();
                                $jumlah_siswa = (int)$res_siswa_count['jumlah'];

                                // Ambil daftar siswa berdasarkan tabel siswa_kelas
                                $q_siswa_list = $koneksi->prepare("
                                                            SELECT sk.tahun_ajaran, s.nama_lengkap
                                                            FROM siswa_kelas sk
                                                            INNER JOIN siswa s ON s.id_siswa = sk.id_siswa
                                                            WHERE sk.id_kelas = ? 
                                                            AND sk.status = 'aktif'
                                                            ORDER BY s.nama_lengkap ASC
                                                        ");
                                $q_siswa_list->bind_param("i", $id_kelas);
                                $q_siswa_list->execute();
                                $res_siswa_list = $q_siswa_list->get_result();

                                $list_siswa = [];
                                while ($s = $res_siswa_list->fetch_assoc()) {
                                    $list_siswa[] = $s['nama_lengkap'] . ' | Tahun Ajaran : (' . $s['tahun_ajaran'] . ')';
                                }

                                // 2) Ambil daftar mata pelajaran yang terjadwal di kelas ini (distinct)
                                $q_mapel = $koneksi->prepare("
                                SELECT DISTINCT m.id_mapel, m.nama_mapel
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
                                $jumlah_mapel = count($list_mapel);

                                // Format waktu ke bahasa Indonesia (sama seperti sebelumnya)
                                $date = new DateTime($row['waktu']);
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
                                $formatted_waktu = strtr($formatted_waktu, $hari);
                                $formatted_waktu = strtr($formatted_waktu, $bulan);

                                // id unik untuk collapse rekap
                                $rekap_id = 'rekap_' . $id_jadwal . '_' . $id_kelas;
                            ?>
                                <tr>
                                    <td class="text-center"><span class="text-xl"><?= $nomor++; ?></span></td>
                                    <td class="text-center"><span class="text-xl"><?= htmlspecialchars($id_jadwal); ?></span>
                                    </td>
                                    <td class="text-center"><span
                                            class="text-xl"><?= htmlspecialchars($row['nip_guru'] . ' - ' . $row['nama_guru']); ?></span>
                                    </td>
                                    <td class="text-center"><span class="text-xl"><?= htmlspecialchars($nama_kelas); ?></span>
                                    </td>
                                    <td class="text-center"><span
                                            class="text-xl"><?= htmlspecialchars($row['nama_mapel']); ?></span>
                                    </td>
                                    <td class="text-center"><span class="text-xl"><?= $formatted_waktu; ?>
                                            WIB</span></td>

                                    <!-- kolom rekap: jumlah siswa & mapel + tombol expand untuk daftar detail -->
                                    <td class="text-center">
                                        <div>
                                            <span class="badge bg-info text-dark">Siswa:
                                                <?= $jumlah_siswa; ?></span>
                                            <span class="badge bg-primary">Mapel: <?= $jumlah_mapel; ?></span>
                                        </div>
                                        <div class="mt-2">
                                            <button class="btn btn-sm btn-outline-secondary" type="button"
                                                onclick="toggleRekap('<?= $rekap_id ?>')">
                                                Lihat Rekap
                                            </button>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning" onclick="openEditModal(
                                        '<?= $id_jadwal; ?>',
                                        '<?= $row['id_guru']; ?>',
                                        '<?= $row['id_kelas']; ?>',
                                        '<?= $row['id_mapel']; ?>',
                                        '<?= $row['waktu']; ?>'
                                    )">
                                            Edit
                                        </button>

                                        <button class="btn btn-sm btn-danger"
                                            onclick="hapus('<?= $id_jadwal; ?>')">Hapus</button>
                                    </td>
                                </tr>

                                <!-- baris rekap collapsible (tersembunyi default) -->
                                <tr id="<?= $rekap_id ?>" class="rekap-row" style="display:none; background:#f8f9fb;">
                                    <td colspan="8" class="p-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6>Daftar Siswa (<?= htmlspecialchars($nama_kelas); ?>)</h6>
                                                <?php if ($jumlah_siswa > 0): ?>
                                                    <ol class="mb-0 ps-3">
                                                        <?php foreach ($list_siswa as $nama_lengkap): ?>
                                                            <li><?= htmlspecialchars($nama_lengkap); ?></li>
                                                        <?php endforeach; ?>
                                                    </ol>
                                                <?php else: ?>
                                                    <p class="text-muted mb-0">Belum ada siswa di kelas ini.</p>
                                                <?php endif; ?>
                                            </div>

                                            <div class="col-md-6">
                                                <h6>Daftar Mata Pelajaran (terjadwal)</h6>
                                                <?php if ($jumlah_mapel > 0): ?>
                                                    <ul class="mb-0 ps-3">
                                                        <?php foreach ($list_mapel as $mp): ?>
                                                            <li><?= htmlspecialchars($mp); ?></li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php else: ?>
                                                    <p class="text-muted mb-0">Belum ada mata pelajaran yang
                                                        terjadwal untuk kelas ini.</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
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

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>

    <!-- Script untuk toggle rekap -->
    <script>
        function toggleRekap(id) {
            const row = document.getElementById(id);
            if (!row) return;
            row.style.display = (row.style.display === 'none' || row.style.display === '') ? 'table-row' :
                'none';
        }
    </script>

    <style>
        .rekap-row td {
            border-top: 1px dashed #dee2e6;
        }
    </style>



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