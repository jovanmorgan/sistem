<div class="col-12" id="load_data">
    <?php
    include '../../../../keamanan/koneksi.php';

    $search = $_GET['search'] ?? '';
    $page = (int)($_GET['page'] ?? 1);
    $limit = 10;
    $offset = ($page - 1) * $limit;

    $query = "
                            SELECT * 
                            FROM kepala_sekolah 
                            WHERE nama_lengkap LIKE ? OR username LIKE ? OR password LIKE ? OR fp LIKE ? 
                            LIMIT ?, ?
                        ";
    $stmt = $koneksi->prepare($query);
    $search_param = '%' . $search . '%';
    $stmt->bind_param("ssssii", $search_param, $search_param, $search_param, $search_param, $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $total_query = "
                            SELECT COUNT(*) as total 
                            FROM kepala_sekolah 
                            WHERE nama_lengkap LIKE ? OR username LIKE ? OR password LIKE ? OR fp LIKE ? 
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
                                    NIP</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Nama Lengkap</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Username</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Password</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Foto Profil</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $nomor = $offset + 1;
                            while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <?php echo $nomor++; ?></td>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <?php echo htmlspecialchars($row['nip']); ?></td>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <?php echo htmlspecialchars($row['username']); ?></td>
                                    <td class="align-middle text-center text-xs font-weight-bold">
                                        <span class="password-mask" id="passmask-<?php echo $row['id_kepala_sekolah']; ?>">
                                            <?php echo str_repeat('•', strlen($row['password'])); ?>
                                        </span>
                                        <span class="real-password d-none"
                                            id="passtext-<?php echo $row['id_kepala_sekolah']; ?>">
                                            <?php echo htmlspecialchars($row['password']); ?>
                                        </span>
                                        <button class="btn btn-link text-xs p-0"
                                            onclick="togglePassword('<?php echo $row['id_kepala_sekolah']; ?>')">👁️</button>
                                    </td>
                                    <td class="align-middle text-center">
                                        <?php if (!empty($row['fp'])): ?>
                                            <a href="../../assets/img/fp/<?php echo $row['fp']; ?>" target="_blank">
                                                <img src="../../assets/img/fp/<?php echo htmlspecialchars($row['fp']); ?>"
                                                    alt="Foto Profil" width="50" height="50" class="rounded-circle">
                                            </a>
                                        <?php else: ?>
                                            <span class="text-secondary text-xs">Tidak ada foto</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <button class="btn btn-primary btn-sm mt-3" onclick="openEditModal(
                                                '<?php echo $row['id_kepala_sekolah']; ?>',
                                                '<?php echo $row['nip']; ?>',
                                                '<?php echo addslashes($row['nama_lengkap']); ?>',
                                                '<?php echo $row['username']; ?>',
                                                '<?php echo addslashes($row['password']); ?>',
                                                '<?php echo $row['fp']; ?>'
                                            )">
                                            Edit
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

<!-- Toggle Password Script -->
<script>
    function togglePassword(id) {
        const mask = document.getElementById('passmask-' + id);
        const real = document.getElementById('passtext-' + id);
        if (real.classList.contains('d-none')) {
            mask.classList.add('d-none');
            real.classList.remove('d-none');
        } else {
            mask.classList.remove('d-none');
            real.classList.add('d-none');
        }
    }
</script>