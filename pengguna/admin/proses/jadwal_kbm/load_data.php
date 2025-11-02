<div class="col-12" id="load_data">
    <?php
    include '../../../../keamanan/koneksi.php';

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
    ?>

    <div class="card mb-4">
        <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-0">
                <?php if ($result->num_rows > 0): ?>
                <table class="table align-items-center mb-0">
                    <thead>
                        <tr>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">No</th>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">ID Jadwal</th>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">Guru</th>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">Kelas</th>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">Mapel</th>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">Waktu</th>
                            <th class="text-center text-xxs font-weight-bolder opacity-7">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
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
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning" onclick="openEditModal(
        '<?= $row['id_jadwal_kbm']; ?>',
        '<?= $row['id_guru']; ?>',
        '<?= $row['id_kelas']; ?>',
        '<?= $row['id_mapel']; ?>',
        '<?= $row['waktu']; ?>'
    )">
                                    Edit
                                </button>

                                <button class="btn btn-sm btn-danger"
                                    onclick="hapus('<?= $row['id_jadwal_kbm']; ?>')">Hapus</button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p class="text-center mt-4">Data tidak ditemukan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>