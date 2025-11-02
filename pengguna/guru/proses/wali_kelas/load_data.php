 <div class="col-12" id="load_data">

     <?php
        include '../../../../keamanan/koneksi.php';

        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        // Query untuk mendapatkan data guru dengan username
        $query = "
        SELECT g.id_guru, g.nama_lengkap, g.nip, g.username, g.password, g.fp, m.id_mapel, m.nama_mapel 
        FROM guru g
        JOIN mapel m ON g.id_mapel = m.id_mapel
        WHERE g.nama_lengkap LIKE ? OR g.nip LIKE ? OR g.username LIKE ? OR m.nama_mapel LIKE ? 
        LIMIT ?, ?
    ";
        $stmt = $koneksi->prepare($query);
        $search_param = '%' . $search . '%';
        $stmt->bind_param("ssssii", $search_param, $search_param, $search_param, $search_param, $offset, $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        // Hitung total halaman
        $total_query = "
        SELECT COUNT(*) as total 
        FROM guru g
        JOIN mapel m ON g.id_mapel = m.id_mapel
        WHERE g.nama_lengkap LIKE ? OR g.nip LIKE ? OR g.username LIKE ? OR m.nama_mapel LIKE ?
    ";
        $stmt_total = $koneksi->prepare($total_query);
        $stmt_total->bind_param("ssss", $search_param, $search_param, $search_param, $search_param);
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
                                     Nama Lengkap</th>
                                 <th
                                     class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                     NIP</th>
                                 <th
                                     class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                     Username</th>
                                 <th
                                     class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                     Password</th>
                                 <th
                                     class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                     Mata Pelajaran</th>
                                 <th
                                     class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                     Foto Profil</th>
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
                                             class="text-secondary text-xs font-weight-bold"><?php echo htmlspecialchars($row['nama_lengkap']); ?></span>
                                     </td>
                                     <td class="align-middle text-center">
                                         <span class="badge badge-sm" data-bs-toggle="tooltip"
                                             data-bs-placement="top" title="Klik untuk menyalin" style="cursor: pointer;"
                                             onclick="copyToClipboard('<?php echo htmlspecialchars($row['nip']); ?>', this)">
                                             <?php echo htmlspecialchars($row['nip']); ?>
                                         </span>
                                     </td>
                                     <td class="align-middle text-center">
                                         <span class="badge badge-sm" data-bs-toggle="tooltip"
                                             data-bs-placement="top" title="Klik untuk menyalin" style="cursor: pointer;"
                                             onclick="copyToClipboard('<?php echo htmlspecialchars($row['username']); ?>', this)">
                                             <?php echo htmlspecialchars($row['username']); ?>
                                         </span>
                                     </td>
                                     <td class="align-middle text-center">
                                         <span class="badge badge-sm" data-bs-toggle="tooltip"
                                             data-bs-placement="top" title="Klik untuk menyalin" style="cursor: pointer;"
                                             onclick="copyToClipboard('<?php echo htmlspecialchars($row['password']); ?>', this)">
                                             <?php echo htmlspecialchars($row['password']); ?>
                                         </span>
                                     </td>
                                     <td class="align-middle text-center">
                                         <span
                                             class="text-secondary text-xs font-weight-bold"><?php echo htmlspecialchars($row['nama_mapel']); ?></span>
                                     </td>
                                     <td class="align-middle text-center">
                                         <?php if (!empty($row['fp'])): ?>
                                             <a href="../../assets/img/fp/<?php echo $row['fp']; ?>" target="_blank"
                                                 class="text-secondary text-xs">
                                                 <img src="../../assets/img/fp/<?php echo htmlspecialchars($row['fp']); ?>"
                                                     alt="Foto Profil" width="50" height="50" class="rounded-circle">
                                             </a>
                                         <?php else: ?>
                                             <span class="text-secondary text-xs">Tidak ada foto</span>
                                         <?php endif; ?>
                                     </td>
                                     <td class="align-middle text-center">
                                         <button class="btn btn-primary btn-sm mt-3"
                                             onclick="openEditModal('<?php echo $row['id_guru']; ?>', '<?php echo $row['nama_lengkap']; ?>', '<?php echo $row['nip']; ?>', '<?php echo $row['username']; ?>', '<?php echo $row['password']; ?>', '<?php echo $row['id_mapel']; ?>', '<?php echo $row['fp']; ?>')">
                                             Edit
                                         </button>
                                         <button class="btn btn-danger btn-sm mt-3"
                                             onclick="hapus('<?php echo $row['id_guru']; ?>')">Hapus</button>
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