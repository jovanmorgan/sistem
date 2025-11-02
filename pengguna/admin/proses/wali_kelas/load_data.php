<div class="col-12" id="load_data">
    <?php
    include '../../../../keamanan/koneksi.php';

    $search = $_GET['search'] ?? '';
    $page = (int)($_GET['page'] ?? 1);
    $limit = 10;
    $offset = ($page - 1) * $limit;

    $query = "
        SELECT w.id_wali_kelas, w.nama_lengkap, w.nip, w.username, w.password, w.id_kelas, w.fp, k.nama_kelas, w.id_guru
        FROM wali_kelas w
        JOIN kelas k ON w.id_kelas = k.id_kelas
        WHERE w.nama_lengkap LIKE ? OR w.nip LIKE ? OR w.username LIKE ? OR k.nama_kelas LIKE ?
        LIMIT ?, ?
    ";
    $stmt = $koneksi->prepare($query);
    $search_param = "%$search%";
    $stmt->bind_param("ssssii", $search_param, $search_param, $search_param, $search_param, $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    // Hitung total halaman
    $total_query = "
        SELECT COUNT(*) as total 
        FROM wali_kelas w
        JOIN kelas k ON w.id_kelas = k.id_kelas
        WHERE w.nama_lengkap LIKE ? OR w.nip LIKE ? OR w.username LIKE ? OR k.nama_kelas LIKE ?
    ";
    $stmt_total = $koneksi->prepare($total_query);
    $stmt_total->bind_param("ssss", $search_param, $search_param, $search_param, $search_param);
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
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Nomor</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Nama Lengkap</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    NIP</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Username</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Password</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Kelas</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Foto Profil</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = $offset + 1;
                            while ($row = $result->fetch_assoc()) :
                            ?>
                                <tr>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <?php echo $nomor++; ?></td>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <?php echo htmlspecialchars($row['nip']); ?></td>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <?php echo htmlspecialchars($row['username']); ?></td>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <span class="password-mask" id="password-<?php echo $row['id_wali_kelas']; ?>">
                                            <?php echo str_repeat('•', strlen($row['password'])); ?>
                                        </span>
                                        <span class="real-password d-none" id="real-<?php echo $row['id_wali_kelas']; ?>">
                                            <?php echo htmlspecialchars($row['password']); ?>
                                        </span>
                                        <button class="btn btn-link text-xs p-0"
                                            onclick="togglePassword('<?php echo $row['id_wali_kelas']; ?>')">👁️</button>
                                    </td>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <?php echo htmlspecialchars($row['nama_kelas']); ?></td>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <?php if (!empty($row['fp'])): ?>
                                            <a href="../../assets/img/fp/<?php echo $row['fp']; ?>" target="_blank">
                                                <img src="../../assets/img/fp/<?php echo htmlspecialchars($row['fp']); ?>"
                                                    alt="Foto Profil" width="50" height="50" class="rounded-circle">
                                            </a>
                                        <?php else: ?>
                                            <span class="text-secondary text-xs">Tidak ada foto</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <button class="btn btn-sm btn-warning" onclick="openEditModal(
                                                                '<?= $row['id_wali_kelas'] ?>',
                                                                '<?= htmlspecialchars($row['username'], ENT_QUOTES) ?>',
                                                                '<?= htmlspecialchars($row['password'], ENT_QUOTES) ?>',
                                                                '<?= $row['id_kelas'] ?>',
                                                                '<?= $row['nama_kelas'] ?>',
                                                                '<?= $row['id_guru'] ?>',
                                                                '<?= $row['fp'] ?>'
                                                            )">
                                            Edit
                                        </button>

                                        <button class="btn btn-danger btn-sm"
                                            onclick="hapus('<?php echo $row['id_wali_kelas']; ?>')">Hapus</button>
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