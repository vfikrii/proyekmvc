<?php
// File: models/User.php
// Model untuk mengelola data 'users'

class User {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Fungsi untuk registrasi user baru
    public function register($username, $email, $password) {
        // Hash password sebelum disimpan
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Menggunakan prepared statement untuk keamanan
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        
        if ($stmt->execute()) {
            return true;
        } else {
            // Error, kemungkinan email sudah terdaftar
            return false;
        }
    }

    // Fungsi untuk login user
    public function login($email, $password) {
        // Cari user berdasarkan email
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                // Password benar, kembalikan data user
                return $user;
            }
        }
        
        // Email tidak ditemukan atau password salah
        return false;
    }

    // Fungsi (opsional) untuk cek apakah email sudah ada
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
}
?>