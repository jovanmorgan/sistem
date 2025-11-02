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
            <h3 class="text-center">Data <?php echo $page_title; ?></h3>
            <?php
            // Menghubungkan ke database
            include '../../../keamanan/koneksi.php';
            ?>

            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">No</th>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">ID Jadwal</th>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">Guru</th>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">Kelas</th>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">Mapel</th>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">Waktu</th>
                        </tr>
                    </thead>
                    <tbody id="load_data">
                        <?php

                        $search = isset($_GET['search']) ? $_GET['search'] : '';
                        $page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $limit  = 10;
                        $offset = ($page - 1) * $limit;

                        // Query ambil data jadwal_kbm + join relasi ke guru, kelas, mapel
                        $query = "
SELECT 
j.id_jadwal_kbm,
g.nip AS nip_guru,
g.nama_lengkap AS nama_guru,
k.nama_kelas,
m.nama_mapel,
j.waktu,
j.id_jadwal_kbm,
j.id_guru,
j.id_kelas,
j.id_mapel
FROM jadwal_kbm j
LEFT JOIN guru g   ON j.id_guru   = g.id_guru
LEFT JOIN kelas k  ON j.id_kelas  = k.id_kelas
LEFT JOIN mapel m  ON j.id_mapel  = m.id_mapel
WHERE g.nama_lengkap   LIKE ?
OR k.nama_kelas      LIKE ?
OR m.nama_mapel      LIKE ?
ORDER BY j.waktu DESC
LIMIT ?, ?
";
                        $stmt = $koneksi->prepare($query);
                        $search_param = '%' . $search . '%';
                        // tiga parameter search untuk guru, kelas, mapel
                        $stmt->bind_param("sssii", $search_param, $search_param, $search_param, $offset, $limit);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Hitung total halaman
                        $total_query = "
SELECT COUNT(*) as total
FROM jadwal_kbm j
LEFT JOIN guru g   ON j.id_guru   = g.id_guru
LEFT JOIN kelas k  ON j.id_kelas  = k.id_kelas
LEFT JOIN mapel m  ON j.id_mapel  = m.id_mapel
WHERE g.nama_lengkap LIKE ?
OR k.nama_kelas    LIKE ?
OR m.nama_mapel    LIKE ?
";
                        $stmt_total = $koneksi->prepare($total_query);
                        $stmt_total->bind_param("sss", $search_param, $search_param, $search_param);
                        $stmt_total->execute();
                        $total_result = $stmt_total->get_result();
                        $total_row = $total_result->fetch_assoc();
                        $total_pages = ceil($total_row['total'] / $limit);

                        $nomor = $offset + 1;
                        while ($row = $result->fetch_assoc()) :
                        ?>
                            <tr>
                                <td class="text-center"><span class="text-xs"><?= $nomor++; ?></span></td>
                                <td class="text-center"><span
                                        class="text-xs"><?= htmlspecialchars($row['id_jadwal_kbm']); ?></span>
                                </td>
                                <td class="text-center"><span
                                        class="text-xs"><?= htmlspecialchars($row['nip_guru'] . ' - ' . $row['nama_guru']); ?></span>
                                </td>
                                <td class="text-center"><span
                                        class="text-xs"><?= htmlspecialchars($row['nama_kelas']); ?></span>
                                </td>
                                <td class="text-center"><span
                                        class="text-xs"><?= htmlspecialchars($row['nama_mapel']); ?></span>
                                </td>
                                <?php
                                $date = new DateTime($row['waktu']);
                                setlocale(LC_TIME, 'id_ID.utf8'); // Untuk format lokal (jika didukung)
                                $formatted_waktu = $date->format('l, j F Y \p\u\k\u\l H:i');
                                $hari = [
                                    'Monday' => 'Senin',
                                    'Tuesday' => 'Selasa',
                                    'Wednesday' => 'Rabu',
                                    'Thursday' => 'Kamis',
                                    'Friday' => 'Jumat',
                                    'Saturday' => 'Sabtu',
                                    'Sunday' => 'Minggu'
                                ];
                                $bulan = [
                                    'January' => 'Januari',
                                    'February' => 'Februari',
                                    'March' => 'Maret',
                                    'April' => 'April',
                                    'May' => 'Mei',
                                    'June' => 'Juni',
                                    'July' => 'Juli',
                                    'August' => 'Agustus',
                                    'September' => 'September',
                                    'October' => 'Oktober',
                                    'November' => 'November',
                                    'December' => 'Desember'
                                ];

                                // Ganti hari dan bulan ke bahasa Indonesia
                                $formatted_waktu = strtr($formatted_waktu, $hari);
                                $formatted_waktu = strtr($formatted_waktu, $bulan);
                                ?>
                                <td class="text-center"><?= $formatted_waktu ?> WIB</td>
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