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




                <!-- Toggle Password JavaScript -->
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
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah Data Guru</h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="tambahForm" method="POST" action="proses/guru/tambah.php"
                            enctype="multipart/form-data">

                            <!-- Nama Lengkap -->
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control"
                                        placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>

                            <!-- NIP -->
                            <div class="mb-3">
                                <label for="nip" class="form-label">NIP</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                    <input type="number" id="nip" name="nip" class="form-control"
                                        placeholder="Masukkan NIP" required>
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

                            <!-- Mata Pelajaran (Multiple Select dari tabel mapel) -->
                            <div class="mb-3">
                                <label for="id_mapel" class="form-label">Mata Pelajaran <small>(bisa pilih lebih dari
                                        satu)</small></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                    <select id="id_mapel" name="id_mapel[]" class="form-select" multiple size="5"
                                        required>
                                        <?php
                                        include '../../keamanan/koneksi.php';
                                        $query_mapel = "SELECT id_mapel, nama_mapel FROM mapel ORDER BY nama_mapel ASC";
                                        $result_mapel = $koneksi->query($query_mapel);
                                        while ($mapel = $result_mapel->fetch_assoc()) {
                                            echo "<option value='" . $mapel['id_mapel'] . "'>" . htmlspecialchars($mapel['nama_mapel']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="id_kelas" class="form-label">Kelas Yang diajar <small>(bisa pilih lebih dari
                                        satu)</small></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                    <select id="id_kelas" name="id_kelas[]" class="form-select" multiple size="5"
                                        required>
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
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/<?= $current_page ?>/edit.php"
                            enctype="multipart/form-data">

                            <input type="hidden" id="edit_id" name="id_guru">

                            <!-- Nama Lengkap -->
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" id="edit_nama_lengkap" name="nama_lengkap" class="form-control"
                                        required>
                                </div>
                            </div>

                            <!-- NIP -->
                            <div class="mb-3">
                                <label class="form-label">NIP</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                    <input type="number" id="edit_nip" name="nip" class="form-control" required>
                                </div>
                            </div>

                            <!-- Username -->
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                                    <input type="text" id="edit_username" name="username" class="form-control" required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="text" id="edit_password" name="password" class="form-control" required>
                                </div>
                            </div>

                            <!-- Mapel -->
                            <div class="mb-3">
                                <label class="form-label">Mata Pelajaran <small>(bisa pilih lebih dari satu)</small></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                    <select id="edit_id_mapel" name="id_mapel[]" class="form-select" multiple size="5"
                                        required>
                                        <?php
                                        include '../../keamanan/koneksi.php';
                                        $query_mapel = "SELECT id_mapel, nama_mapel FROM mapel ORDER BY nama_mapel ASC";
                                        $result_mapel = $koneksi->query($query_mapel);
                                        while ($mapel = $result_mapel->fetch_assoc()) {
                                            echo "<option value='" . $mapel['id_mapel'] . "'>" . htmlspecialchars($mapel['nama_mapel']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Kelas -->
                            <div class="mb-3">
                                <label class="form-label">Kelas <small>(bisa pilih lebih dari satu)</small></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-school"></i></span>
                                    <select id="edit_id_kelas" name="id_kelas[]" class="form-select" multiple size="5"
                                        required>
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

                            <!-- Foto -->
                            <div class="mb-3">
                                <label class="form-label">Foto Profile</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-image"></i></span>
                                    <input type="file" id="edit_foto_profile" name="foto_profile" class="form-control"
                                        accept="image/*" onchange="previewEditImage(event)">
                                </div>
                                <div class="preview-container">
                                    <img id="edit_preview" class="preview-img" src="" alt="Preview Foto">
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function openEditModal(
                id,
                nama_lengkap,
                nip,
                username,
                password,
                selectedMapel = [],
                selectedKelas = [],
                fp = ''
            ) {
                let editModal = new bootstrap.Modal(document.getElementById('editModal'));

                // Set data ke input
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_nama_lengkap').value = nama_lengkap;
                document.getElementById('edit_nip').value = nip;
                document.getElementById('edit_username').value = username;
                document.getElementById('edit_password').value = password;

                // === SET MAPEL ===
                const selectMapel = document.getElementById('edit_id_mapel');
                for (let option of selectMapel.options) option.selected = false;

                selectedMapel.forEach(val => {
                    [...selectMapel.options].forEach(opt => {
                        if (opt.value == val) opt.selected = true;
                    });
                });

                // === SET KELAS (PERBAIKAN BARU) ===
                const selectKelas = document.getElementById('edit_id_kelas');
                for (let option of selectKelas.options) option.selected = false;

                selectedKelas.forEach(val => {
                    [...selectKelas.options].forEach(opt => {
                        if (opt.value == val) opt.selected = true;
                    });
                });

                // === PREVIEW FOTO ===
                let preview = document.getElementById("edit_preview");
                if (fp) {
                    preview.src = '../../assets/img/fp/' + fp;
                    preview.style.display = "block";
                } else preview.style.display = "none";

                editModal.show();
            }
        </script>




    </div>

    <!-- akhir pop up -->


    <?php include_once 'fitur/js.php'; ?>
</body>

</html>

</html>