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



                <div class="col-12" id="load_data">
                    <?php
                    include '../../keamanan/koneksi.php';

                    $id_kelas = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : 1;

                    if (!empty($id_mapel_list)) {
                        $placeholders = implode(',', array_fill(0, count($id_mapel_list), '?'));
                        $types = str_repeat('i', count($id_mapel_list));

                        $query_mapel = "SELECT id_mapel, nama_mapel FROM mapel WHERE id_mapel IN ($placeholders)";
                        $stmt_mapel = $koneksi->prepare($query_mapel);
                        $stmt_mapel->bind_param($types, ...$id_mapel_list);
                        $stmt_mapel->execute();
                        $result_mapel = $stmt_mapel->get_result();

                        echo '<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">';

                        while ($row = $result_mapel->fetch_assoc()) {
                            $selected = (isset($_GET['id_mapel']) && $_GET['id_mapel'] == $row['id_mapel']) ? 'border-primary bg-light' : 'border-secondary';
                            echo '
        <div class="col">
            <div class="card ' . $selected . ' shadow-sm h-100">
                <div class="card-body text-center">
                    <h6 class="card-title mb-2">' . htmlspecialchars($row['nama_mapel']) . '</h6>
                    <a href="nilai?id_mapel=' . $row['id_mapel'] . '&id_kelas=' . $id_kelas . '" class="btn btn-sm btn-outline-success">Lihat Nilai</a>
                </div>
            </div>
        </div>';
                        }

                        echo '</div>';

                        $stmt_mapel->close();
                    } else {
                        echo '<div class="alert alert-warning">Anda belum memiliki mata pelajaran yang terhubung.</div>';
                    }
                    ?>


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