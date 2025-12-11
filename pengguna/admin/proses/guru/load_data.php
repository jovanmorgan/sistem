<div class="col-12" id="load_data">
    <?php
    include '../../../../keamanan/koneksi.php';

    $search = $_GET['search'] ?? '';
    $page = (int)($_GET['page'] ?? 1);
    $limit = 10;
    $offset = ($page - 1) * $limit;

    // Query utama
    $query = "
    SELECT g.id_guru, g.nama_lengkap, g.nip, g.username, g.password, g.fp
    FROM guru g
    WHERE g.nama_lengkap LIKE ? OR g.nip LIKE ? OR g.username LIKE ?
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
    FROM guru g
    WHERE g.nama_lengkap LIKE ? OR g.nip LIKE ? OR g.username LIKE ?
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
                                <th class="text-center">Nomor</th>
                                <th class="text-center">Nama Lengkap</th>
                                <th class="text-center">NIP</th>
                                <th class="text-center">Username</th>
                                <th class="text-center">Password</th>
                                <th class="text-center">Mata Pelajaran</th>
                                <th class="text-center">Kelas yang Diajar</th>
                                <th class="text-center">Foto Profil</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = $offset + 1;
                            while ($row = $result->fetch_assoc()):

                                // ===============================
                                // 🔥 Ambil daftar Mapel (guru_mapel)
                                // ===============================
                                $stmt_mapel = $koneksi->prepare("
                                SELECT m.nama_mapel 
                                FROM mapel m 
                                INNER JOIN guru_mapel gm ON m.id_mapel = gm.id_mapel 
                                WHERE gm.id_guru = ?
                            ");
                                $stmt_mapel->bind_param("i", $row['id_guru']);
                                $stmt_mapel->execute();
                                $result_mapel = $stmt_mapel->get_result();

                                $nama_mapel_list = [];
                                while ($mapel = $result_mapel->fetch_assoc()) {
                                    $nama_mapel_list[] = $mapel['nama_mapel'];
                                }
                                $mapel_display = implode(", ", $nama_mapel_list);

                                // Ambil ID mapel untuk modal edit
                                $mapel_id = [];
                                $q = mysqli_query($koneksi, "SELECT id_mapel FROM guru_mapel WHERE id_guru = '{$row['id_guru']}'");
                                while ($r = mysqli_fetch_assoc($q)) {
                                    $mapel_id[] = $r['id_mapel'];
                                }


                                // ===============================
                                // 🔥 Ambil daftar Kelas (guru_kelas)
                                // ===============================
                                $kelas_id = [];
                                $kelas_nama_list = [];

                                $stmt_kelas = $koneksi->prepare("
                                SELECT k.id_kelas, k.nama_kelas
                                FROM guru_kelas gk
                                INNER JOIN kelas k ON gk.id_kelas = k.id_kelas
                                WHERE gk.id_guru = ?
                            ");
                                $stmt_kelas->bind_param("i", $row['id_guru']);
                                $stmt_kelas->execute();
                                $result_kelas = $stmt_kelas->get_result();

                                while ($k = $result_kelas->fetch_assoc()) {
                                    $kelas_id[] = $k['id_kelas'];
                                    $kelas_nama_list[] = $k['nama_kelas'];
                                }

                                $kelas_display = implode(", ", $kelas_nama_list);
                            ?>

                                <tr>
                                    <td class="text-center"><?= $nomor++; ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['nip']); ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['username']); ?></td>

                                    <td class="text-center">
                                        <span class="password-mask" id="passmask-<?= $row['id_guru']; ?>">
                                            <?= str_repeat('•', strlen($row['password'])); ?>
                                        </span>
                                        <span class="real-password d-none" id="passtext-<?= $row['id_guru']; ?>">
                                            <?= htmlspecialchars($row['password']); ?>
                                        </span>
                                        <button class="btn btn-link text-xl p-0" onclick="togglePassword('<?= $row['id_guru']; ?>')">👁️</button>
                                    </td>

                                    <td class="text-center"><?= htmlspecialchars($mapel_display); ?></td>

                                    <!-- 🔥 Kolom Kelas diambil dari guru_kelas -->
                                    <td class="text-center"><?= htmlspecialchars($kelas_display); ?></td>

                                    <td class="text-center">
                                        <?php if (!empty($row['fp'])): ?>
                                            <a href="../../assets/img/fp/<?= $row['fp']; ?>" target="_blank">
                                                <img src="../../assets/img/fp/<?= htmlspecialchars($row['fp']); ?>" alt="Foto Profil" width="50" height="50" class="rounded-circle">
                                            </a>
                                        <?php else: ?>
                                            <span class="text-secondary text-xl">Tidak ada foto</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning" onclick='openEditModal(
                                    <?= json_encode($row["id_guru"]) ?>,
                                    <?= json_encode($row["nama_lengkap"]) ?>,
                                    <?= json_encode($row["nip"]) ?>,
                                    <?= json_encode($row["username"]) ?>,
                                    <?= json_encode($row["password"]) ?>,
                                    <?= json_encode($mapel_id) ?>,
                                    <?= json_encode($kelas_id) ?>,
                                    <?= json_encode($row["fp"]) ?>
                                )'>Edit</button>

                                        <button class="btn btn-danger btn-sm" onclick="hapus('<?= $row['id_guru']; ?>')">Hapus</button>
                                    </td>
                                </tr>

                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center mt-4">Data tidak ditemukan 🗂️.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>