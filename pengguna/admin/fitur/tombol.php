<!-- Tombol Tambah dan Ekspor -->
<?php if ($current_page !== 'kepala_sekolah' && $current_page !== 'nilai' && $current_page !== 'pengumuman') : ?>
    <div class="d-flex justify-content-center mt-3">
        <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
            <i class="fas fa-plus"></i> Tambah Data
        </button>

        <?php if (
            $current_page !== 'kepala_sekolah' &&
            $current_page !== 'guru' &&
            $current_page !== 'wali_kelas' &&
            $current_page !== 'kelas' &&
            $current_page !== 'mapel' &&
            $current_page !== 'jadwal_kbm' &&
            $current_page !== 'pengumuman'
        ) : ?>
            <button type="button" class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#FilterModal">
                <i class="fas fa-file-export"></i> Export Data
            </button>
        <?php elseif ($current_page === '') : ?>
            <a href="export/<?= htmlspecialchars($current_page) ?>" target="_blank" class="btn btn-secondary mb-3">
                <i class="fas fa-file-export"></i> Export Data
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Modal Export Data (tidak tampil di halaman pengumuman, absensi, nilai) -->
<?php if ($current_page !== 'pengumuman') : ?>
    <div class="modal fade" id="FilterModal" tabindex="-1" aria-labelledby="filterDataModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cetak Data <?= $page_title ?> Berdasarkan Kelas</h5>
                    <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="export/<?= $current_page ?>" method="GET" target="_blank">
                        <div class="mb-3">
                            <label for="id_kelas" class="form-label">Kelas</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-school"></i></span>
                                <select id="id_kelas" name="id_kelas" class="form-select" required>
                                    <option value="" disabled selected>Pilih Kelas</option>
                                    <?php
                                    include '../../keamanan/koneksi.php';
                                    $query_kelas = "SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC";
                                    $result_kelas = $koneksi->query($query_kelas);
                                    while ($kelas = $result_kelas->fetch_assoc()) {
                                        echo "<option value='" . $kelas['id_kelas'] . "'>" . htmlspecialchars($kelas['nama_kelas']) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Cetak Laporan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>