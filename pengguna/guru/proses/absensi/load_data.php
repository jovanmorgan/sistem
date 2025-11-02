<?php
include '../../../../keamanan/koneksi.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$id_kelas = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : 0;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 100;
$offset = ($page - 1) * $limit;

// Cek total data untuk pagination
$count_query = "
    SELECT COUNT(DISTINCT a.waktu) as total 
    FROM absensi a
    LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
    WHERE a.id_guru = ? AND s.nama_lengkap LIKE ? AND a.id_kelas = ?
";
$stmt_count = $koneksi->prepare($count_query);
$search_param = '%' . $search . '%';
$stmt_count->bind_param("isi", $id_guru, $search_param, $id_kelas);
$stmt_count->execute();
$count_result = $stmt_count->get_result()->fetch_assoc();
$total_records = $count_result['total'];
$total_pages = ceil($total_records / $limit);

// Ambil data absensi berdasarkan guru dan kelas
$query = "
    SELECT 
        a.id_absensi,
        a.waktu,
        a.waktu_berakhir_mengajar,
        a.tahun_ajaran,
        a.keterangan,
        s.nis AS nis_siswa,
        s.nama_lengkap AS nama_siswa,
        g.nip AS nip_guru,
        g.nama_lengkap AS nama_guru,
        k.nama_kelas
    FROM absensi a
    LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
    LEFT JOIN guru g ON a.id_guru = g.id_guru
    LEFT JOIN kelas k ON a.id_kelas = k.id_kelas
    WHERE a.id_guru = ? AND s.nama_lengkap LIKE ? AND a.id_kelas = ?
    ORDER BY a.waktu DESC
    LIMIT ?, ?
";

$stmt = $koneksi->prepare($query);
$stmt->bind_param("isiii", $id_guru, $search_param, $id_kelas, $offset, $limit);
$stmt->execute();
$result = $stmt->get_result();

// Grouping absensi
$absensi_grouped = [];
while ($row = $result->fetch_assoc()) {
    $key = $row['waktu'] . '|' . $row['waktu_berakhir_mengajar'];
    if (!isset($absensi_grouped[$key])) {
        $absensi_grouped[$key] = [
            'info' => $row,
            'siswa' => []
        ];
    }
    $absensi_grouped[$key]['siswa'][] = [
        'nis' => $row['nis_siswa'],
        'nama' => $row['nama_siswa']
    ];
}

// Hari dan bulan Indonesia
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

        $date = new DateTime($info['waktu']);
        $formatted_waktu = strtr($date->format('l, j F Y H:i'), $hari);
        $formatted_waktu = strtr($formatted_waktu, $bulan);

        $date_akhir = new DateTime($info['waktu_berakhir_mengajar']);
        $formatted_waktu_akhir = strtr($date_akhir->format('l, j F Y H:i'), $hari);
        $formatted_waktu_akhir = strtr($formatted_waktu_akhir, $bulan);
    ?>
        <div class="col-md-6 col-lg-6 mb-4">
            <div class="card border border-primary shadow h-100">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">#<?= $nomor++ ?> - Kelas <?= htmlspecialchars($info['nama_kelas']) ?></h6>
                        <small><?= htmlspecialchars($info['nama_guru']) ?>
                            (<?= htmlspecialchars($info['nip_guru']) ?>)</small>
                    </div>
                    <span class="badge bg-light text-dark"><?= htmlspecialchars($info['tahun_ajaran']) ?></span>
                </div>
                <div class="card-body">
                    <p><strong>Waktu Mulai:</strong> <?= $formatted_waktu ?> WIB</p>
                    <p><strong>Waktu Selesai:</strong> <?= $formatted_waktu_akhir ?> WIB</p>
                    <p><strong>Keterangan:</strong> <?= htmlspecialchars($info['keterangan']) ?></p>
                    <hr>
                    <strong>Daftar Siswa Hadir:</strong>
                    <ul class="mb-3" style="padding-left: 20px;">
                        <?php foreach ($siswa_list as $siswa): ?>
                            <li><?= htmlspecialchars($siswa['nis']) ?> - <?= htmlspecialchars($siswa['nama']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="d-flex justify-content-end gap-2">
                        <button class="btn btn-sm btn-warning"
                            onclick="openEditModal('<?= $info['waktu'] ?>', '<?= $info['waktu_berakhir_mengajar'] ?>', '<?= $id_kelas ?>', '<?= $info['id_absensi'] ?>')">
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

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
    <nav>
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link"
                        href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&id_kelas=<?= $id_kelas ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>