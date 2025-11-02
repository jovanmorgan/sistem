<!-- Tombol Tambah dan Ekspor -->
<div class="d-flex justify-content-center mt-3">
    <?php if ($current_page !== 'siswa' && $current_page !== 'jadwal_kbm') : ?>
        <button type="button" class="btn btn-primary mb-3 ml-3" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
            <i class="fas fa-plus"></i> Tambah Data
        </button>
    <?php endif; ?>

    <?php if ($current_page !== 'kepala_sekolah' && $current_page !== 'guru' && $current_page !== 'wali_kelas' && $current_page !== 'kelas' && $current_page !== 'mapel' && $current_page !== 'jadwal_kbm') : ?>
        <button type="button" class="btn btn-secondary mb-3 ml-3" data-bs-toggle="modal" data-bs-target="#FilterModal">
            <i class="fas fa-file-export"></i> Export Data
        </button>
    <?php else : ?>
        <a href="export/<?= htmlspecialchars($current_page) ?>" target="_blank" class="btn btn-secondary mb-3">
            <i class="fas fa-file-export ml-3"></i> Export Data
        </a>
    <?php endif; ?>
</div>

<!-- Modal Export Data -->
<div class="modal fade" id="FilterModal" tabindex="-1" aria-labelledby="filterDataModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cetak Data <?= $page_title ?> Berdasarkan Kelas</h5>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body ml-3">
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