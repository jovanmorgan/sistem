<?php include 'fitur/penggunah.php'; ?>

<!DOCTYPE html>
<html lang="en">

<?php include 'fitur/head.php'; ?>

<?php include 'fitur/nama_halaman.php'; ?>

<body class="g-sidenav-show   bg-gray-100">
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
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Nomor</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    NIP</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Nama Lengkap</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Username</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Password</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Foto Profil</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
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
                                                        <span class="password-mask"
                                                            id="passmask-<?php echo $row['id_kepala_sekolah']; ?>">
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


                <div class="col-12">
                    <div class="card mb-4">
                        <!-- Konten Utama -->
                        <div class="card-body px-3 pt-3 pb-2">
                            <!-- Pagination -->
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


        <!-- Modal -->
        <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah <?= $page_title ?></h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <form id="tambahForm" method="POST" action="proses/<?= $current_page ?>/tambah.php"
                            enctype="multipart/form-data">
                            <!-- NIP -->
                            <div class="mb-3">
                                <label for="nip" class="form-label">NIP</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                    <input type="number" id="nip" name="nip" class="form-control"
                                        placeholder="Masukkan NIP" required>
                                </div>
                            </div>
                            <!-- Nama Lengkap -->
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control"
                                        placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>
                            <!-- Username -->
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                                    <input type="text" id="username" name="username" class="form-control"
                                        placeholder="Masukkan username" required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="text" id="password" name="password" class="form-control"
                                        placeholder="Masukkan password" required>
                                </div>
                            </div>

                            <!-- Input Foto -->
                            <div class="mb-3">
                                <label for="foto_profile" class="form-label">Foto Profile</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-image"></i></span>
                                    <input type="file" id="foto_profile" name="foto_profile" class="form-control"
                                        accept="image/*" required onchange="previewImage(event)">
                                </div>
                                <div class="preview-container">
                                    <img id="preview" class="preview-img" src="" alt="Preview Foto">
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

        <!-- Modal Edit -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editDataModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDataModalLabel">Edit <?= $page_title ?></h5>
                        <button type="button" class="btn-close text-dark" id="closeEditModal" data-bs-dismiss="modal"
                            aria-label="Close"> <i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/<?= $current_page ?>/edit.php"
                            enctype="multipart/form-data">
                            <input type="hidden" id="edit_id" name="id_kepala_sekolah">
                            <!-- NIP -->
                            <div class="mb-3">
                                <label for="nip" class="form-label">NIP</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                    <input type="number" id="edit_nip" name="nip" class="form-control"
                                        placeholder="Masukkan NIP" required>
                                </div>
                            </div>
                            <!-- Nama Lengkap -->
                            <div class="mb-3">
                                <label for="edit_nama_lengkap" class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" id="edit_nama_lengkap" name="nama_lengkap" class="form-control"
                                        required>
                                </div>
                            </div>

                            <!-- Username -->
                            <div class="mb-3">
                                <label for="edit_username" class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                                    <input type="text" id="edit_username" name="username" class="form-control" required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="edit_password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="text" id="edit_password" name="password" class="form-control" required>
                                </div>
                            </div>

                            <!-- Foto Profile -->
                            <div class="mb-3">
                                <label for="edit_foto_profile" class="form-label">Foto Profile</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-image"></i></span>
                                    <input type="file" id="edit_foto_profile" name="foto_profile" class="form-control"
                                        accept="image/*" onchange="previewEditImage(event)">
                                </div>
                                <div class="preview-container">
                                    <img id="edit_preview" class="preview-img" src="" alt="Preview Foto">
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
            function openEditModal(id, nip, nama_lengkap, username, password, fp) {
                let editModal = new bootstrap.Modal(document.getElementById('editModal'));
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_nama_lengkap').value = nama_lengkap;
                document.getElementById('edit_nip').value = nip;
                document.getElementById('edit_username').value = username;
                document.getElementById('edit_password').value = password;

                // Menampilkan foto lama saat modal edit dibuka
                let preview = document.getElementById("edit_preview");
                if (fp) {
                    preview.src = '../../assets/img/fp/' + fp;
                    preview.style.display = "block";
                } else {
                    preview.style.display = "none";
                }

                editModal.show();
            }
        </script>


    </div>

    <!-- akhir pop up -->


    <?php include_once 'fitur/js.php'; ?>
</body>

</html>

</html>