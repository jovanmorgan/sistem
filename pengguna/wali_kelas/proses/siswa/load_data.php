<div class="col-12" id="load_data">
    <?php
    include '../../../../keamanan/koneksi.php';

    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit  = 10;
    $offset = ($page - 1) * $limit;

    // Pastikan $id_kelas sudah didefinisikan sebelum digunakan
    $id_kelas = isset($id_kelas) ? $id_kelas : 0;

    // ---------------------------------------------------------
    // 1️⃣ QUERY DATA SISWA BERDASARKAN siswa_kelas (BUKAN siswa.id_kelas)
    // ---------------------------------------------------------
    $query = "
    SELECT 
        s.id_siswa,
        s.nis,
        s.username,
        s.password,
        s.nama_lengkap,
        s.tempat_lahir,
        s.tanggal_lahir,
        s.agama,
        s.jenis_kelamin,
        s.alamat_siswa,
        s.fp,
        k.id_kelas,
        k.nama_kelas
    FROM siswa s
    JOIN siswa_kelas sk ON sk.id_siswa = s.id_siswa
    JOIN kelas k ON k.id_kelas = sk.id_kelas
    WHERE sk.status = 'aktif'
      AND sk.id_kelas = ?
      AND (
            s.nis LIKE ?
         OR s.username LIKE ?
         OR s.nama_lengkap LIKE ?
         OR k.nama_kelas LIKE ?
      )
    ORDER BY s.nama_lengkap ASC
    LIMIT ?, ?
";

    $stmt = $koneksi->prepare($query);
    $search_param = '%' . $search . '%';
    $stmt->bind_param("issssii", $id_kelas, $search_param, $search_param, $search_param, $search_param, $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    // ---------------------------------------------------------
    // 2️⃣ QUERY TOTAL DATA UNTUK PAGINATION
    // ---------------------------------------------------------
    $total_query = "
    SELECT COUNT(*) AS total
    FROM siswa s
    JOIN siswa_kelas sk ON sk.id_siswa = s.id_siswa
    JOIN kelas k ON k.id_kelas = sk.id_kelas
    WHERE sk.status = 'aktif'
      AND sk.id_kelas = ?
      AND (
            s.nis LIKE ?
         OR s.username LIKE ?
         OR s.nama_lengkap LIKE ?
         OR k.nama_kelas LIKE ?
      )
";

    $stmt_total = $koneksi->prepare($total_query);
    $stmt_total->bind_param("issss", $id_kelas, $search_param, $search_param, $search_param, $search_param);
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
                                <th class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Nomor</th>
                                <th class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    NIS</th>
                                <th class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Nama Lengkap</th>
                                <th class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Kelas</th>
                                <th class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Tempat Lahir</th>
                                <th class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Tanggal Lahir</th>
                                <th class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Agama</th>
                                <th class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Jenis Kelamin</th>
                                <th class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Alamat</th>
                                <th class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $nomor = $offset + 1;
                            while ($row = $result->fetch_assoc()):
                            ?>
                                <tr>
                                    <td class="align-middle text-center"><span
                                            class="text-secondary text-xl font-weight-bold"><?= $nomor++; ?></span>
                                    </td>

                                    <td class="align-middle text-center"><span
                                            class="text-secondary text-xl font-weight-bold"><?= htmlspecialchars($row['nis']); ?></span>
                                    </td>

                                    <td class="align-middle text-center"><span
                                            class="text-secondary text-xl font-weight-bold"><?= htmlspecialchars($row['nama_lengkap']); ?></span>
                                    </td>

                                    <td class="align-middle text-center"><span
                                            class="text-secondary text-xl font-weight-bold"><?= htmlspecialchars($row['nama_kelas']); ?></span>
                                    </td>

                                    <td class="align-middle text-center"><span
                                            class="text-secondary text-xl font-weight-bold"><?= htmlspecialchars($row['tempat_lahir']); ?></span>
                                    </td>

                                    <td class="align-middle text-center"><span
                                            class="text-secondary text-xl font-weight-bold"><?= htmlspecialchars($row['tanggal_lahir']); ?></span>
                                    </td>

                                    <td class="align-middle text-center"><span
                                            class="text-secondary text-xl font-weight-bold"><?= htmlspecialchars($row['agama']); ?></span>
                                    </td>

                                    <td class="align-middle text-center"><span
                                            class="text-secondary text-xl font-weight-bold"><?= htmlspecialchars($row['jenis_kelamin']); ?></span>
                                    </td>

                                    <td class="align-middle text-center"><span
                                            class="text-secondary text-xl font-weight-bold"><?= htmlspecialchars($row['alamat_siswa']); ?></span>
                                    </td>

                                    <td class="align-middle text-center">
                                        <button class="btn btn-primary btn-sm mt-3" onclick="openEditModal(
                                    '<?= $row['id_siswa']; ?>',
                                    '<?= $row['nis']; ?>',
                                    '<?= $row['id_kelas']; ?>',
                                    '<?= $row['tempat_lahir']; ?>',
                                    '<?= $row['tanggal_lahir']; ?>',
                                    '<?= $row['agama']; ?>',
                                    '<?= $row['jenis_kelamin']; ?>',
                                    '<?= $row['alamat_siswa']; ?>',
                                    '<?= $row['nama_lengkap']; ?>',
                                    '<?= $row['fp']; ?>'
                                )">
                                            Edit
                                        </button>

                                        <button class="btn btn-danger btn-sm mt-3" onclick="hapus('<?= $row['id_siswa']; ?>')">
                                            Hapus
                                        </button>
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