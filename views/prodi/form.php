<?php
// File: views/prodi/form.php
// Form ini digunakan untuk 'create' dan 'edit'
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h4 class="mb-0"><?php echo $page_title; // Judul dinamis ?></h4>
            </div>
            <div class="card-body">
                
                <?php if (isset($_GET['status']) && $_GET['status'] == 'add_failed'): ?>
                    <div class="alert alert-danger" role="alert">
                        Gagal menambahkan data. Silakan coba lagi.
                    </div>
                <?php elseif (isset($_GET['status']) && $_GET['status'] == 'update_failed'): ?>
                     <div class="alert alert-danger" role="alert">
                        Gagal memperbarui data. Silakan coba lagi.
                    </div>
                <?php endif; ?>

                <form action="<?php echo $action_url; // URL dinamis ?>" method="POST">
                    <div class="mb-3">
                        <label for="nama_prodi" class="form-label">Nama Program Studi</label>
                        <input type="text" class="form-control" id="nama_prodi" name="nama_prodi" 
                               value="<?php echo isset($prodi['nama_prodi']) ? htmlspecialchars($prodi['nama_prodi']) : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenjang" class="form-label">Jenjang</label>
                        <select class="form-select" id="jenjang" name="jenjang" required>
                            <option value="">-- Pilih Jenjang --</option>
                            <?php 
                                $jenjang_options = ['S1', 'D3', 'D4', 'S2'];
                                foreach ($jenjang_options as $jenjang):
                                    $selected = (isset($prodi['jenjang']) && $prodi['jenjang'] == $jenjang) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $jenjang; ?>" <?php echo $selected; ?>>
                                    <?php echo $jenjang; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="index.php?controller=prodi&action=index" class="btn btn-secondary me-2">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <?php echo (isset($prodi['id'])) ? 'Update Data' : 'Simpan Data'; // Label tombol dinamis ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>