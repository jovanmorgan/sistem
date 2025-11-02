<?php include '../fitur/nama_halaman.php'; ?>

<!-- logika kepala_sekolah -->

<?php

include '../../../keamanan/koneksi.php';

// Mengambil id_kepala_sekolah dari data paling pertama di tabel kepala_sekolah
$query_kepala_sekolah = mysqli_query($koneksi, "SELECT * FROM kepala_sekolah ORDER BY id_kepala_sekolah ASC LIMIT 1");
$data_kepala_sekolah = mysqli_fetch_assoc($query_kepala_sekolah);

// Menetapkan ID dan Nama kepala_sekolah
$id_kepala_sekolah = $data_kepala_sekolah['id_kepala_sekolah'] ?? null;
$nama_kepala_sekolah = $data_kepala_sekolah['nama_lengkap'] ?? 'kepala_sekolah Telkom Kefa';

?>
<!DOCTYPE html>
<html lang="en">

<?php include '../fitur/head_export.php'; ?>

<body>
    <div class="container mt-4" id="pdfContent">
        <?php include '../fitur/kop_surat.php'; ?>
        <div class="container">
            <h3 class="text-center fw-bold">Data <?php echo $page_title; ?></h3>
            <?php
            include '../../../keamanan/koneksi.php';

            // Ambil id_kelas dari URL (default ke 1 jika tidak ada)
            $id_kelas = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : 1;
            ?>

            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th class="text-center text-uppercase fw-bold fs-5">No</th>
                            <th class="text-center text-uppercase fw-bold fs-5">Nama Siswa</th>
                            <th class="text-center text-uppercase fw-bold fs-5">NIS</th>
                            <th class="text-center text-uppercase fw-bold fs-5">Nama Mapel</th>
                            <th class="text-center text-uppercase fw-bold fs-5">Nilai Harian</th>
                            <th class="text-center text-uppercase fw-bold fs-5">Nilai Tugas</th>
                            <th class="text-center text-uppercase fw-bold fs-5">Nilai UTS</th>
                            <th class="text-center text-uppercase fw-bold fs-5">Nilai Akhir</th>
                            <th class="text-center text-uppercase fw-bold fs-5">Nilai Rata-rata</th>
                            <th class="text-center text-uppercase fw-bold fs-5">Grade</th>
                        </tr>
                    </thead>
                    <tbody id="load_data">
                        <?php
                        $search = isset($_GET['search']) ? $_GET['search'] : '';
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $limit = 10;
                        $offset = ($page - 1) * $limit;

                        $query = "
                    SELECT n.id_nilai, s.id_siswa, s.nama_lengkap, s.nis, 
                        m.id_mapel, m.nama_mapel, 
                        n.nilai_harian, n.nilai_tugas, n.nilai_uts, n.nilai_akhir, n.nilai_rata_rata, n.grade
                    FROM nilai n
                    JOIN siswa s ON n.id_siswa = s.id_siswa
                    JOIN mapel m ON n.id_mapel = m.id_mapel
                    WHERE s.id_kelas = ? 
                    AND (s.nama_lengkap LIKE ? OR s.nis LIKE ? OR m.nama_mapel LIKE ?)
                    LIMIT ?, ?
                ";

                        $stmt = $koneksi->prepare($query);
                        $search_param = '%' . $search . '%';
                        $stmt->bind_param("isssii", $id_kelas, $search_param, $search_param, $search_param, $offset, $limit);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        $total_query = "
                    SELECT COUNT(*) as total 
                    FROM nilai n
                    JOIN siswa s ON n.id_siswa = s.id_siswa
                    JOIN mapel m ON n.id_mapel = m.id_mapel
                    WHERE s.id_kelas = ? 
                    AND (s.nama_lengkap LIKE ? OR s.nis LIKE ? OR m.nama_mapel LIKE ?)
                ";
                        $stmt_total = $koneksi->prepare($total_query);
                        $stmt_total->bind_param("isss", $id_kelas, $search_param, $search_param, $search_param);
                        $stmt_total->execute();
                        $total_result = $stmt_total->get_result();
                        $total_row = $total_result->fetch_assoc();
                        $total_pages = ceil($total_row['total'] / $limit);

                        $nomor = $offset + 1;
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) :
                        ?>
                                <tr>
                                    <td class="align-middle text-center fw-bold fs-5"><?php echo $nomor++; ?></td>
                                    <td class="align-middle text-center fw-bold fs-5">
                                        <?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td class="align-middle text-center fw-bold fs-5">
                                        <?php echo htmlspecialchars($row['nis']); ?></td>
                                    <td class="align-middle text-center fw-bold fs-5">
                                        <?php echo htmlspecialchars($row['nama_mapel']); ?></td>
                                    <td class="align-middle text-center fw-bold fs-5"><?php echo $row['nilai_harian']; ?></td>
                                    <td class="align-middle text-center fw-bold fs-5"><?php echo $row['nilai_tugas']; ?></td>
                                    <td class="align-middle text-center fw-bold fs-5"><?php echo $row['nilai_uts']; ?></td>
                                    <td class="align-middle text-center fw-bold fs-5"><?php echo $row['nilai_akhir']; ?></td>
                                    <td class="align-middle text-center fw-bold fs-5"><?php echo $row['nilai_rata_rata']; ?>
                                    </td>
                                    <td class="align-middle text-center fw-bold fs-5"><?php echo $row['grade']; ?></td>
                                </tr>
                            <?php
                            endwhile;
                        } else { ?>
                            <tr>
                                <td colspan="10" class="text-center fw-bold fs-4 text-danger">
                                    Tidak ada data untuk kelas ini.
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="signature" id="signature">
            <p id="date"></p>
            <p><strong class="gelar">KEPALA SEKOLAH SDN Inpres Nunbaun</strong></p>
            <p class="signature-name"><?php echo $nama_kepala_sekolah; ?></p>
        </div>
    </div>


    <div class="text-center mt-3">
        <button id="downloadPDF" class="btn btn-primary">Download PDF</button>
    </div>

    <!-- Link html2pdf.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <?php include '../fitur/js_export.php'; ?>

</body>

</html>