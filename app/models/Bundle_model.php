<?php
class Bundle_model {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllBundles() {
        $this->db->query("SELECT * FROM books WHERE is_bundle = 1 ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    public function getBundleById($id) {
        $this->db->query("SELECT * FROM books WHERE id = :id AND is_bundle = 1");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getBooksInBundle($bundle_id) {
        // Gabungkan tabel bundle_items dengan books
        $this->db->query("
            SELECT b.* 
            FROM bundle_items bi
            JOIN books b ON bi.book_id = b.id
            WHERE bi.bundle_id = :bundle_id
        ");
        $this->db->bind(':bundle_id', $bundle_id);
        return $this->db->resultSet();
    }
}
