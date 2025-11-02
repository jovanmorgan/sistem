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
        <h4 class="judul-tabel">LAPORAN IDENTITAS SISWA</h4>

        <!-- TABEL DATA -->
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Lengkap</th>
                    <th>Kelas</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Agama</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $id_kelas = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : 1;
                $query = "
                    SELECT s.id_siswa, s.nis, s.nama_lengkap, k.nama_kelas, s.tempat_lahir, s.tanggal_lahir, 
                           s.agama, s.jenis_kelamin, s.alamat_siswa
                    FROM siswa s
                    JOIN kelas k ON s.id_kelas = k.id_kelas
                    WHERE s.id_kelas = $id_kelas
                ";
                $result = mysqli_query($koneksi, $query);
                $no = 1;
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                            <td>{$no}</td>
                            <td>{$row['nis']}</td>
                            <td>{$row['nama_lengkap']}</td>
                            <td>{$row['nama_kelas']}</td>
                            <td>{$row['tempat_lahir']}</td>
                            <td>{$row['tanggal_lahir']}</td>
                            <td>{$row['agama']}</td>
                            <td>{$row['jenis_kelamin']}</td>
                            <td>{$row['alamat_siswa']}</td>
                        </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='9'>Tidak ada data siswa untuk kelas ini.</td></tr>";
                }
                ?>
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