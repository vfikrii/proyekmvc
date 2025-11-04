<?php
// File: views/prodi/index.php
?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Program Studi</h4>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php?controller=prodi&action=create" class="btn btn-primary btn-sm">
                    + Tambah Prodi
                </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'add_success'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data prodi berhasil ditambahkan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif ($_GET['status'] == 'update_success'): ?>
                 <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data prodi berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif ($_GET['status'] == 'delete_success'): ?>
                 <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data prodi berhasil dihapus!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
             <?php elseif ($_GET['status'] == 'delete_failed'): ?>
                 <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Gagal Hapus!</strong> Data prodi tidak dapat dihapus karena sedang digunakan oleh data mahasiswa.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead class="table-primary">
                    <tr>
                        <th scope="col" style="width: 5%;">No.</th>
                        <th scope="col">Nama Program Studi</th>
                        <th scope="col" style="width: 15%;">Jenjang</th>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <th scope="col" style="width: 15%;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($prodiList)): ?>
                        <tr>
                            <td colspan="<?php echo isset($_SESSION['user_id']) ? '4' : '3'; ?>" class="text-center">
                                Tidak ada data prodi.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; ?>
                        <?php foreach ($prodiList as $prodi): ?>
                            <tr>
                                <th scope="row"><?php echo $no++; ?></th>
                                <td><?php echo htmlspecialchars($prodi['nama_prodi']); ?></td>
                                <td><?php echo htmlspecialchars($prodi['jenjang']); ?></td>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <td>
                                        <a href="index.php?controller=prodi&action=edit&id=<?php echo $prodi['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="index.php?controller=prodi&action=delete&id=<?php echo $prodi['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>