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

                    $search = isset($_GET['search']) ? $_GET['search'] : '';
                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                    $limit = 10;
                    $offset = ($page - 1) * $limit;

                    // Ambil ID siswa dari sesi login
                    // $id_siswa = $_SESSION['id_siswa']; // sesuaikan dengan sistem login kamu

                    // Query data nilai dengan tambahan kelas
                    $query = "
        SELECT n.id_nilai, s.id_siswa, s.nama_lengkap, s.nis, k.nama_kelas,
               m.id_mapel, m.nama_mapel,
               n.nilai_harian, n.nilai_tugas, n.nilai_uts, n.nilai_akhir, n.nilai_rata_rata, n.grade
        FROM nilai n
        JOIN siswa s ON n.id_siswa = s.id_siswa
        JOIN mapel m ON n.id_mapel = m.id_mapel
        LEFT JOIN kelas k ON s.id_kelas = k.id_kelas
        WHERE s.id_siswa = ? 
          AND (s.nama_lengkap LIKE ? OR s.nis LIKE ? OR m.nama_mapel LIKE ?)
        LIMIT ?, ?
    ";

                    $stmt = $koneksi->prepare($query);
                    $search_param = '%' . $search . '%';
                    $stmt->bind_param("isssii", $id_siswa, $search_param, $search_param, $search_param, $offset, $limit);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    // Hitung total halaman
                    $total_query = "
        SELECT COUNT(*) as total 
        FROM nilai n
        JOIN siswa s ON n.id_siswa = s.id_siswa
        JOIN mapel m ON n.id_mapel = m.id_mapel
        WHERE s.id_siswa = ? 
          AND (s.nama_lengkap LIKE ? OR s.nis LIKE ? OR m.nama_mapel LIKE ?)
    ";
                    $stmt_total = $koneksi->prepare($total_query);
                    $stmt_total->bind_param("isss", $id_siswa, $search_param, $search_param, $search_param);
                    $stmt_total->execute();
                    $total_result = $stmt_total->get_result();
                    $total_row = $total_result->fetch_assoc();
                    $total_pages = ceil($total_row['total'] / $limit);
                    ?>

                    <div class="card shadow-lg border-0 rounded-4">
                        <div
                            class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">📚 Data Nilai Akademik Siswa</h5>
                            <span class="badge bg-light text-dark">Total Mata Pelajaran:
                                <?= $total_row['total']; ?></span>
                        </div>
                        <div class="card-body">
                            <?php if ($result->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table align-items-center mb-0 table-hover">
                                    <thead class="table-dark">
                                        <tr class="text-center">
                                            <th>No</th>
                                            <th>Nama Siswa</th>
                                            <th>NIS</th>
                                            <th>Kelas</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Nilai Harian</th>
                                            <th>Nilai Tugas</th>
                                            <th>Nilai UTS</th>
                                            <th>Nilai Akhir</th>
                                            <th>Rata-rata</th>
                                            <th>Grade</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $nomor = $offset + 1;
                                            $total_nilai = 0;
                                            $jumlah_mapel = 0;

                                            while ($row = $result->fetch_assoc()) :
                                                // Hitung nilai akhir jika kosong
                                                $nilai_akhir = $row['nilai_akhir'];
                                                if (empty($nilai_akhir)) {
                                                    $nilai_akhir = ($row['nilai_harian'] * 0.3) + ($row['nilai_tugas'] * 0.3) + ($row['nilai_uts'] * 0.4);
                                                }

                                                // Hitung rata-rata
                                                $rata_rata = number_format(($row['nilai_harian'] + $row['nilai_tugas'] + $row['nilai_uts'] + $nilai_akhir) / 4, 2);

                                                // Tentukan grade
                                                if ($rata_rata >= 90) $grade = "A";
                                                elseif ($rata_rata >= 80) $grade = "B";
                                                elseif ($rata_rata >= 70) $grade = "C";
                                                elseif ($rata_rata >= 60) $grade = "D";
                                                else $grade = "E";

                                                $total_nilai += $rata_rata;
                                                $jumlah_mapel++;
                                            ?>
                                        <tr class="text-center">
                                            <td><?= $nomor++; ?></td>
                                            <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                            <td><?= htmlspecialchars($row['nis']); ?></td>
                                            <td><span
                                                    class="badge bg-info text-dark"><?= htmlspecialchars($row['nama_kelas']); ?></span>
                                            </td>
                                            <td><?= htmlspecialchars($row['nama_mapel']); ?></td>
                                            <td><?= $row['nilai_harian']; ?></td>
                                            <td><?= $row['nilai_tugas']; ?></td>
                                            <td><?= $row['nilai_uts']; ?></td>
                                            <td><strong><?= number_format($nilai_akhir, 2); ?></strong></td>
                                            <td><?= $rata_rata; ?></td>
                                            <td>
                                                <span class="badge 
                                            <?php
                                                echo match ($grade) {
                                                    'A' => 'bg-success',
                                                    'B' => 'bg-primary',
                                                    'C' => 'bg-warning text-dark',
                                                    'D' => 'bg-orange text-dark',
                                                    default => 'bg-danger'
                                                };
                                            ?>">
                                                    <?= $grade; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Rekap Rata-rata Keseluruhan -->
                            <?php
                                $rata_keseluruhan = $jumlah_mapel > 0 ? number_format($total_nilai / $jumlah_mapel, 2) : 0;
                                ?>
                            <div class="alert alert-info mt-4">
                                <strong>Rata-rata Akhir Keseluruhan:</strong> <?= $rata_keseluruhan; ?>
                                <?php
                                    $grade_final = ($rata_keseluruhan >= 90) ? "A" : (($rata_keseluruhan >= 80) ? "B" : (($rata_keseluruhan >= 70) ? "C" : (($rata_keseluruhan >= 60) ? "D" : "E")));
                                    ?>
                                <span class="badge bg-dark"><?= $grade_final; ?></span>
                            </div>

                            <?php else: ?>
                            <p class="text-center mt-4">Tidak ada data nilai ditemukan 🗂️</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <nav>
                        <ul class="pagination justify-content-center mt-3">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link"
                                    href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&id_siswa=<?= $id_siswa ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>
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
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah Nilai Siswa</h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="" method="POST" action="proses/nilai/tambah.php">

                            <!-- ID Siswa -->
                            <div class="mb-3">
                                <label for="id_siswa" class="form-label">Siswa</label>
                                <select id="id_siswa" name="id_siswa" class="form-control" required>
                                    <option value="">Pilih Siswa</option>
                                    <?php
                                    include '../../keamanan/koneksi.php';

                                    // Query untuk mengambil data siswa beserta nama_kelas
                                    $query_siswa = "
            SELECT siswa.id_siswa, siswa.nama_lengkap, siswa.nis, kelas.nama_kelas 
            FROM siswa 
            JOIN kelas ON siswa.id_kelas = kelas.id_kelas
        ";

                                    $result_siswa = mysqli_query($koneksi, $query_siswa);

                                    // Loop untuk menampilkan opsi pada dropdown
                                    while ($siswa = mysqli_fetch_assoc($result_siswa)) {
                                        echo "<option value='{$siswa['id_siswa']}'>{$siswa['nama_lengkap']} - Nis: {$siswa['nis']} (Kelas: {$siswa['nama_kelas']})</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- ID Mapel -->
                            <div class="mb-3">
                                <label for="id_mapel" class="form-label">Mata Pelajaran</label>
                                <select id="id_mapel" name="id_mapel" class="form-control" required>
                                    <option value="">Pilih Mata Pelajaran</option>
                                    <?php
                                    $query_mapel = "SELECT id_mapel, nama_mapel FROM mapel";
                                    $result_mapel = mysqli_query($koneksi, $query_mapel);
                                    while ($mapel = mysqli_fetch_assoc($result_mapel)) {
                                        echo "<option value='{$mapel['id_mapel']}'>{$mapel['nama_mapel']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Nilai Harian -->
                            <div class="mb-3">
                                <label for="nilai_harian" class="form-label">Nilai Harian</label>
                                <input type="number" id="nilai_harian" name="nilai_harian"
                                    class="form-control nilai-input" min="0" max="100" required>
                            </div>

                            <!-- Nilai Tugas -->
                            <div class="mb-3">
                                <label for="nilai_tugas" class="form-label">Nilai Tugas</label>
                                <input type="number" id="nilai_tugas" name="nilai_tugas"
                                    class="form-control nilai-input" min="0" max="100" required>
                            </div>

                            <!-- Nilai UTS -->
                            <div class="mb-3">
                                <label for="nilai_uts" class="form-label">Nilai UTS</label>
                                <input type="number" id="nilai_uts" name="nilai_uts" class="form-control nilai-input"
                                    min="0" max="100" required>
                            </div>

                            <!-- Nilai Akhir -->
                            <div class="mb-3">
                                <label for="nilai_akhir" class="form-label">Nilai Akhir</label>
                                <input type="number" id="nilai_akhir" name="nilai_akhir"
                                    class="form-control nilai-input" min="0" max="100" required>
                            </div>

                            <!-- Nilai Rata-rata (Otomatis) -->
                            <div class="mb-3">
                                <label for="nilai_rata_rata" class="form-label">Nilai Rata-rata</label>
                                <input type="text" id="nilai_rata_rata" name="nilai_rata_rata" class="form-control"
                                    readonly>
                            </div>

                            <!-- Grade (Otomatis) -->
                            <div class="mb-3">
                                <label for="grade" class="form-label">Grade</label>
                                <input type="text" id="grade" name="grade" class="form-control" readonly>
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
        document.addEventListener("DOMContentLoaded", function() {
            // Fungsi untuk menghitung rata-rata dan menentukan grade
            function hitungRataRata() {
                let nilaiHarian = parseFloat(document.getElementById("nilai_harian").value) || 0;
                let nilaiTugas = parseFloat(document.getElementById("nilai_tugas").value) || 0;
                let nilaiUTS = parseFloat(document.getElementById("nilai_uts").value) || 0;
                let nilaiAkhir = parseFloat(document.getElementById("nilai_akhir").value) || 0;

                let rataRata = (nilaiHarian + nilaiTugas + nilaiUTS + nilaiAkhir) / 4;
                document.getElementById("nilai_rata_rata").value = rataRata.toFixed(2);

                let grade = "";
                if (rataRata >= 90) {
                    grade = "A";
                } else if (rataRata >= 80) {
                    grade = "B";
                } else if (rataRata >= 70) {
                    grade = "C";
                } else if (rataRata >= 60) {
                    grade = "D";
                } else {
                    grade = "E";
                }
                document.getElementById("grade").value = grade;
            }

            // Tambahkan event listener ke setiap input nilai
            let inputNilai = document.querySelectorAll(".nilai-input");
            inputNilai.forEach(input => {
                input.addEventListener("input", hitungRataRata);
            });
        });
        </script>

        <!-- Modal Edit -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editDataModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDataModalLabel">Edit Kelas</h5>
                        <button type="button" class="btn-close text-dark" id="closeEditModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/kelas/edit.php">
                            <!-- ID Nilai (Hidden) -->
                            <input type="hidden" id="edit_id_nilai" name="id_nilai">

                            <!-- ID Siswa -->
                            <div class="mb-3">
                                <label for="edit_id_siswa" class="form-label">Siswa</label>
                                <select id="edit_id_siswa" name="id_siswa" class="form-control" required>
                                    <option value="">Pilih Siswa</option>
                                    <?php
                                    include '../../keamanan/koneksi.php';

                                    // Query untuk mengambil data siswa beserta nama_kelas
                                    $query_siswa = "
            SELECT siswa.id_siswa, siswa.nama_lengkap, siswa.nis, kelas.nama_kelas 
            FROM siswa 
            JOIN kelas ON siswa.id_kelas = kelas.id_kelas
        ";

                                    $result_siswa = mysqli_query($koneksi, $query_siswa);

                                    // Loop untuk menampilkan opsi pada dropdown
                                    while ($siswa = mysqli_fetch_assoc($result_siswa)) {
                                        echo "<option value='{$siswa['id_siswa']}'>{$siswa['nama_lengkap']} - Nis: {$siswa['nis']} (Kelas: {$siswa['nama_kelas']})</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- ID Mapel -->
                            <div class="mb-3">
                                <label for="edit_id_mapel" class="form-label">Mata Pelajaran</label>
                                <select id="edit_id_mapel" name="id_mapel" class="form-control" required>
                                    <option value="">Pilih Mata Pelajaran</option>
                                    <?php
                                    $query_mapel = "SELECT id_mapel, nama_mapel FROM mapel";
                                    $result_mapel = mysqli_query($koneksi, $query_mapel);
                                    while ($mapel = mysqli_fetch_assoc($result_mapel)) {
                                        echo "<option value='{$mapel['id_mapel']}'>{$mapel['nama_mapel']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Nilai Harian -->
                            <div class="mb-3">
                                <label for="edit_nilai_harian" class="form-label">Nilai Harian</label>
                                <input type="number" id="edit_nilai_harian" name="nilai_harian"
                                    class="form-control edit_nilai-input" min="0" max="100" required>
                            </div>

                            <!-- Nilai Tugas -->
                            <div class="mb-3">
                                <label for="edit_nilai_tugas" class="form-label">Nilai Tugas</label>
                                <input type="number" id="edit_nilai_tugas" name="nilai_tugas"
                                    class="form-control edit_nilai-input" min="0" max="100" required>
                            </div>

                            <!-- Nilai UTS -->
                            <div class="mb-3">
                                <label for="edit_nilai_uts" class="form-label">Nilai UTS</label>
                                <input type="number" id="edit_nilai_uts" name="nilai_uts"
                                    class="form-control edit_nilai-input" min="0" max="100" required>
                            </div>

                            <!-- Nilai Akhir -->
                            <div class="mb-3">
                                <label for="edit_nilai_akhir" class="form-label">Nilai Akhir</label>
                                <input type="number" id="edit_nilai_akhir" name="nilai_akhir"
                                    class="form-control edit_nilai-input" min="0" max="100" required>
                            </div>
                            <!-- Nilai Rata-rata (Otomatis) -->
                            <div class="mb-3">
                                <label for="edit_nilai_rata_rata" class="form-label">Nilai Rata-rata</label>
                                <input type="text" id="edit_nilai_rata_rata" name="nilai_rata_rata" class="form-control"
                                    readonly>
                            </div>

                            <!-- Grade (Otomatis) -->
                            <div class="mb-3">
                                <label for="edit_grade" class="form-label">Grade</label>
                                <input type="text" id="edit_grade" name="grade" class="form-control" readonly>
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
        document.addEventListener("DOMContentLoaded", function() {
            // Fungsi untuk menghitung rata-rata dan menentukan grade
            function hitungRataRataEdit() {
                let nilaiHarian = parseFloat(document.getElementById("edit_nilai_harian").value) || 0;
                let nilaiTugas = parseFloat(document.getElementById("edit_nilai_tugas").value) || 0;
                let nilaiUTS = parseFloat(document.getElementById("edit_nilai_uts").value) || 0;
                let nilaiAkhir = parseFloat(document.getElementById("edit_nilai_akhir").value) || 0;

                let rataRata = (nilaiHarian + nilaiTugas + nilaiUTS + nilaiAkhir) / 4;
                document.getElementById("edit_nilai_rata_rata").value = rataRata.toFixed(2);

                let grade = "";
                if (rataRata >= 90) {
                    grade = "A";
                } else if (rataRata >= 80) {
                    grade = "B";
                } else if (rataRata >= 70) {
                    grade = "C";
                } else if (rataRata >= 60) {
                    grade = "D";
                } else {
                    grade = "E";
                }
                document.getElementById("edit_grade").value = grade;
            }

            // Tambahkan event listener ke setiap input nilai di form edit
            let inputNilaiEdit = document.querySelectorAll("#editModal .edit_nilai-input");
            inputNilaiEdit.forEach(input => {
                input.addEventListener("input", hitungRataRataEdit);
            });
        });

        // Fungsi untuk membuka modal edit dan mengisi data
        function openEditModal(id_nilai, id_siswa, id_mapel, nilai_harian, nilai_tugas, nilai_uts, nilai_akhir,
            nilai_rata_rata, grade) {
            document.getElementById("edit_id_nilai").value = id_nilai;
            document.getElementById("edit_id_siswa").value = id_siswa;
            document.getElementById("edit_id_mapel").value = id_mapel;
            document.getElementById("edit_nilai_harian").value = nilai_harian;
            document.getElementById("edit_nilai_tugas").value = nilai_tugas;
            document.getElementById("edit_nilai_uts").value = nilai_uts;
            document.getElementById("edit_nilai_akhir").value = nilai_akhir;
            document.getElementById("edit_nilai_rata_rata").value = nilai_rata_rata;
            document.getElementById("edit_grade").value = grade;

            let editModal = new bootstrap.Modal(document.getElementById("editModal"));
            editModal.show();
        }
        </script>

    </div>

    <!-- akhir pop up -->


    <?php include_once 'fitur/js.php'; ?>
</body>

</html>

</html>