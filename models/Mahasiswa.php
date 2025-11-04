<?php
// File: models/Mahasiswa.php
// Model untuk mengelola data 'mahasiswa'

class Mahasiswa {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Mengambil semua data mahasiswa dengan JOIN ke tabel prodi
    public function getAll() {
        $query = "SELECT m.*, p.nama_prodi 
                  FROM mahasiswa m
                  LEFT JOIN prodi p ON m.prodi_id = p.id
                  ORDER BY m.nama ASC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil data mahasiswa berdasarkan ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM mahasiswa WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Menambah data mahasiswa baru
    public function create($nim, $nama, $kelas, $prodi_id) {
        $stmt = $this->db->prepare("INSERT INTO mahasiswa (nim, nama, kelas, prodi_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $nim, $nama, $kelas, $prodi_id);
        return $stmt->execute();
    }

    // Mengupdate data mahasiswa
    public function update($id, $nim, $nama, $kelas, $prodi_id) {
        $stmt = $this->db->prepare("UPDATE mahasiswa SET nim = ?, nama = ?, kelas = ?, prodi_id = ? WHERE id = ?");
        $stmt->bind_param("sssii", $nim, $nama, $kelas, $prodi_id, $id);
        return $stmt->execute();
    }

    // Menghapus data mahasiswa
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM mahasiswa WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>