<div class="col-12" id="load_data">
    <?php
    include '../../../../keamanan/koneksi.php';

    // Ambil id_kelas dan id_mapel dari URL
    $id_kelas = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : 0;
    // $id_mapel = isset($_GET['id_mapel']) ? intval($_GET['id_mapel']) : 0;

    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 100;
    $offset = ($page - 1) * $limit;

    // Ambil data nilai dengan filter kelas dan mapel
    $query = "
                                                                SELECT n.id_nilai, s.id_siswa, s.semester, s.nama_lengkap, s.nis, k.nama_kelas,
                                                                    m.id_mapel, m.nama_mapel, 
                                                                    n.nilai_harian, n.nilai_tugas, n.nilai_uts, n.nilai_akhir, n.nilai_rata_rata, n.grade
                                                                FROM nilai n
                                                                JOIN siswa s ON n.id_siswa = s.id_siswa
                                                                JOIN kelas k ON s.id_kelas = k.id_kelas
                                                                JOIN mapel m ON n.id_mapel = m.id_mapel
                                                                WHERE s.id_kelas = ? AND n.id_mapel = ? 
                                                                    AND (s.nama_lengkap LIKE ? OR s.nis LIKE ? OR m.nama_mapel LIKE ?)
                                                                LIMIT ?, ?
                                                            ";

    $stmt = $koneksi->prepare($query);
    $search_param = '%' . $search . '%';
    $stmt->bind_param("iisssii", $id_kelas, $id_mapel, $search_param, $search_param, $search_param, $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    // Hitung total data untuk pagination
    $total_query = "
                                                                SELECT COUNT(*) as total 
                                                                FROM nilai n
                                                                JOIN siswa s ON n.id_siswa = s.id_siswa
                                                                JOIN mapel m ON n.id_mapel = m.id_mapel
                                                                WHERE s.id_kelas = ? AND n.id_mapel = ? 
                                                                    AND (s.nama_lengkap LIKE ? OR s.nis LIKE ? OR m.nama_mapel LIKE ?)
                                                            ";

    $stmt_total = $koneksi->prepare($total_query);
    $stmt_total->bind_param("iisss", $id_kelas, $id_mapel, $search_param, $search_param, $search_param);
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
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    No</th>
                                <th
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Nama Siswa</th>
                                <th
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Kelas</th>
                                <th
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Semester</th>
                                <th
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    NIS</th>
                                <th
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Nama Mapel</th>
                                <th
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Nilai Harian</th>
                                <th
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Nilai Tugas</th>
                                <th
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Nilai UTS</th>
                                <th
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Nilai Akhir</th>
                                <th
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Nilai Rata-rata</th>
                                <th
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Grade</th>
                                <th
                                    class="text-center text-uppercase text-dark text-xl font-weight-bolder opacity-7">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = $offset + 1;
                            while ($row = $result->fetch_assoc()) :
                            ?>
                                <tr>
                                    <td class="align-middle text-center text-xl "><?php echo $nomor++; ?></td>
                                    <td class="align-middle text-center text-xl ">
                                        <?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td class="align-middle text-center text-xl ">
                                        <?php echo htmlspecialchars($row['nama_kelas']); ?></td>
                                    <td class="align-middle text-center text-xl ">
                                        <?php echo htmlspecialchars($row['semester']); ?></td>
                                    <td class="align-middle text-center text-xl ">
                                        <?php echo htmlspecialchars($row['nis']); ?></td>
                                    <td class="align-middle text-center text-xl ">
                                        <?php echo htmlspecialchars($row['nama_mapel']); ?></td>
                                    <td class="align-middle text-center text-xl ">
                                        <?php echo $row['nilai_harian']; ?>
                                    </td>
                                    <td class="align-middle text-center text-xl ">
                                        <?php echo $row['nilai_tugas']; ?></td>
                                    <td class="align-middle text-center text-xl ">
                                        <?php echo $row['nilai_uts']; ?></td>
                                    <td class="align-middle text-center text-xl ">
                                        <?php echo $row['nilai_akhir']; ?></td>
                                    <td class="align-middle text-center text-xl ">
                                        <?php echo $row['nilai_rata_rata']; ?>
                                    </td>
                                    <td class="align-middle text-center text-xl "><?php echo $row['grade']; ?>
                                    </td>
                                    <td class="align-middle text-center text-xl ">
                                        <button class="btn btn-primary btn-sm"
                                            onclick="openEditModal('<?php echo $row['id_nilai']; ?>', '<?php echo $row['id_siswa']; ?>', '<?php echo $row['id_mapel']; ?>', '<?php echo $row['nilai_harian']; ?>', '<?php echo $row['nilai_tugas']; ?>', '<?php echo $row['nilai_uts']; ?>', '<?php echo $row['nilai_akhir']; ?>', '<?php echo $row['nilai_rata_rata']; ?>', '<?php echo $row['grade']; ?>')">Edit</button>
                                        <button class="btn btn-danger btn-sm"
                                            onclick="hapus('<?php echo $row['id_nilai']; ?>')">Hapus</button>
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