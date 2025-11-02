<div class="col-12" id="load_data">
    <?php
    include '../../../../keamanan/koneksi.php';

    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit  = 8;
    $offset = ($page - 1) * $limit;

    $query = "
        SELECT id_pengumuman, judul, deskripsi, waktu, foto
        FROM pengumuman
        WHERE judul LIKE ? OR deskripsi LIKE ?
        ORDER BY waktu DESC
        LIMIT ?, ?
    ";
    $stmt = $koneksi->prepare($query);
    $param = '%' . $search . '%';
    $stmt->bind_param("ssii", $param, $param, $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $total_q = "
        SELECT COUNT(*) as total
        FROM pengumuman
        WHERE judul LIKE ? OR deskripsi LIKE ?
    ";
    $stmt2 = $koneksi->prepare($total_q);
    $stmt2->bind_param("ss", $param, $param);
    $stmt2->execute();
    $total_res = $stmt2->get_result()->fetch_assoc();
    $total_pages = ceil($total_res['total'] / $limit);
    ?>

    <?php if ($result->num_rows > 0): ?>
        <div class="row">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card card-pengumuman shadow-sm h-100">
                        <img src="../../assets/img/sd/<?= htmlspecialchars($row['foto']); ?>"
                            alt="<?= htmlspecialchars($row['judul']); ?>">

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($row['judul']); ?></h5>
                            <p class="card-text text-muted small mb-2">
                                <?= date_format(date_create($row['waktu']), 'd M Y H:i'); ?>
                            </p>
                            <p class="card-text flex-grow-1">
                                <?= nl2br(htmlspecialchars(substr($row['deskripsi'], 0, 100))) . (strlen($row['deskripsi']) > 100 ? '…' : ''); ?>
                            </p>
                        </div>

                        <div class="card-footer text-end">
                            <button class="btn btn-sm btn-warning w-100 mb-2 d-flex align-items-center justify-content-center"
                                onclick="openEditPengumumanModal(
        '<?= $row['id_pengumuman']; ?>',
        '<?= htmlspecialchars($row['judul'], ENT_QUOTES); ?>',
        `<?= htmlspecialchars($row['deskripsi'], ENT_QUOTES); ?>`,
        '<?= $row['waktu']; ?>',
        '<?= $row['foto']; ?>'
    )">
                                <i class="fas fa-edit me-2"></i>Edit Pengumuman
                            </button>

                            <button class="btn btn-sm btn-danger w-100 d-flex align-items-center justify-content-center"
                                onclick="hapus('<?= $row['id_pengumuman']; ?>')">
                                <i class="fas fa-trash-alt me-2"></i>Hapus Pengumuman
                            </button>
                        </div>

                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="text-center mt-4">Belum ada pengumuman.</p>
    <?php endif; ?>
</div>