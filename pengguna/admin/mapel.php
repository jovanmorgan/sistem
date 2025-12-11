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
                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                    $limit = 10;
                    $offset = ($page - 1) * $limit;

                    // Query data mapel
                    $query = "
        SELECT id_mapel, nama_mapel 
        FROM mapel 
        WHERE nama_mapel LIKE ? 
        LIMIT ?, ?
    ";
                    $stmt = $koneksi->prepare($query);
                    $search_param = '%' . $search . '%';
                    $stmt->bind_param("sii", $search_param, $offset, $limit);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    // Hitung total halaman
                    $total_query = "
        SELECT COUNT(*) as total 
        FROM mapel 
        WHERE nama_mapel LIKE ?
    ";
                    $stmt_total = $koneksi->prepare($total_query);
                    $stmt_total->bind_param("s", $search_param);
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
                                                <th
                                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                                    Nomor
                                                </th>
                                                <th
                                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                                    Kode Mapel
                                                </th>
                                                <th
                                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                                    Nama Mapel
                                                </th>
                                                <th
                                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                                    Aksi
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $nomor = $offset + 1;
                                            while ($row = $result->fetch_assoc()):

                                                // ============================
                                                // BUAT KODE MAPEL
                                                // Format: MP-{id_mapel}-{NAMA_TANPA_SPASI}
                                                // ============================
                                                $nama_clean = strtoupper(str_replace(' ', '', $row['nama_mapel']));
                                                $kode_mapel = "MP-" . $row['id_mapel'] . "-" . $nama_clean;

                                            ?>
                                                <tr>
                                                    <td class="align-middle text-center">
                                                        <span class="text-secondary text-xl font-weight-bold">
                                                            <?= $nomor++; ?>
                                                        </span>
                                                    </td>

                                                    <td class="align-middle text-center">
                                                        <span class="text-success text-xl font-weight-bold">
                                                            <?= $kode_mapel; ?>
                                                        </span>
                                                    </td>

                                                    <td class="align-middle text-center">
                                                        <span class="text-secondary text-xl font-weight-bold">
                                                            <?= htmlspecialchars($row['nama_mapel']); ?>
                                                        </span>
                                                    </td>

                                                    <td class="align-middle text-center">
                                                        <button class="btn btn-primary btn-sm mt-3"
                                                            onclick="openEditModal('<?= $row['id_mapel']; ?>', '<?= $row['nama_mapel']; ?>')">Edit</button>

                                                        <button class="btn btn-danger btn-sm mt-3"
                                                            onclick="hapus('<?= $row['id_mapel']; ?>')">Hapus</button>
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
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah mapel</h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="tambahForm" method="POST" action="proses/mapel/tambah.php">
                            <!-- Nama mapel -->
                            <div class="mb-3">
                                <label for="nama_mapel" class="form-label">Nama mapel</label>
                                <input type="text" id="nama_mapel" name="nama_mapel" class="form-control"
                                    placeholder="Masukkan Nama mapel" required>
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
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDataModalLabel">Edit mapel</h5>
                        <button type="button" class="btn-close text-dark" id="closeEditModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/mapel/edit.php">
                            <input type="hidden" id="edit_id" name="id_mapel">

                            <!-- Nama mapel -->
                            <div class="mb-3">
                                <label for="edit_nama_mapel" class="form-label">Nama mapel</label>
                                <input type="text" id="edit_nama_mapel" name="nama_mapel" class="form-control" required>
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
            function openEditModal(id, nama_mapel) {
                let editModal = new bootstrap.Modal(document.getElementById('editModal'));
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_nama_mapel').value = nama_mapel;
                editModal.show();
            }
        </script>



    </div>

    <!-- akhir pop up -->


    <?php include_once 'fitur/js.php'; ?>
</body>

</html>

</html>