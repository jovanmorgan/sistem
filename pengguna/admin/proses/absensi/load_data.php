<div class="col-12" id="load_data">
    <?php
    include '../../../../keamanan/koneksi.php';

    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 10;
    $offset = ($page - 1) * $limit;

    // Query ambil data absensi + join relasi ke siswa, guru, kelas
    $query = "
        SELECT 
            a.id_absensi,
            s.nis AS nis_siswa,
            s.nama_lengkap AS nama_siswa,
            g.nip AS nip_guru,
            g.nama_lengkap AS nama_guru,
            k.nama_kelas,
            a.waktu,
            a.tahun_ajaran,
            a.keterangan
        FROM absensi a
        LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
        LEFT JOIN guru g ON a.id_guru = g.id_guru
        LEFT JOIN kelas k ON a.id_kelas = k.id_kelas
        WHERE s.nama_lengkap LIKE ?
        ORDER BY a.waktu DESC
        LIMIT ?, ?
    ";

    $stmt = $koneksi->prepare($query);
    $search_param = '%' . $search . '%';
    $stmt->bind_param("sii", $search_param, $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    // Hitung total halaman
    $total_query = "
        SELECT COUNT(*) as total
        FROM absensi a
        LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
        WHERE s.nama_lengkap LIKE ?
    ";
    $stmt_total = $koneksi->prepare($total_query);
    $stmt_total->bind_param("s", $search_param);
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
                                    Waktu</th>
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
                                    <td class="text-center"><span
                                            class="text-xs"><?php echo htmlspecialchars($row['tahun_ajaran']); ?></span>
                                    </td>
                                    <td class="text-center"><span
                                            class="text-xs"><?php echo htmlspecialchars($row['keterangan']); ?></span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning" onclick="openEditModal(
        '<?php echo $row['id_absensi']; ?>',
        '<?php echo $row['nis_siswa']; ?>',
        '<?php echo $row['nama_siswa']; ?>',
        '<?php echo $row['nip_guru']; ?>',
        '<?php echo $row['nama_guru']; ?>',
        '<?php echo $row['nama_kelas']; ?>',
        '<?php echo $row['waktu']; ?>',
        '<?php echo $row['tahun_ajaran']; ?>',
        '<?php echo $row['keterangan']; ?>'
    )">Edit</button>

                                        <button class="btn btn-sm btn-danger"
                                            onclick="hapus('<?php echo $row['id_absensi']; ?>')">Hapus</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center mt-4">Tidak ada data absensi ditemukan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>