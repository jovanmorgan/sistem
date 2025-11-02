 <div class="col-12" id="load_data">
     <?php
        include '../../../../keamanan/koneksi.php';

        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        // Query untuk mendapatkan data kelas dengan pencarian dan pagination
        $query = "
        SELECT id_kelas, nama_kelas 
        FROM kelas 
        WHERE nama_kelas LIKE ? 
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
        FROM kelas 
        WHERE nama_kelas LIKE ?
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
                                 <th
                                     class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                     Nomor</th>
                                 <th
                                     class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                     ID Kelas</th>
                                 <th
                                     class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                     Nama Kelas</th>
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
                                             class="text-secondary text-xs font-weight-bold"><?php echo htmlspecialchars($row['id_kelas']); ?></span>
                                     </td>
                                     <td class="align-middle text-center">
                                         <span
                                             class="text-secondary text-xs font-weight-bold"><?php echo htmlspecialchars($row['nama_kelas']); ?></span>
                                     </td>
                                     <td class="align-middle text-center">
                                         <button class="btn btn-primary btn-sm mt-3"
                                             onclick="openEditModal('<?php echo $row['id_kelas']; ?>', '<?php echo $row['nama_kelas']; ?>')">Edit</button>
                                         <button class="btn btn-danger btn-sm mt-3"
                                             onclick="hapus('<?php echo $row['id_kelas']; ?>')">Hapus</button>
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