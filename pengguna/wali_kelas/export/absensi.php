<?php include '../fitur/nama_halaman.php'; ?>
<?php
include '../../../keamanan/koneksi.php';

// Ambil data kepala sekolah
$query_kepala = mysqli_query($koneksi, "SELECT * FROM kepala_sekolah ORDER BY id_kepala_sekolah ASC LIMIT 1");
$data_kepala = mysqli_fetch_assoc($query_kepala);
$nama_kepala = $data_kepala['nama_lengkap'] ?? 'Kepala Sekolah SDN Inpres Nunbaun';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Identitas Siswa</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            margin: 40px;
            background-color: #f8f9fa;
        }

        .border-utama {
            background: #fff;
            border: 2px solid #000;
            padding: 40px;
            border-radius: 6px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
        }

        /* HEADER / KOP SURAT */
        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        .kop-surat .logo {
            width: 90px;
            height: 90px;
            margin-right: 15px;
        }

        .kop-surat .kop-text {
            flex: 1;
            text-align: center;
        }

        .kop-surat .kop-text h2 {
            margin: 0;
            font-size: 18pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .kop-surat .kop-text h3 {
            margin: 2px 0;
            font-size: 13pt;
            font-weight: bold;
        }

        .kop-surat .kop-text p {
            margin: 0;
            font-size: 10pt;
            line-height: 1.4;
        }

        /* JUDUL LAPORAN */
        .judul-tabel {
            text-align: center;
            font-weight: bold;
            font-size: 14pt;
            margin: 15px 0 20px;
            text-transform: uppercase;
            color: #212529;
            letter-spacing: 1px;
        }

        /* TABEL DATA */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11pt;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 7px 6px;
            vertical-align: middle;
        }

        th {
            background: linear-gradient(to bottom, #f0f0f0, #e0e0e0);
            font-weight: bold;
        }

        tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        tr:hover td {
            background-color: #eaf3ff;
            transition: 0.3s;
        }

        /* TANDA TANGAN */
        .ttd {
            margin-top: 50px;
            text-align: right;
            font-size: 11pt;
            line-height: 1.5;
        }

        .ttd p {
            margin: 2px 0;
        }

        .nama-kepala {
            margin-top: 50px;
            text-decoration: underline;
            font-weight: bold;
        }

        /* Tombol Download */
        .download-btn {
            margin-top: 25px;
            text-align: center;
        }

        .download-btn button {
            background: #007bff;
            color: #fff;
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            font-size: 13pt;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .download-btn button:hover {
            background: #0056b3;
            transform: scale(1.05);
        }
    </style>
</head>

<body>

    <div class="border-utama" id="pdfContent">
        <!-- KOP SURAT -->
        <div class="kop-surat">
            <img src="../../../assets/img/smp/lg1.png" alt="Logo Sekolah" class="logo">
            <div class="kop-text">
                <h2>AKADEMIK SMP ANGKASA LANUD ELTARI PENFUI KUPANG NTT</h2>
                <h3>Tahun Pelajaran 2025 / 2026</h3>
                <p>Jl. Adisucipto, Komplek Lanud Eltari Kupang, Penfui, Kec. Maulafa, Kota Kupang, NTT</p>
                <p>Telp. (0380) 881664</p>
            </div>
        </div>

        <!-- Judul -->
        <h4 class="judul-tabel">LAPORAN ABSENSI</h4>

        <!-- TABEL DATA -->
        <table>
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
                </tr>
            </thead>
            <tbody id="load_data">
                <?php
                $id_kelas = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : 1;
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
WHERE (s.nama_lengkap LIKE ?) AND a.id_kelas = $id_kelas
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
                        <td class="text-center"><span class="text-xs"><?php echo htmlspecialchars($row['waktu']); ?></span>
                        </td>
                        <td class="text-center"><span
                                class="text-xs"><?php echo htmlspecialchars($row['tahun_ajaran']); ?></span>
                        </td>
                        <td class="text-center"><span
                                class="text-xs"><?php echo htmlspecialchars($row['keterangan']); ?></span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- TANDA TANGAN -->
        <div class="ttd">
            <p>Kupang, … / … / 2025</p>
            <p>Mengetahui,</p>
            <p><strong>Kepala Sekolah SMP Angkasa Kupang</strong></p>
            <div class="nama-kepala"><?php echo $nama_kepala; ?></div>
        </div>
    </div>

    <!-- Tombol Download -->
    <div class="download-btn">
        <button id="downloadPDF">Download PDF</button>
    </div>

    <!-- Script HTML2PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <?php include '../fitur/js_export.php'; ?>

</body>

</html>