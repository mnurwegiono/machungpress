<?php
class Kategori_model {
    private $table = 'categories';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllCategories() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY jenis, nama_kategori ASC");
        return $this->db->resultSet();
    }

    public function getCategoriesByType($jenis) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE jenis = :jenis ORDER BY nama_kategori ASC");
        $this->db->bind(':jenis', $jenis);
        return $this->db->resultSet();
    }

    public function insert($data) {
        $query = "INSERT INTO " . $this->table . " (nama_kategori, jenis) VALUES (:nama_kategori, :jenis)";
        $this->db->query($query);
        $this->db->bind(':nama_kategori', $data['nama_kategori']);
        $this->db->bind(':jenis', $data['jenis']);
        return $this->db->execute();
    }

    public function update($data) {
        $query = "UPDATE " . $this->table . " SET nama_kategori = :nama_kategori, jenis = :jenis WHERE id = :id";
        $this->db->query($query);
        $this->db->bind(':nama_kategori', $data['nama_kategori']);
        $this->db->bind(':jenis', $data['jenis']);
        $this->db->bind(':id', $data['id']);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
