 <!-- guru (Dropdown dari tabel guru) -->
 <div class="mb-3">
                                <label for="id_guru" class="form-label">guru</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                    <select id="id_guru" name="id_guru" class="form-select" required>
                                        <option value="" disabled selected>Pilih guru</option>
                                        <?php
                                        include '../../keamanan/koneksi.php';
                                        $query_guru = "SELECT * FROM guru ORDER BY id_guru ASC";
                                        $result_guru = $koneksi->query($query_guru);
                                        while ($guru = $result_guru->fetch_assoc()) {
                                            echo "<option value='" . $guru['id_guru'] . "'>" . htmlspecialchars($guru['nama_lengkap']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>