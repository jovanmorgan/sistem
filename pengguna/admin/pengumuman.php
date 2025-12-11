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
                                            <button
                                                class="btn btn-sm btn-warning w-100 mb-2 d-flex align-items-center justify-content-center"
                                                onclick="openEditPengumumanModal(
        '<?= $row['id_pengumuman']; ?>',
        '<?= htmlspecialchars($row['judul'], ENT_QUOTES); ?>',
        `<?= htmlspecialchars($row['deskripsi'], ENT_QUOTES); ?>`,
        '<?= $row['waktu']; ?>',
        '<?= $row['foto']; ?>'
    )">
                                                <i class="fas fa-edit me-2"></i>Edit Pengumuman
                                            </button>

                                            <button
                                                class="btn btn-sm btn-danger w-100 d-flex align-items-center justify-content-center"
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


                <style>
                    .card-pengumuman {
                        border-radius: 16px;
                        overflow: hidden;
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        background-color: #fff;
                        border: none;
                    }

                    .card-pengumuman:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
                    }

                    .card-pengumuman img {
                        height: 180px;
                        object-fit: cover;
                        width: 100%;
                    }

                    .card-pengumuman .card-title {
                        font-size: 1.1rem;
                        font-weight: bold;
                        color: #2c3e50;
                        margin-bottom: 0.4rem;
                    }

                    .card-pengumuman .card-text {
                        font-size: 0.88rem;
                        color: #555;
                    }

                    .card-pengumuman .card-footer {
                        background-color: transparent;
                        border-top: none;
                        padding-top: 0;
                    }
                </style>

                <!-- Pagination -->
                <div class="col-12">
                    <nav>
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?= $i; ?>&search=<?= urlencode($search); ?>">
                                        <?= $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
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
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah pengumuman</h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="tambahForm" method="POST" action="proses/pengumuman/tambah.php"
                            enctype="multipart/form-data">
                            <!-- Judul -->
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul</label>
                                <input type="text" id="judul" name="judul" class="form-control"
                                    placeholder="Masukkan Judul" required>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4"
                                    placeholder="Masukkan Deskripsi" required></textarea>
                            </div>

                            <!-- Waktu -->
                            <div class="mb-3">
                                <label for="waktu" class="form-label">Waktu</label>
                                <input type="datetime-local" id="waktu" name="waktu" class="form-control"
                                    value="<?= date('Y-m-d\TH:i'); ?>" required>
                            </div>

                            <!-- Foto -->
                            <div class="mb-3">
                                <label class="form-label">Foto</label>
                                <div class="border border-dashed rounded p-4 text-center position-relative"
                                    style="cursor: pointer;">
                                    <i class="fas fa-camera fa-2x text-secondary mb-2"></i>
                                    <p class="mb-2 text-secondary">Klik atau tarik file foto ke sini</p>
                                    <input type="file" name="foto" id="foto" accept="image/*"
                                        class="position-absolute top-0 start-0 w-100 h-100 opacity-0" required>
                                    <!-- Preview -->
                                    <img id="previewFoto" src="#" alt="Preview Foto" class="mt-3 rounded"
                                        style="max-height: 150px; display: none;" />
                                </div>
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
            // Preview gambar setelah dipilih
            document.getElementById('foto').addEventListener('change', function(evt) {
                const [file] = this.files;
                const img = document.getElementById('previewFoto');
                if (file) {
                    img.src = URL.createObjectURL(file);
                    img.style.display = 'block';
                } else {
                    img.src = '#';
                    img.style.display = 'none';
                }
            });
        </script>

        <!-- Modal Edit -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editDataModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDataModalLabel">Edit pengumuman</h5>
                        <button type="button" class="btn-close text-dark" id="closeEditModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/pengumuman/edit.php"
                            enctype="multipart/form-data">
                            <input type="hidden" id="edit_id" name="id_pengumuman">

                            <!-- Judul -->
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul</label>
                                <input type="text" id="edit_judul" name="judul" class="form-control"
                                    placeholder="Masukkan Judul" required>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea id="edit_deskripsi" name="deskripsi" class="form-control" rows="4"
                                    placeholder="Masukkan Deskripsi" required></textarea>
                            </div>

                            <!-- Waktu -->
                            <div class="mb-3">
                                <label for="waktu" class="form-label">Waktu</label>
                                <input type="datetime-local" id="edit_waktu" name="waktu" class="form-control"
                                    value="<?= date('Y-m-d\TH:i'); ?>" required>
                            </div>

                            <!-- Foto -->
                            <div class="mb-3">
                                <label class="form-label">Foto</label>
                                <div class="border border-dashed rounded p-4 text-center position-relative"
                                    style="cursor: pointer;">
                                    <i class="fas fa-camera fa-2x text-secondary mb-2"></i>
                                    <p class="mb-2 text-secondary">Klik atau tarik file foto ke sini</p>
                                    <input type="file" name="foto" id="edit_foto" accept="image/*"
                                        class="position-absolute top-0 start-0 w-100 h-100 opacity-0" required>
                                    <!-- Preview -->
                                    <img id="edit_previewFoto" src="#" alt="Preview Foto" class="mt-3 rounded"
                                        style="max-height: 150px; display: none;" />
                                </div>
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
            function openEditPengumumanModal(id, judul, deskripsi, waktu, foto) {
                const editModal = new bootstrap.Modal(document.getElementById('editModal'));

                document.getElementById('edit_id').value = id;
                document.getElementById('edit_judul').value = judul;
                document.getElementById('edit_deskripsi').value = deskripsi;

                // Format ulang waktu (jika perlu)
                const dateTime = new Date(waktu);
                const formatted = dateTime.toISOString().slice(0, 16);
                document.getElementById('edit_waktu').value = formatted;

                // Tampilkan preview foto
                const preview = document.getElementById('edit_previewFoto');
                preview.src = `../../assets/img/sd/${foto}`;
                preview.style.display = 'block';

                editModal.show();
            }

            // Preview saat pilih file baru
            document.getElementById("edit_foto").addEventListener("change", function(event) {
                const file = event.target.files[0];
                const preview = document.getElementById("edit_previewFoto");

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = "block";
                    };
                    reader.readAsDataURL(file);
                }
            });
        </script>

    </div>

    <!-- akhir pop up -->


    <?php include_once 'fitur/js.php'; ?>
</body>

</html>

</html>