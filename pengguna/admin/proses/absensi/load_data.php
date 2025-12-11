<?php
include '../../../../keamanan/koneksi.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$id_kelas = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : 0;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 100;
$offset = ($page - 1) * $limit;

$search_param = '%' . $search . '%';

/* ================================
   HITUNG TOTAL DATA
================================ */
$count_query = "
    SELECT COUNT(DISTINCT a.waktu) AS total
    FROM absensi a
    LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
    LEFT JOIN siswa_kelas sk ON sk.id_siswa = s.id_siswa AND sk.status = 'aktif'
    LEFT JOIN kelas k ON sk.id_kelas = k.id_kelas
    WHERE s.nama_lengkap LIKE ?
    " . ($id_kelas > 0 ? " AND sk.id_kelas = ?" : "");

$stmt_count = $koneksi->prepare($count_query);

if ($id_kelas > 0) {
    $stmt_count->bind_param("si", $search_param, $id_kelas);
} else {
    $stmt_count->bind_param("s", $search_param);
}

$stmt_count->execute();
$count_result = $stmt_count->get_result()->fetch_assoc();
$total_records = $count_result['total'];
$total_pages = ceil($total_records / $limit);

/* ================================
   AMBIL DATA ABSENSI
================================ */
$query = "
    SELECT 
        a.id_absensi,
        a.waktu,
        a.waktu_berakhir_mengajar,
        a.tahun_ajaran,
        a.keterangan,
        
        s.nis AS nis_siswa,
        s.nama_lengkap AS nama_siswa,

        g.nama_lengkap AS nama_guru,
        g.nip AS nip_guru,

        k.nama_kelas

    FROM absensi a
    LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
    LEFT JOIN guru g ON a.id_guru = g.id_guru
    LEFT JOIN siswa_kelas sk ON sk.id_siswa = s.id_siswa AND sk.status = 'aktif'
    LEFT JOIN kelas k ON sk.id_kelas = k.id_kelas
    
    WHERE s.nama_lengkap LIKE ?
    " . ($id_kelas > 0 ? " AND sk.id_kelas = ?" : "") . "
    ORDER BY a.waktu DESC
    LIMIT ?, ?
";

$stmt = $koneksi->prepare($query);

if ($id_kelas > 0) {
    $stmt->bind_param("siii", $search_param, $id_kelas, $offset, $limit);
} else {
    $stmt->bind_param("sii", $search_param, $offset, $limit);
}

$stmt->execute();
$result = $stmt->get_result();

/* ================================
   GROUPING DATA ABSENSI
================================ */
$absensi_grouped = [];

while ($row = $result->fetch_assoc()) {
    $key = $row['waktu'] . '|' . $row['waktu_berakhir_mengajar'];

    if (!isset($absensi_grouped[$key])) {
        $absensi_grouped[$key] = ['info' => $row, 'siswa' => []];
    }

    $absensi_grouped[$key]['siswa'][] = [
        'nis' => $row['nis_siswa'],
        'nama' => $row['nama_siswa'],
        'keterangan' => $row['keterangan']
    ];
}

/* ================================
   FORMAT TANGGAL INDONESIA
================================ */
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
?>

<div class="row" id="load_data">
    <?php
    $nomor = $offset + 1;
    foreach ($absensi_grouped as $key => $group):
        $info = $group['info'];
        $siswa_list = $group['siswa'];

        $count = ['Hadir' => 0, 'Sakit' => 0, 'Izin' => 0, 'Alpha' => 0];

        foreach ($siswa_list as $s) {
            if (isset($count[$s['keterangan']])) {
                $count[$s['keterangan']]++;
            }
        }

        $date = new DateTime($info['waktu']);
        $formatted_waktu = strtr($date->format('l, j F Y H:i'), $hari);
        $formatted_waktu = strtr($formatted_waktu, $bulan);

        $date_akhir = new DateTime($info['waktu_berakhir_mengajar']);
        $formatted_waktu_akhir = strtr($date_akhir->format('l, j F Y H:i'), $hari);
        $formatted_waktu_akhir = strtr($formatted_waktu_akhir, $bulan);

        $detail_id = 'detail_' . md5($key);
    ?>
        <div class="col-md-6 col-lg-6 mb-4">
            <div class="card border border-primary shadow h-100">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 text-white">#<?= $nomor++ ?></h6>
                        <small>Guru: <?= htmlspecialchars($info['nama_guru']) ?>
                            (<?= htmlspecialchars($info['nip_guru']) ?>)</small>
                    </div>
                    <span class="badge bg-light text-dark">
                        <?= htmlspecialchars($info['nama_kelas']) ?>
                    </span>
                </div>

                <div class="card-body">
                    <p><strong>Waktu Mulai:</strong> <?= $formatted_waktu ?> WIB</p>
                    <p><strong>Waktu Selesai:</strong> <?= $formatted_waktu_akhir ?> WIB</p>
                    <hr>

                    <strong>Rekap Absensi:</strong>
                    <div class="mt-2 mb-3">
                        <span class="badge bg-success pointer" onclick="filterDetail('<?= $detail_id ?>','Hadir')">
                            Hadir: <?= $count['Hadir'] ?>
                        </span>
                        <span class="badge bg-warning text-dark pointer" onclick="filterDetail('<?= $detail_id ?>','Izin')">
                            Izin: <?= $count['Izin'] ?>
                        </span>
                        <span class="badge bg-info text-dark pointer" onclick="filterDetail('<?= $detail_id ?>','Sakit')">
                            Sakit: <?= $count['Sakit'] ?>
                        </span>
                        <span class="badge bg-danger pointer" onclick="filterDetail('<?= $detail_id ?>','Alpha')">
                            Alpha: <?= $count['Alpha'] ?>
                        </span>
                        <span class="badge bg-secondary pointer" onclick="filterDetail('<?= $detail_id ?>','Semua')">
                            Semua
                        </span>
                    </div>

                    <button class="btn btn-outline-primary btn-sm mb-3" type="button"
                        onclick="toggleDetail('<?= $detail_id ?>')">
                        <i class="fas fa-eye"></i> Lihat Detail
                    </button>

                    <div id="<?= $detail_id ?>" class="table-responsive mt-2" style="display: none;">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($siswa_list as $siswa): ?>
                                    <tr data-keterangan="<?= htmlspecialchars($siswa['keterangan']) ?>">
                                        <td><?= htmlspecialchars($siswa['nis']) ?></td>
                                        <td><?= htmlspecialchars($siswa['nama']) ?></td>
                                        <td>
                                            <?php
                                            $badge = match ($siswa['keterangan']) {
                                                'Hadir' => 'success',
                                                'Sakit' => 'info',
                                                'Izin' => 'warning',
                                                'Alpha' => 'danger',
                                                default => 'secondary',
                                            };
                                            ?>
                                            <span class="badge bg-<?= $badge ?>">
                                                <?= htmlspecialchars($siswa['keterangan']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button class="btn btn-sm btn-warning"
                            onclick="openEditModal('<?= $info['waktu'] ?>','<?= $info['waktu_berakhir_mengajar'] ?>','<?= $info['id_absensi'] ?>')">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="hapus('<?= $info['id_absensi'] ?>')">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>

                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>