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

                    $search   = $_GET['search'] ?? '';
                    $id_kelas = isset($_GET['id_kelas']) ? (int)$_GET['id_kelas'] : 0;
                    $page     = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                    $limit    = 100;
                    $offset   = ($page - 1) * $limit;

                    $search_param = "%$search%";

                    /* ======================================================
   QUERY SISWA + STATUS AKTIF
   ====================================================== */
                    $query = "
    SELECT 
        s.id_siswa,
        s.nis,
        s.nama_lengkap,
        s.username,
        s.password,
        s.tempat_lahir,
        s.tanggal_lahir,
        s.agama,
        s.jenis_kelamin,
        s.alamat_siswa,

        sk.id_siswa_kelas,
        sk.semester,
        sk.tahun_ajaran,
        sk.status,

        k.id_kelas,
        k.nama_kelas

    FROM siswa s
    LEFT JOIN siswa_kelas sk 
        ON s.id_siswa = sk.id_siswa 
        AND sk.status = 'aktif'
    LEFT JOIN kelas k 
        ON sk.id_kelas = k.id_kelas

    WHERE 
        (
            ? = 0 
            OR sk.id_kelas = ?
        )
        AND (
            s.nis LIKE ? OR
            s.username LIKE ? OR
            s.nama_lengkap LIKE ? OR
            IFNULL(k.nama_kelas,'') LIKE ?
        )
    LIMIT ?, ?
";

                    $stmt = $koneksi->prepare($query);
                    $stmt->bind_param(
                        "iissssii",
                        $id_kelas,
                        $id_kelas,
                        $search_param,
                        $search_param,
                        $search_param,
                        $search_param,
                        $offset,
                        $limit
                    );
                    $stmt->execute();
                    $result = $stmt->get_result();


                    /* ======================================================
   TOTAL DATA
   ====================================================== */
                    $total_query = "
    SELECT COUNT(*) AS total
    FROM siswa s
    LEFT JOIN siswa_kelas sk 
        ON s.id_siswa = sk.id_siswa 
        AND sk.status = 'aktif'
    LEFT JOIN kelas k 
        ON sk.id_kelas = k.id_kelas
    WHERE 
        (
            ? = 0 
            OR sk.id_kelas = ?
        )
        AND (
            s.nis LIKE ? OR
            s.username LIKE ? OR
            s.nama_lengkap LIKE ? OR
            IFNULL(k.nama_kelas,'') LIKE ?
        )
";

                    $stmt_total = $koneksi->prepare($total_query);
                    $stmt_total->bind_param(
                        "iissss",
                        $id_kelas,
                        $id_kelas,
                        $search_param,
                        $search_param,
                        $search_param,
                        $search_param
                    );
                    $stmt_total->execute();
                    $total_row  = $stmt_total->get_result()->fetch_assoc();
                    $total_pages = ceil($total_row['total'] / $limit);
                    ?>

                    <div class="card mb-4">
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">

                                <?php if ($result->num_rows > 0): ?>
                                <table class="table align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-center">No</th>
                                            <th class="text-center">NIS</th>
                                            <th class="text-center">Nama</th>
                                            <th class="text-center">Semester</th>
                                            <th class="text-center">Username</th>
                                            <th class="text-center">Password</th>
                                            <th class="text-center">Kelas</th>
                                            <th class="text-center">Status</th> <!-- DITAMBAHKAN -->
                                            <th class="text-center">TTL</th>
                                            <th class="text-center">Agama</th>
                                            <th class="text-center">JK</th>
                                            <th class="text-center">Alamat</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                            $nomor = $offset + 1;
                                            while ($row = $result->fetch_assoc()):
                                            ?>
                                        <tr>
                                            <td class="text-center"><?= $nomor++; ?></td>
                                            <td class="text-center"><?= htmlspecialchars($row['nis']); ?></td>
                                            <td class="text-center"><?= htmlspecialchars($row['nama_lengkap']); ?></td>

                                            <td class="text-center">
                                                <?= $row['semester'] ?? '-' ?>
                                            </td>

                                            <td class="text-center"><?= htmlspecialchars($row['username']); ?></td>

                                            <td class="align-middle text-center text-xl font-weight-bold">
                                                <span class="password-mask"
                                                    id="password-<?php echo $row['id_siswa']; ?>">
                                                    <?= str_repeat('•', strlen($row['password'])); ?>
                                                </span>
                                                <span class="real-password d-none"
                                                    id="real-<?php echo $row['id_siswa']; ?>">
                                                    <?= htmlspecialchars($row['password']); ?>
                                                </span>
                                                <button class="btn btn-link text-xl p-0"
                                                    onclick="togglePassword('<?php echo $row['id_siswa']; ?>')">👁️</button>
                                            </td>

                                            <!-- KELAS -->
                                            <td class="text-center">
                                                <?php if ($row['id_siswa_kelas'] === null): ?>
                                                <span class="badge bg-warning text-dark">Belum Ada Kelas</span>
                                                <?php else: ?>
                                                <?= htmlspecialchars($row['nama_kelas']); ?>
                                                <?php endif; ?>
                                            </td>

                                            <!-- STATUS (❗ DITAMBAHKAN) -->
                                            <td class="text-center">
                                                <?php if ($row['id_siswa_kelas'] === null): ?>
                                                <span class="badge bg-secondary">Tidak Aktif</span>
                                                <?php else: ?>
                                                <span class="badge bg-success">Aktif</span>
                                                <?php endif; ?>
                                            </td>

                                            <td class="text-center">
                                                <?= htmlspecialchars($row['tempat_lahir']); ?>,
                                                <?= htmlspecialchars($row['tanggal_lahir']); ?>
                                            </td>

                                            <td class="text-center"><?= htmlspecialchars($row['agama']); ?></td>
                                            <td class="text-center"><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
                                            <td class="text-center"><?= htmlspecialchars($row['alamat_siswa']); ?></td>

                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>

                                <?php else: ?>
                                <p class="text-center mt-4">Data tidak ditemukan 🗂️</p>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>

                </div>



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

        <!-- Modal Tambah Data Siswa -->
        <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah Data Siswa</h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="tambahForm" method="POST" action="proses/siswa/tambah.php"
                            enctype="multipart/form-data">

                            <!-- nama lengkap -->
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control"
                                        placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>

                            <!-- NIS -->
                            <div class="mb-3">
                                <label for="nis" class="form-label">NIS</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                    <input type="number" id="nis" name="nis" class="form-control"
                                        placeholder="Masukkan NIS" required>
                                </div>
                            </div>

                            <!-- Username -->
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" id="username" name="username" class="form-control"
                                        placeholder="Masukkan username" required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" id="password" name="password" class="form-control"
                                        placeholder="Masukkan password" required>
                                </div>
                            </div>

                            <!-- Kelas (Dropdown dari tabel kelas) -->
                            <div class="mb-3">
                                <label for="id_kelas" class="form-label">Kelas</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-school"></i></span>
                                    <select id="id_kelas" name="id_kelas" class="form-select" required>
                                        <option value="" disabled selected>Pilih Kelas</option>
                                        <?php
                                        include '../../keamanan/koneksi.php';
                                        $query_kelas = "SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC";
                                        $result_kelas = $koneksi->query($query_kelas);
                                        while ($kelas = $result_kelas->fetch_assoc()) {
                                            echo "<option value='" . $kelas['id_kelas'] . "'>" . htmlspecialchars($kelas['nama_kelas']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Tempat Lahir -->
                            <div class="mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                    <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control"
                                        placeholder="Masukkan tempat lahir" required>
                                </div>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control"
                                        required>
                                </div>
                            </div>

                            <!-- select Agama -->
                            <div class="mb-3">
                                <label for="agama" class="form-label">Agama</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-pray"></i></span>
                                    <select id="agama" name="agama" class="form-select" required>
                                        <option value="" disabled selected>Pilih Agama</option>
                                        <option value="Islam">Islam</option>
                                        <option value="Kristen">Kristen</option>
                                        <option value="Hindu">Hindu</option>
                                        <option value="Budha">Budha</option>
                                        <option value="Konghucu">Konghucu</option>
                                    </select>
                                </div>
                            </div>


                            <!-- Jenis Kelamin -->
                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                                        <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="mb-3">
                                <label for="alamat_siswa" class="form-label">Alamat</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-home"></i></span>
                                    <textarea id="alamat_siswa" name="alamat_siswa" class="form-control" rows="3"
                                        placeholder="Masukkan alamat siswa" required></textarea>
                                </div>
                            </div>

                            <!-- Input Foto -->
                            <div class="mb-3">
                                <label for="fp" class="form-label">Foto Profil</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-image"></i></span>
                                    <input type="file" id="foto_profile" name="foto_profile" class="form-control"
                                        accept="image/*" required onchange="previewImage(event)">
                                </div>
                                <div class="preview-container mt-2">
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
                            aria-label="Close"> <i class="fas fa-times"></i></button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/<?= $current_page ?>/edit.php"
                            enctype="multipart/form-data">
                            <input type="hidden" id="edit_id" name="id_<?= $current_page ?>">

                            <!-- nama lengkap -->
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" id="edit_nama_lengkap" name="nama_lengkap" class="form-control"
                                        placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>

                            <!-- NIS -->
                            <div class="mb-3">
                                <label for="nis" class="form-label">NIS</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                    <input type="number" id="edit_nis" name="nis" class="form-control"
                                        placeholder="Masukkan NIS" required>
                                </div>
                            </div>

                            <!-- Username -->
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" id="edit_username" name="username" class="form-control"
                                        placeholder="Masukkan username" required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" id="edit_password" name="password" class="form-control"
                                        placeholder="Masukkan password" required>
                                </div>
                            </div>

                            <!-- Kelas (Dropdown dari tabel kelas) -->
                            <div class="mb-3">
                                <label for="id_kelas" class="form-label">Kelas</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-school"></i></span>
                                    <select id="edit_id_kelas" name="id_kelas" class="form-select" required>
                                        <option value="" disabled selected>Pilih Kelas</option>
                                        <?php
                                        include '../../keamanan/koneksi.php';
                                        $query_kelas = "SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC";
                                        $result_kelas = $koneksi->query($query_kelas);
                                        while ($kelas = $result_kelas->fetch_assoc()) {
                                            echo "<option value='" . $kelas['id_kelas'] . "'>" . htmlspecialchars($kelas['nama_kelas']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Tempat Lahir -->
                            <div class="mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                    <input type="text" id="edit_tempat_lahir" name="tempat_lahir" class="form-control"
                                        placeholder="Masukkan tempat lahir" required>
                                </div>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                    <input type="date" id="edit_tanggal_lahir" name="tanggal_lahir" class="form-control"
                                        required>
                                </div>
                            </div>

                            <!-- select Agama -->
                            <div class="mb-3">
                                <label for="agama" class="form-label">Agama</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-pray"></i></span>
                                    <select id="edit_agama" name="agama" class="form-select" required>
                                        <option value="" disabled selected>Pilih Agama</option>
                                        <option value="Islam">Islam</option>
                                        <option value="Kristen">Kristen</option>
                                        <option value="Hindu">Hindu</option>
                                        <option value="Budha">Budha</option>
                                        <option value="Konghucu">Konghucu</option>
                                    </select>
                                </div>
                            </div>


                            <!-- Jenis Kelamin -->
                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                    <select id="edit_jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                                        <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="mb-3">
                                <label for="alamat_siswa" class="form-label">Alamat</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-home"></i></span>
                                    <textarea id="edit_alamat_siswa" name="alamat_siswa" class="form-control" rows="3"
                                        placeholder="Masukkan alamat siswa" required></textarea>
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
        function openEditModal(id, nis, username, password, id_kelas, tempat_lahir, tanggal_lahir, agama, jenis_kelamin,
            alamat_siswa, nama_lengkap, fp) {
            let editModal = new bootstrap.Modal(document.getElementById('editModal'));
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nis').value = nis;
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_password').value = password;
            document.getElementById('edit_id_kelas').value = id_kelas;
            document.getElementById('edit_tempat_lahir').value = tempat_lahir;
            document.getElementById('edit_tanggal_lahir').value = tanggal_lahir;
            document.getElementById('edit_agama').value = agama;
            document.getElementById('edit_jenis_kelamin').value = jenis_kelamin;
            document.getElementById('edit_alamat_siswa').value = alamat_siswa;
            document.getElementById('edit_nama_lengkap').value = nama_lengkap;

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