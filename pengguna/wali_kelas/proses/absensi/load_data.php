<div class="col-12" id="load_data">
    <?php
    session_start();

    if (!isset($_SESSION['id_wali_kelas'])) {
        header("Location: ../../../../berlangganan/login");
        exit;
    }

    include '../../../../keamanan/koneksi.php';

    $id_wali_kelas = $_SESSION['id_wali_kelas'];

    // Ambil id_kelas dan id_guru dari wali_kelas
    $query = "SELECT id_kelas, id_guru FROM wali_kelas WHERE id_wali_kelas = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_wali_kelas);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    $id_kelas = $data['id_kelas'];
    $id_guru = $data['id_guru'];

    // Handle pencarian dan pagination
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 10;
    $offset = ($page - 1) * $limit;

    // Ambil data absensi sesuai guru dan kelas
    $query_absensi = "
    SELECT 
        a.id_absensi,
        s.nis AS nis_siswa,
        s.nama_lengkap AS nama_siswa,
        g.nip AS nip_guru,
        g.nama_lengkap AS nama_guru,
        k.nama_kelas,
        a.waktu,
        a.tahun_ajaran,
        a.waktu_berakhir_mengajar,
        a.keterangan
    FROM absensi a
    LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
    LEFT JOIN guru g ON a.id_guru = g.id_guru
    LEFT JOIN kelas k ON a.id_kelas = k.id_kelas
    WHERE s.nama_lengkap LIKE ? AND a.id_kelas = ? AND a.id_guru = ?
    ORDER BY a.waktu DESC
    LIMIT ?, ?
";

    $stmt_absensi = $koneksi->prepare($query_absensi);
    $search_param = '%' . $search . '%';
    $stmt_absensi->bind_param("siiii", $search_param, $id_kelas, $id_guru, $offset, $limit);
    $stmt_absensi->execute();
    $result_absensi = $stmt_absensi->get_result();

    // Hitung total data
    $total_query = "
    SELECT COUNT(*) as total
    FROM absensi a
    LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
    WHERE s.nama_lengkap LIKE ? AND a.id_kelas = ? AND a.id_guru = ?
";

    $stmt_total = $koneksi->prepare($total_query);
    $stmt_total->bind_param("sii", $search_param, $id_kelas, $id_guru);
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
                                <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                    No</th>
                                <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                    NIS</th>
                                <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                    Nama Siswa</th>
                                <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                    Nama Guru</th>
                                <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                    NIP</th>
                                <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                    Kelas</th>
                                <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                    Waktu Mulai Pengajaran</th>
                                <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                    Waktu Berakhir Pengajaran</th>
                                <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                    Tahun Ajaran</th>
                                <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                    Keterangan</th>
                                <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = $offset + 1;
                            while ($row = $result->fetch_assoc()) :
                            ?>
                                <tr>
                                    <td class="text-center"><span class="text-xs"><?php echo $nomor++; ?></span>
                                    </td>
                                    <td class="text-center"><span
                                            class="text-xs"><?php echo htmlspecialchars($row['nis_siswa']); ?></span>
                                    </td>
                                    <td class="text-center"><span
                                            class="text-xs"><?php echo htmlspecialchars($row['nama_siswa']); ?></span>
                                    </td>
                                    <td class="text-center"><span
                                            class="text-xs"><?php echo htmlspecialchars($row['nama_guru']); ?></span>
                                    </td>
                                    <td class="text-center"><span
                                            class="text-xs"><?php echo htmlspecialchars($row['nip_guru']); ?></span>
                                    </td>
                                    <td class="text-center"><span
                                            class="text-xs"><?php echo htmlspecialchars($row['nama_kelas']); ?></span>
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
                                    <?php
                                    $date = new DateTime($row['waktu_berakhir_mengajar']);
                                    setlocale(LC_TIME, 'id_ID.utf8'); // Untuk format lokal (jika didukung)
                                    $formatted_waktu_berakhir_mengajar = $date->format('l, j F Y \p\u\k\u\l H:i');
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
                                    $formatted_waktu_berakhir_mengajar = strtr($formatted_waktu_berakhir_mengajar, $hari);
                                    $formatted_waktu_berakhir_mengajar = strtr($formatted_waktu_berakhir_mengajar, $bulan);
                                    ?>
                                    <td class="text-center"><?= $formatted_waktu_berakhir_mengajar ?> WIB</td>
                                    <td class="text-center"><span
                                            class="text-xs"><?php echo htmlspecialchars($row['tahun_ajaran']); ?></span>
                                    </td>
                                    <td class="text-center"><span
                                            class="text-xs"><?php echo htmlspecialchars($row['keterangan']); ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        $id_absensi   = htmlspecialchars($row['id_absensi']);
                                        $id_siswa     = htmlspecialchars($row['nis_siswa']);
                                        $nama_siswa   = htmlspecialchars($row['nama_siswa'], ENT_QUOTES);
                                        $nip_guru     = htmlspecialchars($row['nip_guru'], ENT_QUOTES);
                                        $nama_guru    = htmlspecialchars($row['nama_guru'], ENT_QUOTES);
                                        $nama_kelas   = htmlspecialchars($row['nama_kelas'], ENT_QUOTES);
                                        $waktu        = htmlspecialchars($row['waktu']);
                                        $waktu_berakhir_mengajar        = htmlspecialchars($row['waktu_berakhir_mengajar']);
                                        $tahun_ajaran = htmlspecialchars($row['tahun_ajaran']);
                                        $keterangan   = htmlspecialchars($row['keterangan'], ENT_QUOTES);
                                        ?>

                                        <button class="btn btn-sm btn-warning"
                                            onclick="openEditModal('<?= $waktu ?>', '<?= $waktu_berakhir_mengajar ?>', '<?= $id_kelas ?>', '<?= $id_absensi ?>')">
                                            Edit
                                        </button>

                                        <button class="btn btn-sm btn-danger" onclick="hapus('<?= $id_absensi ?>')">
                                            Hapus
                                        </button>
                                    </td>

                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center mt-4">Tidak ada data absensi ditemukan untuk kelas ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>