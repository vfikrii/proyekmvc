<?php
// File: models/Prodi.php
// Model untuk mengelola data 'prodi'

class Prodi {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Mengambil semua data prodi
    public function getAll() {
        $result = $this->db->query("SELECT * FROM prodi ORDER BY nama_prodi ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil data prodi berdasarkan ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM prodi WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Menambah data prodi baru
    public function create($nama_prodi, $jenjang) {
        $stmt = $this->db->prepare("INSERT INTO prodi (nama_prodi, jenjang) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama_prodi, $jenjang);
        return $stmt->execute();
    }

    // Mengupdate data prodi
    public function update($id, $nama_prodi, $jenjang) {
        $stmt = $this->db->prepare("UPDATE prodi SET nama_prodi = ?, jenjang = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nama_prodi, $jenjang, $id);
        return $stmt->execute();
    }

    // Menghapus data prodi
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM prodi WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>