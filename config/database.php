<?php
// File: config/database.php
// Konfigurasi koneksi database menggunakan mysqli

define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Sesuaikan dengan username MySQL Anda
define('DB_PASS', '');     // Sesuaikan dengan password MySQL Anda
define('DB_NAME', 'proyekmvc_db'); // Sesuaikan dengan nama database Anda

// Membuat koneksi database
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if ($db->connect_errno) {
    die("Koneksi database gagal: " . $db->connect_error);
}

// Mengatur charset ke utf8mb4 (opsional tapi disarankan)
$db->set_charset("utf8mb4");

// Kita akan menggunakan variabel $db ini di semua Model
?>