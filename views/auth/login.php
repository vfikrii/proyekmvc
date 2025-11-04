<?php
// File: views/auth/login.php
?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">Login Pengguna</h3>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['status']) && $_GET['status'] == 'reg_success'): ?>
                    <div class="alert alert-success" role="alert">
                        Registrasi berhasil! Silakan login.
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['status']) && $_GET['status'] == 'logout_success'): ?>
                    <div class="alert alert-success" role="alert">
                        Anda telah berhasil logout.
                    </div>
                <?php endif; ?>

                <form action="index.php?controller=auth&action=login" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Login</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <small>Belum punya akun? <a href="index.php?controller=auth&action=register">Register di sini</a></small>
            </div>
        </div>
    </div>
</div>