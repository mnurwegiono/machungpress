<?php
class Wishlist_model {
    private $table = 'wishlist';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getUserWishlist($userId) {
        $query = "SELECT w.*, b.judul, b.penulis, b.harga, b.gambar 
                  FROM " . $this->table . " w 
                  JOIN books b ON w.book_id = b.id 
                  WHERE w.user_id = :user_id 
                  ORDER BY w.created_at DESC";
        $this->db->query($query);
        $this->db->bind(':user_id', $userId);
        return $this->db->resultSet();
    }

    public function checkWishlist($userId, $bookId) {
        $query = "SELECT id FROM " . $this->table . " WHERE user_id = :user_id AND book_id = :book_id";
        $this->db->query($query);
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':book_id', $bookId);
        $this->db->execute();
        return $this->db->rowCount() > 0;
    }

    public function addWishlist($userId, $bookId) {
        if ($this->checkWishlist($userId, $bookId)) {
            return false; // Already exists
        }

        $query = "INSERT INTO " . $this->table . " (user_id, book_id) VALUES (:user_id, :book_id)";
        $this->db->query($query);
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':book_id', $bookId);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function removeWishlist($userId, $bookId) {
        $query = "DELETE FROM " . $this->table . " WHERE user_id = :user_id AND book_id = :book_id";
        $this->db->query($query);
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':book_id', $bookId);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
