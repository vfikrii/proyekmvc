<?php
// File: views/home/index.php
// Konten ini akan dimuat oleh HomeController
?>

<div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
  <div class="container-fluid py-5">
    <h1 class="display-5 fw-bold">Selamat Datang di Sistem Akademik POLMED</h1>
    <p class="col-md-8 fs-4">
      Website yang dibangun menggunakan arsitektur MVC
    </p>
    
    <?php if (!isset($_SESSION['user_id'])): ?>
        <p>Silakan <strong>Login</strong> atau <strong>Register</strong> untuk dapat mengelola data.</p>
        <a href="index.php?controller=auth&action=login" class="btn btn-primary btn-lg">Login</a>
        <a href="index.php?controller=auth&action=register" class="btn btn-secondary btn-lg">Register</a>
    <?php else: ?>
         <p>Anda telah login sebagai <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>. Gunakan navigasi di atas untuk mengelola data.</p>
         <a href="index.php?controller=mahasiswa&action=index" class="btn btn-primary btn-lg">Lihat Data Mahasiswa</a>
    <?php endif; ?>
  </div>
</div>