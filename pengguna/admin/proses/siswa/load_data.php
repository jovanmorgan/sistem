     <div class="col-12" id="load_data">
         <?php
            include '../../../../keamanan/koneksi.php';

            $search   = $_GET['search'] ?? '';
            $id_kelas = isset($_GET['id_kelas']) ? (int)$_GET['id_kelas'] : 0;
            $page     = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit    = 100;
            $offset   = ($page - 1) * $limit;

            $search_param = "%$search%";

            /* ======================================================
   QUERY SISWA (TETAP MUNCUL WALAU BELUM ADA KELAS)
====================================================== */
            $query = "
SELECT 
    s.id_siswa,
    s.nis,
    s.nama_lengkap,
    s.username,
    s.password,
    s.tempat_lahir,
    s.tanggal_lahir,
    s.agama,
    s.jenis_kelamin,
    s.alamat_siswa,

    sk.id_siswa_kelas,
    sk.semester,
    sk.tahun_ajaran,
    sk.status,

    k.id_kelas,
    k.nama_kelas

FROM siswa s
LEFT JOIN siswa_kelas sk 
    ON s.id_siswa = sk.id_siswa 
    AND sk.status = 'aktif'
LEFT JOIN kelas k 
    ON sk.id_kelas = k.id_kelas

WHERE 
    (
        ? = 0 
        OR sk.id_kelas = ? 
        OR sk.id_kelas IS NULL
    )
    AND (
        s.nis LIKE ? OR
        s.username LIKE ? OR
        s.nama_lengkap LIKE ? OR
        IFNULL(k.nama_kelas,'') LIKE ?
    )
LIMIT ?, ?
";

            $stmt = $koneksi->prepare($query);
            $stmt->bind_param(
                "iissssii",
                $id_kelas,
                $id_kelas,
                $search_param,
                $search_param,
                $search_param,
                $search_param,
                $offset,
                $limit
            );
            $stmt->execute();
            $result = $stmt->get_result();

            /* ======================================================
   TOTAL DATA (UNTUK PAGINATION)
====================================================== */
            $total_query = "
SELECT COUNT(*) AS total
FROM siswa s
LEFT JOIN siswa_kelas sk 
    ON s.id_siswa = sk.id_siswa 
    AND sk.status = 'aktif'
LEFT JOIN kelas k 
    ON sk.id_kelas = k.id_kelas
WHERE 
    (
        ? = 0 
        OR sk.id_kelas = ? 
        OR sk.id_kelas IS NULL
    )
    AND (
        s.nis LIKE ? OR
        s.username LIKE ? OR
        s.nama_lengkap LIKE ? OR
        IFNULL(k.nama_kelas,'') LIKE ?
    )
";

            $stmt_total = $koneksi->prepare($total_query);
            $stmt_total->bind_param(
                "iissss",
                $id_kelas,
                $id_kelas,
                $search_param,
                $search_param,
                $search_param,
                $search_param
            );
            $stmt_total->execute();
            $total_row  = $stmt_total->get_result()->fetch_assoc();
            $total_pages = ceil($total_row['total'] / $limit);
            ?>

         <div class="card mb-4">
             <div class="card-body px-0 pt-0 pb-2">
                 <div class="table-responsive p-0">

                     <?php if ($result->num_rows > 0): ?>
                         <table class="table align-items-center mb-0">
                             <thead>
                                 <tr>
                                     <th class="text-center">No</th>
                                     <th class="text-center">NIS</th>
                                     <th class="text-center">Nama</th>
                                     <th class="text-center">Semester</th>
                                     <th class="text-center">Username</th>
                                     <th class="text-center">Password</th>
                                     <th class="text-center">Kelas</th>
                                     <th class="text-center">TTL</th>
                                     <th class="text-center">Agama</th>
                                     <th class="text-center">JK</th>
                                     <th class="text-center">Alamat</th>
                                     <th class="text-center">Aksi</th>
                                 </tr>
                             </thead>

                             <tbody>
                                 <?php
                                    $nomor = $offset + 1;
                                    while ($row = $result->fetch_assoc()):
                                    ?>
                                     <tr>
                                         <td class="text-center"><?= $nomor++; ?></td>
                                         <td class="text-center"><?= htmlspecialchars($row['nis']); ?></td>
                                         <td class="text-center"><?= htmlspecialchars($row['nama_lengkap']); ?></td>

                                         <td class="text-center">
                                             <?= $row['semester'] ?? '-' ?>
                                         </td>

                                         <td class="text-center"><?= htmlspecialchars($row['username']); ?></td>

                                         <td class="text-center">
                                             <?= str_repeat('•', strlen($row['password'])); ?>
                                         </td>

                                         <!-- KELAS -->
                                         <td class="text-center">
                                             <?php if ($row['id_siswa_kelas'] === null): ?>
                                                 <span class="badge bg-warning text-dark">
                                                     Belum Ada Kelas
                                                 </span>
                                             <?php else: ?>
                                                 <?= htmlspecialchars($row['nama_kelas']); ?>
                                             <?php endif; ?>
                                         </td>

                                         <td class="text-center">
                                             <?= htmlspecialchars($row['tempat_lahir']); ?>,
                                             <?= htmlspecialchars($row['tanggal_lahir']); ?>
                                         </td>

                                         <td class="text-center"><?= htmlspecialchars($row['agama']); ?></td>
                                         <td class="text-center"><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
                                         <td class="text-center"><?= htmlspecialchars($row['alamat_siswa']); ?></td>

                                         <!-- AKSI -->
                                         <td class="text-center">

                                             <?php if ($row['id_siswa_kelas'] === null): ?>
                                                 <button class="btn btn-warning btn-sm"
                                                     onclick="openUpdateKelasModal('<?= $row['id_siswa']; ?>')">
                                                     Tambah Kelas
                                                 </button>
                                             <?php else: ?>
                                                 <!-- SISWA SUDAH PUNYA KELAS -->
                                                 <button class="btn btn-primary btn-sm" onclick="openUpdateKelasModal(
                '<?= $row['id_siswa']; ?>',
                '<?= $row['id_siswa_kelas']; ?>',
                '<?= $row['id_kelas']; ?>',
                '<?= $row['semester']; ?>',
                '<?= $row['tahun_ajaran']; ?>'
            )">
                                                     Update Kelas
                                                 </button>
                                                 <button class="btn btn-primary btn-sm" onclick="openEditModal(
                            '<?= $row['id_siswa']; ?>',
                            '<?= $row['id_siswa_kelas']; ?>',
                            '<?= $row['id_kelas']; ?>',
                            '<?= $row['semester']; ?>',
                            '<?= $row['tahun_ajaran']; ?>'
                        )">
                                                     Edit
                                                 </button>
                                             <?php endif; ?>

                                             <button class="btn btn-danger btn-sm" onclick="hapus('<?= $row['id_siswa']; ?>')">
                                                 Hapus
                                             </button>
                                         </td>
                                     </tr>
                                 <?php endwhile; ?>
                             </tbody>
                         </table>

                     <?php else: ?>
                         <p class="text-center mt-4">Data tidak ditemukan 🗂️</p>
                     <?php endif; ?>

                 </div>
             </div>
         </div>

     </div>