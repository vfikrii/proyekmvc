<?php
// File: controllers/HomeController.php

class HomeController {
    protected $db;

    // Constructor untuk inisialisasi koneksi DB
    public function __construct($db) {
        $this->db = $db;
    }

    // Action 'index' untuk halaman home
    public function index() {
        // Memuat view untuk halaman home
        require_content('views/home/index.php');
    }
}

// Fungsi helper sederhana untuk memuat konten dengan layout
function require_content($view_file) {
    require 'views/layouts/header.php';
    require $view_file; // Memuat konten spesifik halaman
    require 'views/layouts/footer.php';
}
?>