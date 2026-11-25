<?php
class Royalty_model {
    private $table = 'royalties';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getRoyaltiesByAuthor($userId) {
        $query = "SELECT r.*, b.judul, b.harga, b.gambar 
                  FROM " . $this->table . " r 
                  JOIN books b ON r.book_id = b.id 
                  WHERE r.user_id = :user_id 
                  ORDER BY r.created_at DESC";
        $this->db->query($query);
        $this->db->bind(':user_id', $userId);
        return $this->db->resultSet();
    }
    
    public function getRoyaltyStats($userId) {
        $query = "SELECT 
                    SUM(amount) as total_amount, 
                    SUM(qty_sold) as total_sold,
                    SUM(CASE WHEN status = 'unpaid' THEN amount ELSE 0 END) as unpaid_amount,
                    SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as paid_amount
                  FROM " . $this->table . " 
                  WHERE user_id = :user_id";
        $this->db->query($query);
        $this->db->bind(':user_id', $userId);
        return $this->db->single();
    }

    public function addRoyalty($bookId, $qty, $price) {
        // Find if book has an author mapped
        $this->db->query("SELECT author_id FROM books WHERE id = :book_id");
        $this->db->bind(':book_id', $bookId);
        $book = $this->db->single();
        
        if ($book && $book['author_id']) {
            // Default 10% royalty as proposed
            $royaltyAmount = ($price * $qty) * 0.10;
            
            $query = "INSERT INTO " . $this->table . " (user_id, book_id, qty_sold, amount) VALUES (:user_id, :book_id, :qty_sold, :amount)";
            $this->db->query($query);
            $this->db->bind(':user_id', $book['author_id']);
            $this->db->bind(':book_id', $bookId);
            $this->db->bind(':qty_sold', $qty);
            $this->db->bind(':amount', $royaltyAmount);
            $this->db->execute();
            return $this->db->rowCount();
        }
        
        return false;
    }
}
