<?php include 'fitur/penggunah.php'; ?>

<!DOCTYPE html>
<html lang="en">

<?php include 'fitur/head.php'; ?>

<?php include 'fitur/nama_halaman.php'; ?>

<body translate="no" class="g-sidenav-show bg-gray-100">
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
                                                <th
                                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                                    Nomor</th>
                                                <th
                                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                                    Nama Lengkap</th>
                                                <th
                                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                                    NIP</th>
                                                <th
                                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                                    Username</th>
                                                <th
                                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                                    Password</th>
                                                <th
                                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                                    Kelas</th>
                                                <th
                                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                                    Foto Profil</th>
                                                <th
                                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                                    Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $nomor = $offset + 1;
                                            while ($row = $result->fetch_assoc()) :
                                            ?>
                                                <tr>
                                                    <td class="align-middle text-center text-xl font-weight-bold">
                                                        <?php echo $nomor++; ?></td>
                                                    <td class="align-middle text-center text-xl font-weight-bold">
                                                        <?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                                    <td class="align-middle text-center text-xl font-weight-bold">
                                                        <?php echo htmlspecialchars($row['nip']); ?></td>
                                                    <td class="align-middle text-center text-xl font-weight-bold">
                                                        <?php echo htmlspecialchars($row['username']); ?></td>
                                                    <td class="align-middle text-center text-xl font-weight-bold">
                                                        <span class="password-mask"
                                                            id="password-<?php echo $row['id_wali_kelas']; ?>">
                                                            <?php echo str_repeat('•', strlen($row['password'])); ?>
                                                        </span>
                                                        <span class="real-password d-none"
                                                            id="real-<?php echo $row['id_wali_kelas']; ?>">
                                                            <?php echo htmlspecialchars($row['password']); ?>
                                                        </span>
                                                        <button class="btn btn-link text-xl p-0"
                                                            onclick="togglePassword('<?php echo $row['id_wali_kelas']; ?>')">👁️</button>
                                                    </td>
                                                    <td class="align-middle text-center text-xl font-weight-bold">
                                                        <?php echo htmlspecialchars($row['nama_kelas']); ?></td>
                                                    <td class="align-middle text-center text-xl font-weight-bold">
                                                        <?php if (!empty($row['fp'])): ?>
                                                            <a href="../../assets/img/fp/<?php echo $row['fp']; ?>" target="_blank">
                                                                <img src="../../assets/img/fp/<?php echo htmlspecialchars($row['fp']); ?>"
                                                                    alt="Foto Profil" width="50" height="50" class="rounded-circle">
                                                            </a>
                                                        <?php else: ?>
                                                            <span class="text-secondary text-xl">Tidak ada foto</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="align-middle text-center text-xl font-weight-bold">
                                                        <button class="btn btn-sm btn-warning" onclick="openEditModal(
    '<?= $row['id_wali_kelas'] ?>',
    '<?= htmlspecialchars($row['username'], ENT_QUOTES) ?>',
    '<?= htmlspecialchars($row['password'], ENT_QUOTES) ?>',
    '<?= $row['id_kelas'] ?>',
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

                <!-- JavaScript untuk toggle password -->
                <script>
                    function togglePassword(id) {
                        const mask = document.getElementById('password-' + id);
                        const real = document.getElementById('real-' + id);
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


        <!-- Modal Tambah -->
        <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah Data Wali Kelas</h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="tambahForm" method="POST" action="proses/<?= $current_page ?>/tambah.php"
                            enctype="multipart/form-data">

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

                            <!-- Kelas (Dropdown dari tabel kelas) -->
                            <div class="mb-3" style="z-index: 1;">
                                <label for="id_kelas" class="form-label">Kelas</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-school"></i></span>
                                    <select id="id_kelas" name="id_kelas" class="form-select" required>
                                        <option value="" disabled selected>Pilih Kelas</option>
                                        <?php
                                        include '../../keamanan/koneksi.php';
                                        $query_kelas = "SELECT * FROM kelas ORDER BY nama_kelas ASC";
                                        $result_kelas = $koneksi->query($query_kelas);
                                        while ($kelas = $result_kelas->fetch_assoc()) {
                                            echo "<option value='" . $kelas['id_kelas'] . "'>" . htmlspecialchars($kelas['nama_kelas']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Guru (Dropdown dari tabel guru) -->
                            <div class="mb-3" style="z-index: 1;">
                                <label for="id_guru" class="form-label">Guru</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-tie"></i></span>
                                    <select id="id_guru" name="id_guru" class="form-select" required>
                                        <option value="" disabled selected>Pilih Guru</option>
                                        <?php
                                        $query_guru = "SELECT * FROM guru ORDER BY nama_lengkap ASC";
                                        $result_guru = $koneksi->query($query_guru);
                                        while ($guru = $result_guru->fetch_assoc()) {
                                            echo "<option value='" . $guru['id_guru'] . "'>" . htmlspecialchars($guru['nama_lengkap']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Input Foto -->
                            <div class="mb-3" style="z-index: 1;">
                                <label for="foto_profile" class="form-label">Foto Profil</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-image"></i></span>
                                    <input type="file" id="foto_profile" name="foto_profile" class="form-control"
                                        accept="image/*" required onchange="previewImage(event)">
                                </div>
                                <div class="preview-container mt-2" style="z-index: 0;">
                                    <img id="preview" class="preview-img" src="" alt="Preview Foto"
                                        style="max-width: 100px; max-height: 100px; display: none;">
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
                            aria-label="Close"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/<?= $current_page ?>/edit.php"
                            enctype="multipart/form-data">
                            <input type="hidden" id="edit_id" name="id_<?= $current_page ?>">

                            <!-- Username -->
                            <div class="mb-3">
                                <label for="edit_username" class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                                    <input type="text" id="edit_username" name="username" class="form-control"
                                        placeholder="Masukkan username" required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="edit_password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="text" id="edit_password" name="password" class="form-control"
                                        placeholder="Masukkan password" required>
                                </div>
                            </div>

                            <!-- Kelas -->
                            <div class="mb-3" style="z-index: 1;">
                                <label for="edit_id_kelas" class="form-label">Kelas</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-school"></i></span>
                                    <select id="edit_id_kelas" name="id_kelas" class="form-select" required>
                                        <option value="" disabled selected>Pilih Kelas</option>
                                        <?php
                                        $query_kelas = "SELECT * FROM kelas ORDER BY nama_kelas ASC";
                                        $result_kelas = $koneksi->query($query_kelas);
                                        while ($kelas = $result_kelas->fetch_assoc()) {
                                            echo "<option value='" . $kelas['id_kelas'] . "'>" . htmlspecialchars($kelas['nama_kelas']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Guru -->
                            <div class="mb-3" style="z-index: 1;">
                                <label for="edit_id_guru" class="form-label">Guru</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-tie"></i></span>
                                    <select id="edit_id_guru" name="id_guru" class="form-select" required>
                                        <option value="" disabled selected>Pilih Guru</option>
                                        <?php
                                        $query_guru = "SELECT * FROM guru ORDER BY nama_lengkap ASC";
                                        $result_guru = $koneksi->query($query_guru);
                                        while ($guru = $result_guru->fetch_assoc()) {
                                            echo "<option value='" . $guru['id_guru'] . "'>" . htmlspecialchars($guru['nama_lengkap']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Foto Profile -->
                            <div class="mb-3" style="z-index: 0;">
                                <label for="edit_foto_profile" class="form-label">Foto Profile</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-image"></i></span>
                                    <input type="file" id="edit_foto_profile" name="foto_profile" class="form-control"
                                        accept="image/*" onchange="previewEditImage(event)">
                                </div>
                                <div class="preview-container mt-2" style="text-align:center;">
                                    <img id="edit_preview" class="preview-img" src="" alt="Preview Foto"
                                        style="max-height: 150px; display: none; border-radius: 8px;">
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
            function openEditModal(id, username, password, id_kelas, id_guru, fotoProfile) {
                const editModalEl = document.getElementById('editModal');
                const editModal = new bootstrap.Modal(editModalEl);

                // Isi data ke form
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_username').value = username;
                document.getElementById('edit_password').value = password;
                document.getElementById('edit_id_kelas').value = id_kelas;
                document.getElementById('edit_id_guru').value = id_guru;

                // Tampilkan preview foto
                const preview = document.getElementById("edit_preview");
                if (fotoProfile && fotoProfile !== 'null' && fotoProfile !== '') {
                    preview.src = '../../assets/img/fp/' + fotoProfile;
                    preview.style.display = "block";
                } else {
                    preview.src = '';
                    preview.style.display = "none";
                }

                // Tampilkan modal
                editModal.show();
            }

            // Preview foto baru
            function previewEditImage(event) {
                const reader = new FileReader();
                reader.onload = function() {
                    const output = document.getElementById('edit_preview');
                    output.src = reader.result;
                    output.style.display = "block";
                };
                reader.readAsDataURL(event.target.files[0]);
            }
        </script>



    </div>

    <!-- akhir pop up -->


    <?php include_once 'fitur/js.php'; ?>
</body>

</html>

</html>