<?php
// File: controllers/AuthController.php
// Controller untuk mengelola autentikasi

class AuthController {
    private $db;
    private $userModel;

    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new User($db);
    }

    // Menampilkan dan memproses form register
    public function register() {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Proses data form
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            // Validasi sederhana
            if (empty($username) || empty($email) || empty($password)) {
                $errors[] = "Semua field wajib diisi.";
            }
            if ($password != $confirm_password) {
                $errors[] = "Konfirmasi password tidak cocok.";
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Format email tidak valid.";
            }
            // Cek email unik
            if ($this->userModel->findByEmail($email)) {
                $errors[] = "Email sudah terdaftar.";
            }

            // Jika tidak ada error, lakukan registrasi
            if (empty($errors)) {
                if ($this->userModel->register($username, $email, $password)) {
                    // Registrasi sukses, arahkan ke login
                    header("Location: index.php?controller=auth&action=login&status=reg_success");
                    exit;
                } else {
                    $errors[] = "Registrasi gagal. Silakan coba lagi.";
                }
            }
        }

        // Memuat view register
        require 'views/layouts/header.php';
        require 'views/auth/register.php'; // Kirim $errors ke view
        require 'views/layouts/footer.php';
    }

    // Menampilkan dan memproses form login
    public function login() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->userModel->login($email, $password);

            if ($user) {
                // Login sukses, simpan data ke session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                // Arahkan ke halaman home
                header("Location: index.php?controller=home&action=index");
                exit;
            } else {
                $error = "Email atau password salah.";
            }
        }

        // Memuat view login
        require 'views/layouts/header.php';
        require 'views/auth/login.php'; // Kirim $error ke view
        require 'views/layouts/footer.php';
    }

    // Proses logout
    public function logout() {
        // Hapus semua data session
        session_unset();
        session_destroy();
        
        // Arahkan kembali ke halaman login
        header("Location: index.php?controller=auth&action=login&status=logout_success");
        exit;
    }
}
?>