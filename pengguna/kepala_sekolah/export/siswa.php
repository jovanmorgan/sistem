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
        <div class="">
            <h3 class="text-center font-weight-bold display-6">Data <?php echo $page_title; ?></h3>
            <?php
            // Menghubungkan ke database
            include '../../../keamanan/koneksi.php';

            // Ambil id_kelas dari URL (default ke 1 jika tidak ada)
            $id_kelas = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : 1;
            ?>

            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center fw-bold fs-5">Nomor</th>
                            <th class="text-center fw-bold fs-5">NIS</th>
                            <th class="text-center fw-bold fs-5">Nama Lengkap</th>
                            <th class="text-center fw-bold fs-5">Kelas</th>
                            <th class="text-center fw-bold fs-5">Tempat Lahir</th>
                            <th class="text-center fw-bold fs-5">Tanggal Lahir</th>
                            <th class="text-center fw-bold fs-5">Agama</th>
                            <th class="text-center fw-bold fs-5">Jenis Kelamin</th>
                            <th class="text-center fw-bold fs-5">Alamat</th>
                        </tr>
                    </thead>
                    <tbody id="load_data">
                        <?php
                        $search = isset($_GET['search']) ? $_GET['search'] : '';
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $limit = 10;
                        $offset = ($page - 1) * $limit;

                        // Query untuk mendapatkan data siswa berdasarkan id_kelas yang dikirim
                        $query = "
                    SELECT s.id_siswa, s.nis, s.username, s.password, s.nama_lengkap, s.fp, s.id_kelas, k.nama_kelas, 
                        s.tempat_lahir, s.tanggal_lahir, s.agama, s.jenis_kelamin, s.alamat_siswa 
                    FROM siswa s
                    JOIN kelas k ON s.id_kelas = k.id_kelas
                    WHERE s.id_kelas = ? 
                    AND (s.nis LIKE ? OR s.username LIKE ? OR s.nama_lengkap LIKE ? OR k.nama_kelas LIKE ?)
                    LIMIT ?, ?
                ";

                        $stmt = $koneksi->prepare($query);
                        $search_param = '%' . $search . '%';
                        $stmt->bind_param("issssii", $id_kelas, $search_param, $search_param, $search_param, $search_param, $offset, $limit);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Hitung total data
                        $total_query = "
                    SELECT COUNT(*) as total 
                    FROM siswa s
                    JOIN kelas k ON s.id_kelas = k.id_kelas
                    WHERE s.id_kelas = ?
                    AND (s.nis LIKE ? OR s.username LIKE ? OR s.nama_lengkap LIKE ? OR k.nama_kelas LIKE ?)
                ";
                        $stmt_total = $koneksi->prepare($total_query);
                        $stmt_total->bind_param("issss", $id_kelas, $search_param, $search_param, $search_param, $search_param);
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
                                        <?php echo htmlspecialchars($row['nis']); ?></td>
                                    <td class="align-middle text-center fw-bold fs-5">
                                        <?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td class="align-middle text-center fw-bold fs-5">
                                        <?php echo htmlspecialchars($row['nama_kelas']); ?></td>
                                    <td class="align-middle text-center fw-bold fs-5">
                                        <?php echo htmlspecialchars($row['tempat_lahir']); ?></td>
                                    <td class="align-middle text-center fw-bold fs-5">
                                        <?php echo htmlspecialchars($row['tanggal_lahir']); ?></td>
                                    <td class="align-middle text-center fw-bold fs-5">
                                        <?php echo htmlspecialchars($row['agama']); ?></td>
                                    <td class="align-middle text-center fw-bold fs-5">
                                        <?php echo htmlspecialchars($row['jenis_kelamin']); ?></td>
                                    <td class="align-middle text-center fw-bold fs-5">
                                        <?php echo htmlspecialchars($row['alamat_siswa']); ?></td>
                                </tr>
                            <?php
                            endwhile;
                        } else { ?>
                            <tr>
                                <td colspan="12" class="text-center fw-bold fs-4 text-danger">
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