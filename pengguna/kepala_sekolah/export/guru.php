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

        <p>
        <div class="">
            <h3 class="text-center">Data <?php echo $page_title; ?></h3>
            <?php
            // Menghubungkan ke database
            include '../../../keamanan/koneksi.php';
            ?>

            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center text-uppercase text-xxs font-weight-bolder opacity-7">
                                Nomor</th>
                            <th class="text-center text-uppercase text-xxs font-weight-bolder opacity-7">
                                Nama Lengkap</th>
                            <th class="text-center text-uppercase text-xxs font-weight-bolder opacity-7">
                                NIP</th>
                            <!-- <th class="text-center text-uppercase text-xxs font-weight-bolder opacity-7">
                                Username</th>
                            <th class="text-center text-uppercase text-xxs font-weight-bolder opacity-7">
                                Password</th> -->
                            <th class="text-center text-uppercase text-xxs font-weight-bolder opacity-7">
                                Mata Pelajaran</th>
                            <th class="text-center text-uppercase text-xxs font-weight-bolder opacity-7">
                                Foto Profil</th>
                        </tr>
                    </thead>
                    <tbody id="load_data">
                        <?php

                        $search = isset($_GET['search']) ? $_GET['search'] : '';
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $limit = 10;
                        $offset = ($page - 1) * $limit;

                        // Query untuk mendapatkan data guru dengan username
                        $query = "
        SELECT g.id_guru, g.nama_lengkap, g.nip, g.username, g.password, g.fp, m.id_mapel, m.nama_mapel 
        FROM guru g
        JOIN mapel m ON g.id_mapel = m.id_mapel
        WHERE g.nama_lengkap LIKE ? OR g.nip LIKE ? OR g.username LIKE ? OR m.nama_mapel LIKE ? 
        LIMIT ?, ?
    ";
                        $stmt = $koneksi->prepare($query);
                        $search_param = '%' . $search . '%';
                        $stmt->bind_param("ssssii", $search_param, $search_param, $search_param, $search_param, $offset, $limit);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Hitung total halaman
                        $total_query = "
        SELECT COUNT(*) as total 
        FROM guru g
        JOIN mapel m ON g.id_mapel = m.id_mapel
        WHERE g.nama_lengkap LIKE ? OR g.nip LIKE ? OR g.username LIKE ? OR m.nama_mapel LIKE ?
    ";
                        $stmt_total = $koneksi->prepare($total_query);
                        $stmt_total->bind_param("ssss", $search_param, $search_param, $search_param, $search_param);
                        $stmt_total->execute();
                        $total_result = $stmt_total->get_result();
                        $total_row = $total_result->fetch_assoc();
                        $total_pages = ceil($total_row['total'] / $limit);

                        $nomor = $offset + 1;
                        while ($row = $result->fetch_assoc()) :
                        ?>
                            <tr>
                                <td class="align-middle text-center">
                                    <span class=" font-weight-bold"><?php echo $nomor++; ?></span>
                                </td>
                                <td class="align-middle text-center">
                                    <span
                                        class=" font-weight-bold"><?php echo htmlspecialchars($row['nama_lengkap']); ?></span>
                                </td>
                                <td class="align-middle text-center">
                                    <span class=" font-weight-bold"><?php echo htmlspecialchars($row['nip']); ?></span>
                                </td>
                                <!-- <td class="align-middle text-center">
                                    <span class=" font-weight-bold"><?php echo htmlspecialchars($row['username']); ?></span>
                                </td>
                                <td class="align-middle text-center">
                                    <span class=" font-weight-bold"><?php echo htmlspecialchars($row['password']); ?></span>
                                </td> -->
                                <td class="align-middle text-center">
                                    <span
                                        class=" font-weight-bold"><?php echo htmlspecialchars($row['nama_mapel']); ?></span>
                                </td>
                                <td class="align-middle text-center">
                                    <?php if (!empty($row['fp'])): ?>
                                        <a href="../../../assets/img/fp/<?php echo $row['fp']; ?>" target="_blank" class="">
                                            <img src="../../../assets/img/fp/<?php echo htmlspecialchars($row['fp']); ?>"
                                                alt="Foto Profil" width="50" height="50" class="rounded-circle">
                                        </a>
                                    <?php else: ?>
                                        <span class="">Tidak ada foto</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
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