   <div class="col-12" id="load_data">
       <?php
        include '../../../../keamanan/koneksi.php';

        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $id_kelas = isset($_GET['id_kelas']) ? (int)$_GET['id_kelas'] : 0;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 100;
        $offset = ($page - 1) * $limit;

        // Query untuk mendapatkan data siswa berdasarkan id_kelas dan pencarian
        $query = "
    SELECT s.id_siswa, s.nis, s.username, s.password, s.nama_lengkap, s.fp, s.id_kelas, k.nama_kelas, 
           s.tempat_lahir, s.tanggal_lahir, s.agama, s.jenis_kelamin, s.alamat_siswa 
    FROM siswa s
    JOIN kelas k ON s.id_kelas = k.id_kelas
    WHERE s.id_kelas = ? AND (
        s.nis LIKE ? OR 
        s.username LIKE ? OR 
        s.nama_lengkap LIKE ? OR 
        k.nama_kelas LIKE ?
    )
    LIMIT ?, ?
";

        $stmt = $koneksi->prepare($query);
        $search_param = '%' . $search . '%';
        $stmt->bind_param("issssii", $id_kelas, $search_param, $search_param, $search_param, $search_param, $offset, $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        // Hitung total data untuk pagination
        $total_query = "
    SELECT COUNT(*) as total 
    FROM siswa s
    JOIN kelas k ON s.id_kelas = k.id_kelas
    WHERE s.id_kelas = ? AND (
        s.nis LIKE ? OR 
        s.username LIKE ? OR 
        s.nama_lengkap LIKE ? OR 
        k.nama_kelas LIKE ?
    )
";

        $stmt_total = $koneksi->prepare($total_query);
        $stmt_total->bind_param("issss", $id_kelas, $search_param, $search_param, $search_param, $search_param);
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
                               <th
                                   class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                   Nomor</th>
                               <th
                                   class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                   NIS</th>
                               <th
                                   class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                   Nama Lengkap</th>
                               <th
                                   class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                   Username</th>
                               <th
                                   class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                   Password</th>
                               <th
                                   class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                   Kelas</th>
                               <th
                                   class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                   Tempat Lahir</th>
                               <th
                                   class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                   Tanggal Lahir</th>
                               <th
                                   class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                   Agama</th>
                               <th
                                   class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                   Jenis Kelamin</th>
                               <th
                                   class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                   Alamat</th>
                               <th
                                   class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                   Aksi</th>
                           </tr>
                       </thead>
                       <tbody>
                           <?php
                                $nomor = $offset + 1;
                                while ($row = $result->fetch_assoc()) :
                                ?>
                           <tr>
                               <td class="align-middle text-center">
                                   <span class="text-secondary text-xs font-weight-bold"><?php echo $nomor++; ?></span>
                               </td>
                               <td class="align-middle text-center">
                                   <span
                                       class="text-secondary text-xs font-weight-bold"><?php echo htmlspecialchars($row['nis']); ?></span>
                               </td>
                               <td class="align-middle text-center">
                                   <span
                                       class="text-secondary text-xs font-weight-bold"><?php echo htmlspecialchars($row['nama_lengkap']); ?></span>
                               </td>
                               <td class="text-center"><?= htmlspecialchars($row['username']); ?></td>
                               <td class="text-center">
                                   <span class="password-mask" id="passmask-<?= $row['id_siswa']; ?>">
                                       <?= str_repeat('•', strlen($row['password'])); ?>
                                   </span>
                                   <span class="real-password d-none" id="passtext-<?= $row['id_siswa']; ?>">
                                       <?= htmlspecialchars($row['password']); ?>
                                   </span>
                                   <button class="btn btn-link text-xs p-0"
                                       onclick="togglePassword('<?= $row['id_siswa']; ?>')">👁️</button>
                               </td>
                               <td class="align-middle text-center">
                                   <span
                                       class="text-secondary text-xs font-weight-bold"><?php echo htmlspecialchars($row['nama_kelas']); ?></span>
                               </td>
                               <td class="align-middle text-center">
                                   <span
                                       class="text-secondary text-xs font-weight-bold"><?php echo htmlspecialchars($row['tempat_lahir']); ?></span>
                               </td>
                               <td class="align-middle text-center">
                                   <span
                                       class="text-secondary text-xs font-weight-bold"><?php echo htmlspecialchars($row['tanggal_lahir']); ?></span>
                               </td>
                               <td class="align-middle text-center">
                                   <span
                                       class="text-secondary text-xs font-weight-bold"><?php echo htmlspecialchars($row['agama']); ?></span>
                               </td>
                               <td class="align-middle text-center">
                                   <span
                                       class="text-secondary text-xs font-weight-bold"><?php echo htmlspecialchars($row['jenis_kelamin']); ?></span>
                               </td>
                               <td class="align-middle text-center">
                                   <span
                                       class="text-secondary text-xs font-weight-bold"><?php echo htmlspecialchars($row['alamat_siswa']); ?></span>
                               </td>
                               <td class="align-middle text-center">
                                   <button class="btn btn-primary btn-sm mt-3" onclick="openEditModal(
                                            '<?php echo $row['id_siswa']; ?>', 
                                            '<?php echo $row['nis']; ?>', 
                                            '<?php echo $row['username']; ?>', 
                                            '<?php echo $row['password']; ?>',
                                            '<?php echo $row['id_kelas']; ?>', 
                                            '<?php echo $row['tempat_lahir']; ?>', 
                                            '<?php echo $row['tanggal_lahir']; ?>', 
                                            '<?php echo $row['agama']; ?>', 
                                            '<?php echo $row['jenis_kelamin']; ?>', 
                                            '<?php echo $row['alamat_siswa']; ?>', 
                                            '<?php echo $row['nama_lengkap']; ?>'
                                        )">
                                       Edit
                                   </button>
                                   <button class="btn btn-danger btn-sm mt-3"
                                       onclick="hapus('<?php echo $row['id_siswa']; ?>')">Hapus</button>
                               </td>
                           </tr>
                           <?php endwhile; ?>
                       </tbody>
                   </table>
                   <?php else: ?>
                   <p class="text-center mt-4">Data tidak ditemukan 🗂️.</p>
                   <?php endif; ?>
               </div>
           </div>
       </div>
   </div>