<?php
// File: controllers/ProdiController.php
// Controller untuk mengelola data prodi

class ProdiController {
    private $db;
    private $prodiModel;

    public function __construct($db) {
        $this->db = $db;
        $this->prodiModel = new Prodi($db);
    }

    // Helper function untuk cek login
    private function checkLogin() {
        if (!isset($_SESSION['user_id'])) {
            // Jika tidak login, redirect ke halaman login
            header("Location: index.php?controller=auth&action=login");
            exit;
        }
    }

    // Menampilkan daftar semua prodi (READ)
    public function index() {
        $prodiList = $this->prodiModel->getAll();
        
        // Memuat view
        require 'views/layouts/header.php';
        require 'views/prodi/index.php'; // Kirim $prodiList ke view
        require 'views/layouts/footer.php';
    }

    // Menampilkan form tambah data (CREATE)
    public function create() {
        $this->checkLogin(); // Hanya user ter-login yang bisa mengakses

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Proses data form
            $nama_prodi = $_POST['nama_prodi'];
            $jenjang = $_POST['jenjang'];
            
            if ($this->prodiModel->create($nama_prodi, $jenjang)) {
                // Sukses, redirect ke halaman index prodi
                header("Location: index.php?controller=prodi&action=index&status=add_success");
            } else {
                // Gagal
                header("Location: index.php?controller=prodi&action=create&status=add_failed");
            }
            exit;
        }

        // Tampilkan form (method GET)
        $prodi = null; // Data kosong untuk form 'create'
        $action_url = 'index.php?controller=prodi&action=create';
        $page_title = 'Tambah Program Studi';
        
        require 'views/layouts/header.php';
        require 'views/prodi/form.php'; // Menggunakan form yang sama untuk create/edit
        require 'views/layouts/footer.php';
    }

    // Menampilkan form edit data (UPDATE)
    public function edit() {
        $this->checkLogin(); // Hanya user ter-login yang bisa mengakses
        
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            echo "ID tidak valid.";
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Proses update data
            $nama_prodi = $_POST['nama_prodi'];
            $jenjang = $_POST['jenjang'];
            
            if ($this->prodiModel->update($id, $nama_prodi, $jenjang)) {
                // Sukses, redirect ke halaman index prodi
                header("Location: index.php?controller=prodi&action=index&status=update_success");
            } else {
                // Gagal
                header("Location: index.php?controller=prodi&action=edit&id=$id&status=update_failed");
            }
            exit;
        }

        // Tampilkan form dengan data yang ada (method GET)
        $prodi = $this->prodiModel->getById($id);
        if (!$prodi) {
            echo "Data prodi tidak ditemukan.";
            exit;
        }
        
        $action_url = 'index.php?controller=prodi&action=edit&id=' . $id;
        $page_title = 'Edit Program Studi';
        
        require 'views/layouts/header.php';
        require 'views/prodi/form.php'; // Menggunakan form yang sama
        require 'views/layouts/footer.php';
    }

    // Menghapus data (DELETE)
    public function delete() {
        $this->checkLogin(); // Hanya user ter-login yang bisa mengakses
        
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if ($id > 0) {
            if ($this->prodiModel->delete($id)) {
                header("Location: index.php?controller=prodi&action=index&status=delete_success");
            } else {
                // Gagal (mungkin karena foreign key constraint di tabel mahasiswa)
                header("Location: index.php?controller=prodi&action=index&status=delete_failed");
            }
        } else {
            echo "ID tidak valid.";
        }
        exit;
    }
}
?>