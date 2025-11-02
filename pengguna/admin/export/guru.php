<?php
include '../../../keamanan/koneksi.php';

// Tangkap id_kir dari URL
$id = $_GET['id'] ?? 0;
$query = mysqli_query($koneksi, "SELECT * FROM kir WHERE id_kir = '$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Label Inventarisasi</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .inventaris-box {
            border: 2px solid #000;
            padding: 10px;
            width: 400px;
            text-align: center;
            margin: auto;
            font-family: Arial, sans-serif;
        }

        .inventaris-header {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .inventaris-table {
            width: 100%;
            border-collapse: collapse;
        }

        .inventaris-table th,
        .inventaris-table td {
            border: 2px solid #000;
            padding: 8px;
            text-align: center;
        }

        .inventaris-logo {
            position: absolute;
            left: 20px;
            top: 20px;
            width: 50px;
        }
    </style>
</head>

<body>
    <div id="pdfContent" class="inventaris-box position-relative">
        <!-- Logo -->
        <img src="../../../assets/img/logo.png" alt="Logo" class="inventaris-logo">

        <!-- Judul -->
        <div class="inventaris-header">INVENTARISASI<br>BMD</div>

        <!-- Tabel -->
        <table class="inventaris-table">
            <tr>
                <th>NO. REGISTER</th>
                <th>TAHUN</th>
            </tr>
            <tr>
                <td><?= htmlspecialchars($data['nomor_register']); ?></td>
                <td><?= htmlspecialchars($data['tahun_pembelian']); ?></td>
            </tr>
        </table>
    </div>

    <div class="text-center mt-3">
        <button id="downloadPDF" class="btn btn-primary">Download PDF</button>
    </div>

    <!-- html2pdf -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <script>
        document.getElementById("downloadPDF").addEventListener("click", function() {
            const element = document.getElementById("pdfContent");
            const opt = {
                margin: 0.5,
                filename: "Label_Inventarisasi.pdf",
                image: {
                    type: "jpeg",
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2
                },
                jsPDF: {
                    unit: "cm",
                    format: "a4",
                    orientation: "portrait"
                }
            };
            html2pdf().from(element).set(opt).save();
        });
    </script>
</body>

</html>