<?php
// File: controllers/MahasiswaController.php
// Controller untuk mengelola data mahasiswa

class MahasiswaController {
    private $db;
    private $mahasiswaModel;
    private $prodiModel; // Kita butuh data prodi untuk form

    public function __construct($db) {
        $this->db = $db;
        $this->mahasiswaModel = new Mahasiswa($db);
        $this->prodiModel = new Prodi($db); // Inisialisasi model Prodi
    }

    // Helper function untuk cek login
    private function checkLogin() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }
    }

    // Menampilkan daftar semua mahasiswa (READ)
    public function index() {
        $mahasiswaList = $this->mahasiswaModel->getAll();
        
        require 'views/layouts/header.php';
        require 'views/mahasiswa/index.php'; // Kirim $mahasiswaList
        require 'views/layouts/footer.php';
    }

    // Menampilkan form tambah data (CREATE)
    public function create() {
        $this->checkLogin(); // Cek login

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Proses data form
            $nim = $_POST['nim'];
            $nama = $_POST['nama'];
            $kelas = $_POST['kelas'];
            $prodi_id = (int)$_POST['prodi_id'];
            
            if ($this->mahasiswaModel->create($nim, $nama, $kelas, $prodi_id)) {
                header("Location: index.php?controller=mahasiswa&action=index&status=add_success");
            } else {
                header("Location: index.php?controller=mahasiswa&action=create&status=add_failed");
            }
            exit;
        }

        // Tampilkan form (method GET)
        $mahasiswa = null; // Data kosong untuk form 'create'
        $prodiList = $this->prodiModel->getAll(); // Ambil data prodi untuk dropdown
        $action_url = 'index.php?controller=mahasiswa&action=create';
        $page_title = 'Tambah Mahasiswa';
        
        require 'views/layouts/header.php';
        require 'views/mahasiswa/form.php'; // Kirim $prodiList, $mahasiswa, $action_url, $page_title
        require 'views/layouts/footer.php';
    }

    // Menampilkan form edit data (UPDATE)
    public function edit() {
        $this->checkLogin(); // Cek login
        
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            echo "ID tidak valid."; exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Proses update data
            $nim = $_POST['nim'];
            $nama = $_POST['nama'];
            $kelas = $_POST['kelas'];
            $prodi_id = (int)$_POST['prodi_id'];
            
            if ($this->mahasiswaModel->update($id, $nim, $nama, $kelas, $prodi_id)) {
                header("Location: index.php?controller=mahasiswa&action=index&status=update_success");
            } else {
                header("Location: index.php?controller=mahasiswa&action=edit&id=$id&status=update_failed");
            }
            exit;
        }

        // Tampilkan form dengan data yang ada (method GET)
        $mahasiswa = $this->mahasiswaModel->getById($id);
        if (!$mahasiswa) {
            echo "Data mahasiswa tidak ditemukan."; exit;
        }
        
        $prodiList = $this->prodiModel->getAll(); // Ambil data prodi untuk dropdown
        $action_url = 'index.php?controller=mahasiswa&action=edit&id=' . $id;
        $page_title = 'Edit Mahasiswa';
        
        require 'views/layouts/header.php';
        require 'views/mahasiswa/form.php';
        require 'views/layouts/footer.php';
    }

    // Menghapus data (DELETE)
    public function delete() {
        $this->checkLogin(); // Cek login
        
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if ($id > 0) {
            if ($this->mahasiswaModel->delete($id)) {
                header("Location: index.php?controller=mahasiswa&action=index&status=delete_success");
            } else {
                header("Location: index.php?controller=mahasiswa&action=index&status=delete_failed");
            }
        } else {
            echo "ID tidak valid.";
        }
        exit;
    }
}
?>