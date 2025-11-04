<?php
// File: views/mahasiswa/form.php
// Form ini digunakan untuk 'create' dan 'edit'
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h4 class="mb-0"><?php echo $page_title; // Judul dinamis ?></h4>
            </div>
            <div class="card-body">
                
                <?php if (isset($_GET['status']) && str_ends_with($_GET['status'], '_failed')): ?>
                    <div class="alert alert-danger" role="alert">
                        Proses gagal. Silakan cek data Anda dan coba lagi.
                    </div>
                <?php endif; ?>

                <form action="<?php echo $action_url; // URL dinamis ?>" method="POST">
                    
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" 
                               value="<?php echo isset($mahasiswa['nim']) ? htmlspecialchars($mahasiswa['nim']) : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" 
                               value="<?php echo isset($mahasiswa['nama']) ? htmlspecialchars($mahasiswa['nama']) : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="kelas" class="form-label">Kelas</label>
                        <input type="text" class="form-control" id="kelas" name="kelas" 
                               value="<?php echo isset($mahasiswa['kelas']) ? htmlspecialchars($mahasiswa['kelas']) : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="prodi_id" class="form-label">Program Studi</label>
                        <select class="form-select" id="prodi_id" name="prodi_id" required>
                            <option value="">-- Pilih Program Studi --</option>
                            <?php 
                                foreach ($prodiList as $prodi):
                                    // Cek apakah prodi ini harus dipilih (untuk form edit)
                                    $selected = (isset($mahasiswa['prodi_id']) && $mahasiswa['prodi_id'] == $prodi['id']) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $prodi['id']; ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($prodi['nama_prodi']) . ' (' . htmlspecialchars($prodi['jenjang']) . ')'; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="index.php?controller=mahasiswa&action=index" class="btn btn-secondary me-2">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <?php echo (isset($mahasiswa['id'])) ? 'Update Data' : 'Simpan Data'; // Label tombol dinamis ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>